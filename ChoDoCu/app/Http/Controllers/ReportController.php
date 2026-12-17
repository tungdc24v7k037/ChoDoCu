<?php

namespace App\Http\Controllers;

use App\Events\ListingStatusChanged;
use App\Models\Listing;
use App\Models\Report;
use App\Notifications\ReportResultNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    // Người dùng gửi báo cáo
    public function store(Request $request, Listing $listing)
    {
        abort_unless($listing->status === 'published', 404);

        abort_if(
            $listing->user_id == auth()->id(),
            403
        );

        $validated = $request->validateWithBag('report', [
            'reason' => [
                'required',
                Rule::in(array_keys(Report::REASONS)),
            ],

            'description' => [
                'required_if:reason,other',
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $report = Report::firstOrCreate([
            'listing_id' => $listing->id,
            'user_id' => auth()->id(),
        ], [
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        if (!$report->wasRecentlyCreated) {

            return back()->with(
                'report_success',
                'Bạn đã báo cáo tin đăng này trước đó.'
            );
        }

        return back()->with(
            'report_success',
            'Gửi báo cáo thành công! Admin sẽ kiểm tra và xử lý.'
        );
    }

    // Danh sách báo cáo dành cho Admin
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Report::with([
            'listing.images',
            'listing.primaryImage',
            'listing.user',
            'listing.category',
            'user',
            'reviewer',
        ]);

        if (in_array($status, [
            'pending',
            'resolved',
            'dismissed',
        ], true)) {

            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        $reports = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Report::count(),

            'pending' => Report::where(
                'status',
                'pending'
            )->count(),

            'resolved' => Report::where(
                'status',
                'resolved'
            )->count(),

            'dismissed' => Report::where(
                'status',
                'dismissed'
            )->count(),
        ];

        return view('admin.reports', compact(
            'reports',
            'counts',
            'status'
        ));
    }

    // Admin xử lý báo cáo
    public function resolve(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:resolved,dismissed',
            'admin_note' => 'required|string|max:1000',
        ]);

        $updated = DB::transaction(function () use (
            $report,
            $validated
        ) {

            $updated = Report::whereKey($report->id)
                ->where('status', 'pending')
                ->update([
                    'status' => $validated['status'],
                    'admin_note' => $validated['admin_note'],
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);

            if (!$updated) {
                return false;
            }

            $report->refresh();

            if ($report->user) {

                $report->user->notify(
                    new ReportResultNotification($report)
                );
            }

            return true;
        });

        if (!$updated) {
            return back()->withErrors([
                'report' => 'Báo cáo này đã được xử lý trước đó.',
            ]);
        }

        // Gửi thông báo Realtime cho người báo cáo
        try {

            event(new ListingStatusChanged(
                (int) $report->user_id
            ));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with(
            'success',
            'Đã xử lý báo cáo thành công.'
        );
    }
}
