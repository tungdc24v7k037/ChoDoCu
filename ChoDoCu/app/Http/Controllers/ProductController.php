<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\ListingView;
use App\Models\Review;
use App\Models\Trade;
use App\Models\Category;
use App\Models\ListingImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return view('/news/products');
    }
    public function show(string $slug)
    {
        // 1. Lấy thông tin sản phẩm
        $listing = Listing::where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'images',
                'primaryImage',
                'category',
                'user'
            ])
            ->firstOrFail();

        // 2. Lưu lịch sử sản phẩm đã xem
        if (auth()->check()) {

            ListingView::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'listing_id' => $listing->id,
                ],
                [
                    'last_viewed_at' => now(),
                ]
            );
        }

        // 3. Kiểm tra sản phẩm đã được yêu thích chưa
        $isFavorite = auth()->check()
            ? $listing->favorites()
            ->where('user_id', auth()->id())
            ->exists()
            : false;

        // 4. Thống kê đánh giá người bán
        $sellerRating = Review::where(
            'seller_id',
            $listing->user_id
        )
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        // 5. Tổng số giao dịch thành công
        $sellerSoldCount = Trade::where(
            'seller_id',
            $listing->user_id
        )
            ->where('status', 'confirmed')
            ->count();

        // 6. Lấy sản phẩm tương tự
        $similarListings = Listing::where('status', 'published')
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->with([
                'primaryImage',
                'category'
            ])
            ->latest('published_at')
            ->limit(10)
            ->get();

        // 7. Truyền toàn bộ dữ liệu sang Blade
        return view('categories.listings', compact(
            'listing',
            'similarListings',
            'isFavorite',
            'sellerRating',
            'sellerSoldCount'
        ));
    }
    public function manage(Request $request)
    {
        $userId = auth()->id();

        $status = $request->get('status', 'published');

        $allowedStatuses = [
            'published',
            'sold',
            'hidden',
        ];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'published';
        }

        $listings = Listing::where('user_id', $userId)
            ->where('status', $status)
            ->with('primaryImage')
            ->latest()
            ->paginate(4);

        $counts = Listing::where('user_id', $userId)
            ->selectRaw("
            SUM(status = 'published') as published,
             SUM(status = 'sold') as sold,
            SUM(status = 'hidden') as hidden
        ")
            ->first();

        return view('news.manage', compact(
            'listings',
            'counts',
            'status'
        ));
    }
}
