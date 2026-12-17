<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Listing;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    // Xem chi tiết người dùng
    public function show(User $user)
    {
        $user->load('roles');

        $listingCounts = Listing::where('user_id', $user->id)
            ->selectRaw("
                COUNT(*) as total,
                COUNT(CASE WHEN status = 'published' THEN 1 END) as published,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
                COUNT(CASE WHEN status = 'sold' THEN 1 END) as sold,
                COUNT(CASE WHEN status = 'hidden' THEN 1 END) as hidden,
                COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected
            ")
            ->first();

        $completedTrades = Trade::where('status', 'confirmed')
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->count();

        $reportCount = DB::table('reports')
            ->whereIn(
                'listing_id',
                Listing::withTrashed()
                    ->where('user_id', $user->id)
                    ->select('id')
            )
            ->count();

        $logs = DB::table('account_moderation_logs as logs')
            ->leftJoin('users as admins', 'admins.id', '=', 'logs.admin_id')
            ->where('logs.user_id', $user->id)
            ->select('logs.*', 'admins.name as admin_name')
            ->orderByDesc('logs.id')
            ->paginate(10);

        $canManage = auth()->user()->canManageUser($user);
        $canAssignRole = auth()->user()->hasRole('super-admin')
            && auth()->id() !== $user->id
            && !$user->hasRole('super-admin');
        return view('admin.user-detail', compact(
            'user',
            'listingCounts',
            'completedTrades',
            'reportCount',
            'logs',
            'canManage',
            'canAssignRole'
        ));
    }

    // Khóa hoặc mở khóa tài khoản
    public function moderate(Request $request, User $user)
    {
        $validated = $request->validate([
            'action' => 'required|in:lock,unlock',
            'reason' => 'required|string|max:1000',
            'duration' => 'required_if:action,lock|nullable|in:1,7,30,permanent',
            'hide_listings' => 'nullable|boolean',
        ]);

        $admin = auth()->user();

        $message = DB::transaction(function () use (
            $user,
            $admin,
            $validated,
            $request
        ) {

            $target = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kiểm tra quyền ở backend
            abort_unless(
                $admin->canManageUser($target),
                403,
                'Bạn không có quyền xử lý tài khoản này.'
            );

            $hiddenCount = 0;
            $lockedUntil = null;

            if ($validated['action'] === 'lock') {

                if ($target->isLocked()) {
                    abort(422, 'Tài khoản đã bị khóa.');
                }

                $lockedUntil =
                    $validated['duration'] === 'permanent'
                    ? null
                    : now()->addDays((int) $validated['duration']);

                $target->forceFill([
                    'locked_at' => now(),
                    'locked_until' => $lockedUntil,
                    'locked_by' => $admin->id,
                    'lock_reason' => $validated['reason'],
                    'remember_token' => null,
                ])->save();

                // Tùy chọn ẩn toàn bộ tin đang bán
                if ($request->boolean('hide_listings')) {

                    $hiddenCount = Listing::where(
                        'user_id',
                        $target->id
                    )
                        ->where('status', 'published')
                        ->update([
                            'status' => 'hidden',
                        ]);
                }

                $message = 'Đã khóa tài khoản thành công.';
            } else {

                $target->forceFill([
                    'locked_at' => null,
                    'locked_until' => null,
                    'locked_by' => null,
                    'lock_reason' => null,
                ])->save();

                $message = 'Đã mở khóa tài khoản thành công.';
            }

            // Ghi nhật ký xử lý
            DB::table('account_moderation_logs')->insert([
                'user_id' => $target->id,
                'admin_id' => $admin->id,
                'action' => $validated['action'],
                'reason' => $validated['reason'],
                'locked_until' => $lockedUntil,
                'hidden_count' => $hiddenCount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $message;
        });

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', $message);
    }

    public function updateRole(Request $request, User $user)
{
    $actor = auth()->user();

    // Chỉ Super Admin được phép phân quyền
    abort_unless(
        $actor->hasRole('super-admin'),
        403,
        'Bạn không có quyền phân quyền.'
    );

    $validated = $request->validate([
        'role' => 'required|in:user,moderator,admin',
        'reason' => 'required|string|max:1000',
    ]);

    DB::transaction(function () use (
        $user,
        $actor,
        $validated
    ) {

        $target = User::whereKey($user->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Không tự thay đổi vai trò
        abort_if(
            $actor->id === $target->id,
            403,
            'Không thể thay đổi quyền của chính mình.'
        );

        // Bảo vệ Super Admin
        abort_if(
            $target->hasRole('super-admin'),
            403,
            'Không thể thay đổi quyền Super Admin.'
        );

        // Không nâng quyền tài khoản đang bị khóa
        abort_if(
            $target->isLocked()
                && in_array(
                    $validated['role'],
                    ['admin', 'moderator'],
                    true
                ),
            422,
            'Hãy mở khóa tài khoản trước khi cấp quyền.'
        );

        // Lấy danh sách quyền hiện tại
        $oldRoles = $target->roles()
            ->pluck('roles.slug');

        $oldRole = $oldRoles->implode(', ') ?: 'user';

        // Lấy quyền mới trong database
        $newRole = Role::where(
            'slug',
            $validated['role']
        )->firstOrFail();

        // ID của ba vai trò được phép thay đổi
        $managedRoleIds = Role::whereIn('slug', [
            'user',
            'moderator',
            'admin'
        ])->pluck('id')->all();

        // Kiểm tra quyền đang có
        $currentManagedRoleIds = $target->roles()
            ->whereIn('roles.slug', [
                'user',
                'moderator',
                'admin'
            ])
            ->pluck('roles.id')
            ->all();

        // Không cần cập nhật nếu quyền không đổi
        abort_if(
            count($currentManagedRoleIds) === 1
                && (int) $currentManagedRoleIds[0] === (int) $newRole->id,
            422,
            'Tài khoản đã có quyền này.'
        );

        // Xóa vai trò cũ thuộc nhóm được phép thay đổi
        $target->roles()->detach($managedRoleIds);

        // Gán vai trò mới
        $target->roles()->syncWithoutDetaching([
            $newRole->id
        ]);

        // Lưu nhật ký phân quyền
        DB::table('user_role_logs')->insert([
            'user_id' => $target->id,
            'admin_id' => $actor->id,
            'old_role' => $oldRole,
            'new_role' => $newRole->slug,
            'reason' => $validated['reason'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    return redirect()
        ->route('admin.users.show', $user)
        ->with('success', 'Cập nhật quyền thành công.');
}
}
