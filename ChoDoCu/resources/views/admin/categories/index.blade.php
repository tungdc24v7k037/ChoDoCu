<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Quản lý danh mục - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-[#101828] text-slate-100 min-h-screen">

    <main class="max-w-7xl mx-auto p-6">

        <div class="flex flex-wrap items-center
            justify-between gap-4 mb-6">

            <h1 class="text-2xl font-bold">
                Quản lý danh mục
            </h1>

            <div class="flex gap-3">

                <a href="{{ route('admin') }}"
                    class="bg-slate-700 px-4 py-3 rounded-xl">

                    ← Dashboard

                </a>

                <a href="{{ route('admin.categories.create') }}"
                    class="bg-indigo-600 px-4 py-3 rounded-xl">

                    + Thêm danh mục

                </a>

            </div>

        </div>

        @if(session('success'))

            <div class="bg-green-900 text-green-200
                p-4 rounded-xl mb-5">

                {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-900 text-red-200
                p-4 rounded-xl mb-5">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        {{-- THỐNG KÊ --}}

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-[#1c2434] border border-slate-700
                rounded-xl p-5">

                <p class="text-slate-400">Tổng danh mục</p>

                <p class="text-3xl font-bold mt-3">
                    {{ $counts->total }}
                </p>

            </div>

            <div class="bg-[#1c2434] border border-slate-700
                rounded-xl p-5">

                <p class="text-slate-400">Đang hiển thị</p>

                <p class="text-3xl font-bold text-green-400 mt-3">
                    {{ $counts->active }}
                </p>

            </div>

            <div class="bg-[#1c2434] border border-slate-700
                rounded-xl p-5">

                <p class="text-slate-400">Đã ẩn</p>

                <p class="text-3xl font-bold text-red-400 mt-3">
                    {{ $counts->hidden }}
                </p>

            </div>

        </div>

        <section class="bg-[#1c2434] border
            border-slate-700 rounded-2xl p-6">

            {{-- TÌM KIẾM --}}

            <form method="GET"
                action="{{ route('admin.categories.index') }}"
                class="flex flex-wrap gap-3 mb-6">

                <input type="text"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="Tìm tên danh mục..."
                    class="flex-1 min-w-[180px] bg-[#101828]
                    border border-slate-600 rounded-xl px-4 py-3">

                <select name="status"
                    class="bg-[#101828] border border-slate-600
                    rounded-xl px-4 py-3">

                    <option value="">Tất cả trạng thái</option>

                    <option value="1"
                        {{ $status === '1' ? 'selected' : '' }}>

                        Đang hiển thị

                    </option>

                    <option value="0"
                        {{ $status === '0' ? 'selected' : '' }}>

                        Đã ẩn

                    </option>

                </select>

                <button class="bg-indigo-600
                    px-5 py-3 rounded-xl">

                    Tìm kiếm

                </button>

                <a href="{{ route('admin.categories.index') }}"
                    class="bg-slate-700 px-5 py-3 rounded-xl">

                    Đặt lại

                </a>

            </form>

            {{-- DANH SÁCH --}}

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="text-slate-400
                        border-b border-slate-700">

                        <tr>

                            <th class="py-4 pr-4">ID</th>
                            <th class="py-4 pr-4">Danh mục</th>
                            <th class="py-4 pr-4">Danh mục cha</th>
                            <th class="py-4 pr-4">Tin đăng trực tiếp</th>
                            <th class="py-4 pr-4">Thứ tự</th>
                            <th class="py-4 pr-4">Trạng thái</th>
                            <th class="py-4 pr-4">Thao tác</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr class="border-b border-slate-700">

                                <td class="py-4 pr-4">
                                    {{ $category->id }}
                                </td>

                                <td class="py-4 pr-4">

                                    <div class="flex items-center gap-3">

                                        @if($category->image)

                                            <img src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->name }}"
                                                class="w-12 h-12 rounded-lg object-cover">

                                        @else

                                            <div class="w-12 h-12 rounded-lg
                                                bg-slate-700 flex items-center
                                                justify-center">

                                                <i class="fa-solid fa-folder"></i>

                                            </div>

                                        @endif

                                        <div>

                                            <p class="font-semibold">

                                                {{ $category->name }}

                                            </p>

                                            <p class="text-xs text-slate-400 mt-1">

                                                {{ $category->slug }}

                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="py-4 pr-4">

                                    {{ $category->parent?->name ?? 'Danh mục gốc' }}

                                </td>

                                <td class="py-4 pr-4">

                                    {{ $category->listings_count }}

                                </td>

                                <td class="py-4 pr-4">

                                    {{ $category->sort_order }}

                                </td>

                                <td class="py-4 pr-4">

                                    @if($category->is_active)

                                        <span class="bg-green-900
                                            text-green-300 px-3 py-1
                                            rounded-full text-xs">

                                            Hiển thị

                                        </span>

                                    @else

                                        <span class="bg-red-900
                                            text-red-300 px-3 py-1
                                            rounded-full text-xs">

                                            Đã ẩn

                                        </span>

                                    @endif

                                </td>

                                <td class="py-4 pr-4">

                                    <div class="flex gap-4 items-center">

                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                            class="text-indigo-400">

                                            <i class="fa-solid fa-pen"></i>
                                            Sửa

                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.categories.status', $category) }}"
                                            onsubmit="return confirm('Xác nhận thay đổi trạng thái danh mục?')">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                name="is_active"
                                                value="{{ $category->is_active ? 0 : 1 }}">

                                            @if($category->is_active)

                                                <button type="submit"
                                                    class="text-red-400">

                                                    Ẩn

                                                </button>

                                            @else

                                                <button type="submit"
                                                    class="text-green-400">

                                                    Hiện

                                                </button>

                                            @endif

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="py-12 text-center
                                    text-slate-400">

                                    Không tìm thấy danh mục.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">

                {{ $categories->links() }}

            </div>

        </section>

    </main>

</body>

</html>