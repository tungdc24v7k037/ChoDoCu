<?php

namespace App\Http\Controllers;

use App\Models\ListingView;

class ListingHistoryController extends Controller
{
    public function index()
    {
        $histories = ListingView::where(
            'user_id',
            auth()->id()
        )
            ->whereHas('listing', function ($query) {
                $query->where('status', 'published');
            })
            ->with([
                'listing.primaryImage',
                'listing.category',
            ])
            ->latest('last_viewed_at')
            ->paginate(10);

        return view('history.index', compact('histories'));
    }

    public function clear()
    {
        ListingView::where('user_id', auth()->id())
            ->delete();

        return redirect()
            ->route('listings.history')
            ->with('success', 'Đã xóa lịch sử xem sản phẩm.');
    }
}