<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Quản lý danh mục</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-[#101828] text-slate-100 min-h-screen">

    <main class="max-w-3xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold">

                {{ $category->exists
                    ? 'Chỉnh sửa danh mục'
                    : 'Thêm danh mục mới' }}

            </h1>

            <a href="{{ route('admin.categories.index') }}"
                class="bg-slate-700 px-4 py-3 rounded-xl">

                ← Quay lại

            </a>

        </div>

        @if($errors->any())

            <div class="bg-red-900 text-red-200
                rounded-xl p-4 mb-5">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        <form method="POST"
            enctype="multipart/form-data"
            action="{{ $category->exists
                ? route('admin.categories.update', $category)
                : route('admin.categories.store') }}"

            class="bg-[#1c2434] border border-slate-700
            rounded-2xl p-6 space-y-6">

            @csrf

            @if($category->exists)
                @method('PUT')
            @endif

            {{-- Tên danh mục --}}

            <div>

                <label class="block text-sm mb-2">

                    Tên danh mục *

                </label>

                <input type="text"
                    name="name"
                    required
                    maxlength="150"
                    value="{{ old('name', $category->name) }}"
                    placeholder="VD: Xe máy"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

            </div>

            {{-- Slug --}}

            <div>

                <label class="block text-sm mb-2">

                    Slug

                </label>

                <input type="text"
                    name="slug"
                    value="{{ old('slug', $category->slug) }}"
                    placeholder="Tự tạo nếu để trống"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

                <p class="text-xs text-slate-400 mt-2">

                    Ví dụ: xe-may, dien-thoai, noi-that

                </p>

            </div>

            {{-- Danh mục cha --}}

            <div>

                <label class="block text-sm mb-2">

                    Danh mục cha

                </label>

                <select name="parent_id"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

                    <option value="">

                        Không có - Danh mục gốc

                    </option>

                    @foreach($parents as $parent)

                        <option value="{{ $parent->id }}"
                            {{ old('parent_id', $category->parent_id)
                                == $parent->id
                                ? 'selected'
                                : '' }}>

                            {{ $parent->name }}

                            {{ !$parent->is_active ? '(Đã ẩn)' : '' }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Hình ảnh --}}

            <div>

                <label class="block text-sm mb-2">

                    Hình ảnh danh mục

                </label>

                <div class="mb-3">

                    <img id="imagePreview"

                        @if($category->image)

                            src="{{ asset('storage/' . $category->image) }}"

                        @endif

                        class="w-28 h-28 object-cover rounded-xl
                        {{ !$category->image ? 'hidden' : '' }}"

                        alt="Ảnh danh mục">

                </div>

                <input type="file"
                    id="categoryImage"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

                <p class="text-xs text-slate-400 mt-2">

                    JPG, PNG, WebP. Tối đa 2MB.

                </p>

            </div>

            {{-- Thứ tự --}}

            <div>

                <label class="block text-sm mb-2">

                    Thứ tự hiển thị

                </label>

                <input type="number"
                    name="sort_order"
                    min="0"
                    required
                    value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

            </div>

            {{-- Trạng thái --}}

            <div>

                <label class="block text-sm mb-2">

                    Trạng thái

                </label>

                <select name="is_active"
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-3">

                    <option value="1"
                        {{ old('is_active', $category->is_active ?? 1)
                            == 1 ? 'selected' : '' }}>

                        Đang hiển thị

                    </option>

                    <option value="0"
                        {{ old('is_active', $category->is_active ?? 1)
                            == 0 ? 'selected' : '' }}>

                        Đã ẩn

                    </option>

                </select>

            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.categories.index') }}"
                    class="bg-slate-700 px-5 py-3 rounded-xl">

                    Hủy

                </a>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700
                    px-6 py-3 rounded-xl font-semibold">

                    Lưu danh mục

                </button>

            </div>

        </form>

    </main>

    <script>

        const imageInput =
            document.getElementById('categoryImage');

        const preview =
            document.getElementById('imagePreview');

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (event) {

                preview.src = event.target.result;

                preview.classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        });

    </script>

</body>

</html>