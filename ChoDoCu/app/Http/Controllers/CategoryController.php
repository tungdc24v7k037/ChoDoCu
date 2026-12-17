<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $listings = $this->listingQuery()
            ->latest()
            ->paginate(10);

        return view('welcome', compact(
            'categories',
            'listings'
        ));
    }

    public function children($id)
    {
        $children = Category::where('parent_id', $id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get([
                'id',
                'name'
            ]);

        return response()->json($children);
    }

    public function show(string $slug)
{
    // Lấy danh mục hiện tại
    $category = Category::where('slug', $slug)
        ->where('is_active', true)
        ->with('parent')
        ->firstOrFail();

    // Không cho truy cập danh mục con nếu danh mục cha đã ẩn
    if (
        $category->parent_id
        && (!$category->parent || !$category->parent->is_active)
    ) {
        abort(404);
    }

    // Lấy danh mục con đang hoạt động
    $subCategories = Category::where(
        'parent_id',
        $category->id
    )
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    // Lấy danh mục gốc
    $categories = Category::whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    // Giữ nguyên truy vấn sản phẩm và yêu thích hiện tại
    $query = $this->listingQuery();

    // Lấy ID danh mục hiện tại và các danh mục con
    $categoryIds = $subCategories
        ->pluck('id')
        ->prepend($category->id)
        ->unique();

    // Lấy danh sách sản phẩm
    $listings = $query
        ->whereIn('category_id', $categoryIds)
        ->latest()
        ->paginate(10)
        ->withQueryString();
    
    return view('categories.show', compact(
        'category',
        'subCategories',
        'listings',
        'categories'
    ));
}

    // Load sản phẩm và trạng thái yêu thích
    private function listingQuery()
    {
        $userId = auth()->id();

        return Listing::where('status', 'published')
            ->with([
                'primaryImage',
                'category'
            ])
            ->withExists([
                'favorites as is_favorite' => function ($query) use ($userId) {

                    $query->where('user_id', $userId);

                }
            ]);
    }
}