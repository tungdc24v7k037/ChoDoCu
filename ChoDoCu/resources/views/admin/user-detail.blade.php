<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chi tiết người dùng - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-[#101828] text-slate-100 min-h-screen">

    <main class="max-w-6xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold">
                Chi tiết người dùng #{{ $user->id }}
            </h1>

            <a href="{{ route('admin', ['page' => 'users']) }}" class="bg-slate-700 px-4 py-3 rounded-xl">

                ← Quay lại

            </a>

        </div>

        @if(session('success'))

            <div class="bg-green-900 text-green-200 p-4 rounded-xl mb-5">

                {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-900 text-red-200 p-4 rounded-xl mb-5">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        {{-- THÔNG TIN NGƯỜI DÙNG --}}

        <section class="bg-[#1c2434] border border-slate-700 rounded-2xl p-6 mb-6">

            <div class="flex items-center gap-5 mb-6">

                @if($user->avatar)

                    <img src="{{ $user->avatar }}" class="w-20 h-20 rounded-full object-cover" alt="{{ $user->name }}">

                @else

                    <div class="w-20 h-20 rounded-full bg-indigo-600
                                    flex items-center justify-center text-3xl font-bold">

                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}

                    </div>

                @endif

                <div>

                    <h2 class="text-xl font-bold">
                        {{ $user->name }}
                    </h2>

                    <p class="text-slate-400 mt-1">
                        {{ $user->email }}
                    </p>

                    @if($user->isLocked())

                        <span class="inline-block mt-2 text-red-400">

                            <i class="fa-solid fa-lock"></i>
                            Đã khóa

                        </span>

                    @else

                        <span class="inline-block mt-2 text-green-400">

                            ● Hoạt động

                        </span>

                    @endif

                </div>

            </div>

            <div class="grid md:grid-cols-2 gap-6 text-sm">

                <div>
                    <p class="text-slate-400">Email</p>
                    <p class="mt-1">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="text-slate-400">Số điện thoại</p>
                    <p class="mt-1">{{ $user->phone ?? 'Chưa cập nhật' }}</p>
                </div>

                <div>
                    <p class="text-slate-400">Địa chỉ</p>
                    <p class="mt-1">{{ $user->address ?? 'Chưa cập nhật' }}</p>
                </div>

                <div>
                    <p class="text-slate-400">Ngày đăng ký</p>
                    <p class="mt-1">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-slate-400">Vai trò</p>
                    <p class="mt-1">
                        {{ $user->roles->pluck('slug')->implode(', ')
    ?: 'Thành viên' }}
                    </p>
                </div>

                <div>
                    <a href="{{ route('profile.show', $user) }}" class="text-indigo-400 hover:underline">

                        Xem trang cá nhân →

                    </a>
                </div>

            </div>

        </section>

        {{-- THỐNG KÊ --}}

        <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

            @foreach([
                    'Tổng tin đăng' => $listingCounts->total,
                    'Đang bán' => $listingCounts->published,
                    'Chờ duyệt' => $listingCounts->pending,
                    'Đã bán' => $listingCounts->sold,
                    'Đã ẩn' => $listingCounts->hidden,
                    'Từ chối' => $listingCounts->rejected,
                    'Giao dịch thành công' => $completedTrades,
                    'Báo cáo về tin đăng' => $reportCount
                ] as $label => $count)

                <div class="bg-[#1c2434] border border-slate-700 rounded-xl p-5">

                    <p class="text-slate-400 text-sm">
                        {{ $label }}
                    </p>

                    <p class="text-3xl font-bold mt-3">
                        {{ $count }}
                    </p>

                </div>

            @endforeach

        </section>

        {{-- KHÓA TÀI KHOẢN --}}

        <section id="account-action" {{-- PHÂN QUYỀN NGƯỜI DÙNG --}} <section class="bg-[#1c2434] border border-slate-700
    rounded-2xl p-6 mb-6">

            <h2 class="text-xl font-semibold mb-5">

                <i class="fa-solid fa-shield-halved text-indigo-400"></i>

                Phân quyền tài khoản

            </h2>

            <div class="mb-5">

                <p class="text-sm text-slate-400 mb-3">
                    Quyền hiện tại
                </p>

                @if($user->hasRole('super-admin'))

                            <span class="bg-purple-900 text-purple-300
                    px-4 py-2 rounded-lg">

                                Super Admin

                            </span>

                @elseif($user->hasRole('admin'))

                            <span class="bg-indigo-900 text-indigo-300
                    px-4 py-2 rounded-lg">

                                Admin

                            </span>

                @elseif($user->hasRole('moderator'))

                            <span class="bg-amber-900 text-amber-300
                    px-4 py-2 rounded-lg">

                                Moderator

                            </span>

                @else

                            <span class="bg-slate-700 text-slate-300
                    px-4 py-2 rounded-lg">

                                User - Thành viên

                            </span>

                @endif

            </div>

            @if($canAssignRole)

                    <form action="{{ route('admin.users.role', $user) }}" method="POST"
                        onsubmit="return confirm('Xác nhận thay đổi quyền tài khoản?')">

                        @csrf
                        @method('PATCH')

                        <label class="block text-sm mb-2">

                            Chọn quyền mới

                        </label>

                        <select name="role" class="w-full bg-[#101828] border
                        border-slate-600 rounded-xl p-3 mb-5">

                            <option value="user" {{ !$user->hasRole('admin')
                && !$user->hasRole('moderator')
                ? 'selected' : '' }}>

                                User - Thành viên

                            </option>

                            <option value="moderator" {{ $user->hasRole('moderator')
                && !$user->hasRole('admin')
                ? 'selected' : '' }}>

                                Moderator - Kiểm duyệt viên

                            </option>

                            <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>

                                Admin - Quản trị viên

                            </option>

                        </select>

                        <label class="block text-sm mb-2">

                            Lý do thay đổi quyền

                        </label>

                        <textarea name="reason" required maxlength="1000" rows="3" class="w-full bg-[#101828] border
                                        border-slate-600 rounded-xl p-3" placeholder="Nhập lý do phân quyền..."></textarea>

                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700
                                        text-white px-6 py-3 rounded-xl mt-4">

                            <i class="fa-solid fa-shield-halved"></i>

                            Cập nhật quyền

                        </button>

                    </form>

            @else

                <div class="bg-slate-800 text-amber-400 p-4 rounded-xl">

                    <i class="fa-solid fa-lock"></i>

                    Bạn không có quyền thay đổi vai trò tài khoản này.

                </div>

            @endif

        </section>

        <h2 class="text-xl font-semibold mb-5">
            Quản lý trạng thái tài khoản
        </h2>

        @if($user->isLocked())

            <div class="bg-red-950 border border-red-800 p-4 rounded-xl mb-5">

                <p class="text-red-400 font-semibold">
                    Tài khoản đang bị khóa
                </p>

                <p class="mt-2">
                    Lý do: {{ $user->lock_reason }}
                </p>

                <p class="mt-2">
                    Thời hạn:

                    {{ $user->locked_until
            ? $user->locked_until->format('d/m/Y H:i')
            : 'Vô thời hạn' }}
                </p>

            </div>

        @endif

        @if($canManage)

            <form method="POST" action="{{ route('admin.users.moderate', $user) }}"
                onsubmit="return confirm('Bạn có chắc muốn thực hiện thao tác này?')">

                @csrf
                @method('PATCH')

                <input type="hidden" name="action" value="{{ $user->isLocked() ? 'unlock' : 'lock' }}">

                @unless($user->isLocked())

                    <label class="block text-sm mb-2">
                        Thời hạn khóa
                    </label>

                    <select name="duration" class="w-full bg-[#101828] border border-slate-600
                                                    rounded-xl p-3 mb-4">

                        <option value="1">1 ngày</option>
                        <option value="7">7 ngày</option>
                        <option value="30">30 ngày</option>
                        <option value="permanent">Vô thời hạn</option>

                    </select>

                    <label class="flex items-center gap-3 mb-5">

                        <input type="checkbox" name="hide_listings" value="1">

                        Ẩn toàn bộ tin đang bán của tài khoản này

                    </label>

                @endunless

                <label class="block text-sm mb-2">
                    Lý do xử lý
                </label>

                <textarea name="reason" required maxlength="1000" rows="4" class="w-full bg-[#101828] border border-slate-600
                                    rounded-xl p-3"
                    placeholder="Nhập lý do xử lý tài khoản...">{{ old('reason') }}</textarea>

                @if($user->isLocked())

                    <button class="bg-green-600 text-white
                                                    rounded-xl px-6 py-3 mt-4">

                        <i class="fa-solid fa-lock-open"></i>

                        Mở khóa tài khoản

                    </button>

                @else

                    <button class="bg-red-600 text-white
                                                    rounded-xl px-6 py-3 mt-4">

                        <i class="fa-solid fa-lock"></i>

                        Khóa tài khoản

                    </button>

                @endif

            </form>

        @else

            <p class="text-amber-400">
                Bạn không có quyền xử lý tài khoản này.
            </p>

        @endif

        </section>

        {{-- LỊCH SỬ XỬ LÝ --}}

        <section class="bg-[#1c2434] border border-slate-700 rounded-2xl p-6">

            <h2 class="text-xl font-semibold mb-5">
                Nhật ký xử lý tài khoản
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="text-slate-400 border-b border-slate-700">

                        <tr>

                            <th class="py-4 pr-4">Quản trị viên</th>
                            <th class="py-4 pr-4">Hành động</th>
                            <th class="py-4 pr-4">Lý do</th>
                            <th class="py-4 pr-4">Tin đã ẩn</th>
                            <th class="py-4 pr-4">Thời gian</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($logs as $log)

                                            <tr class="border-b border-slate-700">

                                                <td class="py-4 pr-4">
                                                    {{ $log->admin_name ?? 'Không xác định' }}
                                                </td>

                                                <td class="py-4 pr-4">

                                                    @if($log->action === 'lock')

                                                        <span class="text-red-400">
                                                            Khóa
                                                        </span>

                                                    @else

                                                        <span class="text-green-400">
                                                            Mở khóa
                                                        </span>

                                                    @endif

                                                </td>

                                                <td class="py-4 pr-4">
                                                    {{ $log->reason }}
                                                </td>

                                                <td class="py-4 pr-4">
                                                    {{ $log->hidden_count }}
                                                </td>

                                                <td class="py-4 pr-4">

                                                    {{ \Carbon\Carbon::parse($log->created_at)
                            ->format('d/m/Y H:i') }}

                                                </td>

                                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="py-10 text-center text-slate-400">

                                    Chưa có lịch sử xử lý

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-5">
                {{ $logs->links() }}
            </div>

        </section>

    </main>

</body>

</html>