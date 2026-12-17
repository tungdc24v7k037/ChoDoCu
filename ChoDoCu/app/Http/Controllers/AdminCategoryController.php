<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminCategoryController extends Controller
{
    // Danh sách danh mục
    public function index(Request $request)
    {
        $query = Category::with('parent')
            ->withCount('listings');

        $keyword = trim($request->input('q', ''));
        $status = $request->input('status', '');

        // Tìm kiếm
        if ($keyword !== '') {

            $query->where(function ($q) use ($keyword) {

                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('slug', 'like', "%{$keyword}%");
            });
        }

        // Lọc trạng thái
        if (in_array($status, ['0', '1'], true)) {

            $query->where('is_active', $status);
        }

        $categories = $query
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $counts = Category::selectRaw("
            COUNT(*) as total,
            COUNT(CASE WHEN is_active = 1 THEN 1 END) as active,
            COUNT(CASE WHEN is_active = 0 THEN 1 END) as hidden
        ")->first();

        return view('admin.categories.index', compact(
            'categories',
            'counts',
            'keyword',
            'status'
        ));
    }

    // Giao diện thêm danh mục
    public function create()
    {
        $category = new Category();

        $parents = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.form', compact(
            'category',
            'parents'
        ));
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        return $this->saveCategory(
            $request,
            new Category()
        );
    }

    // Giao diện chỉnh sửa
    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.form', compact(
            'category',
            'parents'
        ));
    }

    // Cập nhật danh mục
    public function update(
        Request $request,
        Category $category
    ) {
        return $this->saveCategory(
            $request,
            $category
        );
    }

    // Xử lý lưu danh mục
    private function saveCategory(
        Request $request,
        Category $category
    ) {

        $validated = $request->validate([
            'name' => 'required|string|max:150',

            'slug' => 'nullable|string|max:150',

            'parent_id' => 'nullable|integer|exists:categories,id',

            'sort_order' => 'required|integer|min:0|max:100000',

            'is_active' => 'required|boolean',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Tạo slug nếu chưa nhập
        $slug = Str::slug(
            $validated['slug'] ?: $validated['name']
        );

        $uniqueSlug = Rule::unique('categories', 'slug');

        if ($category->exists) {
            $uniqueSlug->ignore($category->id);
        }

        Validator::make(
            ['slug' => $slug],
            ['slug' => ['required', 'max:150', $uniqueSlug]]
        )->validate();

        $uploadedPath = null;

        try {

            DB::transaction(function () use (
                $category,
                $request,
                $validated,
                $slug,
                &$uploadedPath
            ) {

                // Khóa dữ liệu danh mục trong lúc cập nhật
                $allCategories = Category::orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($category->exists) {

                    $category = $allCategories
                        ->firstWhere('id', $category->id);

                    abort_if(!$category, 404);
                }

                $parentId = $validated['parent_id'] ?? null;

                // Kiểm tra danh mục cha
                if ($parentId !== null) {

                    $parent = $allCategories
                        ->firstWhere('id', $parentId);

                    if (
                        !$parent
                        || $parent->parent_id !== null
                        || (
                            $category->exists
                            && $parent->id == $category->id
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'Danh mục cha không hợp lệ.'
                        ]);
                    }

                    // Không chuyển danh mục đang có con thành danh mục con
                    if (
                        $category->exists
                        && $allCategories->contains(
                            'parent_id',
                            $category->id
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'Danh mục đang có danh mục con.'
                        ]);
                    }

                    // Không hiện danh mục con nếu cha đang ẩn
                    if (
                        $request->boolean('is_active')
                        && !$parent->is_active
                    ) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'Hãy hiển thị danh mục cha trước.'
                        ]);
                    }
                }

                $data = [
                    'name' => $validated['name'],
                    'slug' => $slug,
                    'parent_id' => $parentId,
                    'sort_order' => $validated['sort_order'],
                    'is_active' => $request->boolean('is_active'),
                ];

                // Upload hình ảnh danh mục
                if ($request->hasFile('image')) {

                    $uploadedPath = $request
                        ->file('image')
                        ->store('categories', 'public');

                    if (!$uploadedPath) {
                        throw new \RuntimeException(
                            'Không thể lưu hình ảnh.'
                        );
                    }

                    $data['image'] = $uploadedPath;
                }

                $category->forceFill($data)->save();

                // Ẩn danh mục cha thì ẩn luôn danh mục con
                if (!$request->boolean('is_active')) {

                    Category::where(
                        'parent_id',
                        $category->id
                    )->update([
                        'is_active' => false,
                    ]);
                }

            });

        } catch (\Throwable $e) {

            if ($uploadedPath) {

                Storage::disk('public')
                    ->delete($uploadedPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã lưu danh mục thành công.');
    }

    // Ẩn hoặc hiện danh mục
    public function toggleStatus(
        Request $request,
        Category $category
    ) {

        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $active = $request->boolean('is_active');

        DB::transaction(function () use ($category, $active) {

            $allCategories = Category::orderBy('id')
                ->lockForUpdate()
                ->get();

            $category = $allCategories
                ->firstWhere('id', $category->id);

            abort_if(!$category, 404);

            if ($active && $category->parent_id) {

                $parent = $allCategories
                    ->firstWhere('id', $category->parent_id);

                if (!$parent || !$parent->is_active) {

                    throw ValidationException::withMessages([
                        'is_active' => 'Hãy hiển thị danh mục cha trước.'
                    ]);
                }
            }

            $category->forceFill([
                'is_active' => $active,
            ])->save();

            if (!$active) {

                Category::where(
                    'parent_id',
                    $category->id
                )->update([
                    'is_active' => false,
                ]);
            }
        });

        return back()->with(
            'success',
            $active
                ? 'Đã hiển thị danh mục.'
                : 'Đã ẩn danh mục.'
        );
    }
}