<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // Danh sách sản phẩm yêu thích
    public function index(Request $request)
    {
        $favorites = Favorite::where(
            'user_id', $request->user()->id
        )
            ->with([
                'listing.primaryImage',
                'listing.category',
            ])
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    // Lưu sản phẩm
    public function store(Request $request, Listing $listing)
    {
        abort_unless(
            $listing->status === 'published',
            404
        );

        Favorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
        ]);

        return response()->json([
            'success' => true,
            'saved' => true,
            'count' => $request->user()
                ->favorites()
                ->count(),
            'message' => 'Đã lưu sản phẩm yêu thích!',
        ]);
    }

    // Bỏ lưu sản phẩm
    public function destroy(
        Request $request,
        int $listingId
    ) {
        Favorite::where(
            'user_id', $request->user()->id
        )
            ->where('listing_id', $listingId)
            ->delete();

        if ($request->expectsJson()) {

            return response()->json([
                'success' => true,
                'saved' => false,
                'count' => $request->user()
                    ->favorites()
                    ->count(),
                'message' => 'Đã bỏ lưu sản phẩm.',
            ]);
        }

        return back()->with(
            'success',
            'Đã bỏ lưu sản phẩm.'
        );
    }
}