<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Events\ListingStatusChanged;
use App\Notifications\ListingStatusNotification;
use App\Models\Report;

class AdminController extends Controller
{


    public function index()
    {
        $year = now()->year;
        $month = now()->month;

        // Thống kê tổng quan
        $totalUsers = User::count();

        // Tin đang bán = tin đang được đăng công khai
        $totalListings = Listing::where('status', 'published')->count();

        $pendingListings = Listing::where('status', 'pending')->count();

        // Thống kê kiểm duyệt trong tháng
        $approvedThisMonth = Listing::whereIn(
            'status',
            ['published', 'sold']
        )
            ->whereYear('updated_at', $year)
            ->whereMonth('updated_at', $month)
            ->count();

        $rejectedThisMonth = Listing::where('status', 'rejected')
            ->whereYear('updated_at', $year)
            ->whereMonth('updated_at', $month)
            ->count();

        $pendingThisMonth = Listing::where('status', 'pending')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        $processedThisMonth = $approvedThisMonth + $rejectedThisMonth;

        $moderationTotal = $processedThisMonth + $pendingThisMonth;

        $moderationRate = $moderationTotal > 0
            ? round($processedThisMonth / $moderationTotal * 100, 2)
            : 0;

        // Thống kê tin đăng theo 12 tháng
        $monthlyRaw = Listing::selectRaw(
            'MONTH(created_at) AS month, COUNT(*) AS total'
        )
            ->whereYear('created_at', $year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        // Thống kê người dùng mới theo 12 tháng
        $usersRaw = User::selectRaw(
            'MONTH(created_at) AS month, COUNT(*) AS total'
        )
            ->whereYear('created_at', $year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $monthlyListings = [];
        $monthlyUsers = [];

        for ($i = 1; $i <= 12; $i++) {
            $monthlyListings[] = (int) ($monthlyRaw[$i] ?? 0);
            $monthlyUsers[] = (int) ($usersRaw[$i] ?? 0);
        }

        // 5 tin chờ duyệt mới nhất
        $recentPending = Listing::with('user')
            ->where('status', 'pending')
            ->latest('created_at')
            ->take(5)
            ->get();

        // Chưa có bảng reports
        $totalReports = Report::count();
        $listings = Listing::with('user')
            ->latest('created_at')
            ->get();

        // Lấy danh sách người dùng
        $users = User::select(
            'id',
            'name',
            'email',
            'created_at',
            'locked_at',
            'locked_until'
        )
            ->with('roles')
            ->withCount('listings')
            ->latest('created_at')
            ->get()
            ->map(function ($user) {

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                    'listings_count' => $user->listings_count,

                    'role' => $user->roles->pluck('slug')->implode(', ')
                        ?: 'Thành viên',

                    'status' => $user->isLocked()
                        ? 'Đã khóa'
                        : 'Hoạt động',

                    'can_manage' => auth()->user()->canManageUser($user),
                ];
            });

        return view('admin.dashboard', compact(
            'year',
            'totalUsers',
            'totalListings',
            'pendingListings',
            'totalReports',
            'approvedThisMonth',
            'rejectedThisMonth',
            'pendingThisMonth',
            'moderationRate',
            'monthlyListings',
            'monthlyUsers',
            'recentPending',
            'listings',
            'users'
        ));
    }
    public function previewListing(Listing $listing)
    {
        $listing->load([
            'user',
            'category',
            'images'
        ]);

        return view('admin.listing-preview', [
            'listing' => $listing
        ]);
    }
    public function moderateListing(
        Request $request,
        Listing $listing
    ) {
        $validated = $request->validate([
            'status' => 'required|in:published,rejected,hidden,pending',
            'reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $transitions = [
            'pending' => ['published', 'rejected'],
            'published' => ['hidden'],
            'rejected' => ['pending'],
            'hidden' => ['pending'],
        ];

        $oldStatus = $listing->status;
        $newStatus = $validated['status'];
        if (
            $newStatus === 'published'
            && $listing->user?->isLocked()
        ) {
            return response()->json([
                'message' => 'Không thể duyệt tin của tài khoản đang bị khóa.'
            ], 422);
        }
        if (
            !in_array(
                $newStatus,
                $transitions[$oldStatus] ?? [],
                true
            )
        ) {
            return response()->json([
                'message' => 'Không thể thay đổi trạng thái này.'
            ], 422);
        }

        $updates = [
            'status' => $newStatus,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $newStatus === 'rejected'
                ? $validated['reason']
                : null,
        ];

        if ($newStatus === 'published') {
            $updates['published_at'] =
                $listing->published_at ?? now();
        }

        $updated = DB::transaction(function () use (
            $listing,
            $oldStatus,
            $newStatus,
            $updates
        ) {
            $updated = Listing::whereKey($listing->id)
                ->where('status', $oldStatus)
                ->update($updates);

            if (!$updated) {
                return false;
            }

            $listing->refresh();

            if ($listing->user) {
                $listing->user->notify(
                    new ListingStatusNotification(
                        $listing,
                        $newStatus,
                        $updates['rejection_reason']
                    )
                );
            }

            return true;
        });

        if (!$updated) {
            return response()->json([
                'message' => 'Tin đăng đã thay đổi. Vui lòng tải lại.'
            ], 409);
        }

        // Phát thông báo sau khi đã lưu database
        try {
            event(new ListingStatusChanged(
                (int) $listing->user_id
            ));
        } catch (\Throwable $e) {
            report($e);
        }

        $messages = [
            'published' => 'Đã duyệt tin đăng thành công.',
            'rejected' => 'Đã từ chối tin đăng.',
            'hidden' => 'Đã ẩn tin đăng.',
            'pending' => 'Đã chuyển tin về chờ duyệt.',
        ];

        return response()->json([
            'success' => true,
            'message' => $messages[$newStatus],
            'status' => $newStatus,
        ]);
    }
}
