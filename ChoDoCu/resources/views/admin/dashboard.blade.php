<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ChoDoCu Admin — Demo UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif
        }

        .nav-active {
            background: #eef2ff;
            color: #465fff
        }

        .dark .nav-active {
            background: #26345a;
            color: #a5b4fc
        }

        .card {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            background: white
        }

        .dark .card {
            background: #1c2434;
            border-color: #344054
        }

        .dark body {
            background: #101828
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800 dark:bg-[#101828] dark:text-slate-100">
    <div class="min-h-screen flex" id="app">
        <aside id="sidebar"
            class="fixed z-30 inset-y-0 left-0 w-64 bg-white dark:bg-[#1c2434] border-r border-slate-200 dark:border-slate-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 overflow-y-auto">
            <div class="h-[72px] flex items-center px-5 gap-3 border-b border-slate-100 dark:border-slate-700">
                <div class="bg-indigo-600 text-white font-bold rounded-xl p-2">CĐC</div>
                <div class="font-bold text-xl">ChoDoCu <span class="text-indigo-600">Admin</span></div>
            </div>
            <div class="px-4 pt-6 pb-3 text-xs uppercase tracking-widest text-slate-400">Quản trị</div>
            <nav class="px-3 space-y-1" id="nav"><button data-page="dashboard"
                    class="nav-item nav-active w-full flex gap-3 items-center px-4 py-3 rounded-xl text-sm font-semibold"><span>▦</span>
                    Tổng quan</button><button data-page="listings"
                    class="nav-item w-full flex gap-3 items-center px-4 py-3 rounded-xl text-sm"><span>▤</span> Tin
                    đăng</button><button data-page="users"
                    class="nav-item w-full flex gap-3 items-center px-4 py-3 rounded-xl text-sm"><span>♙</span> Người
                    dùng</button><a href="{{ route('admin.categories.index') }}"
    class="w-full flex gap-3 items-center px-4 py-3
    rounded-xl text-sm hover:bg-slate-700">

    <span>▧</span>

    Danh mục

</a><a href="{{ route('admin.reports') }}" class="w-full flex gap-3 items-center px-4 py-3
    rounded-xl text-sm hover:bg-slate-700">

                    <span>⚑</span> Báo cáo vi phạm

                </a><button data-page="notifications"
                    class="nav-item w-full flex gap-3 items-center px-4 py-3 rounded-xl text-sm"><span>♧</span> Thông
                    báo</button><button data-page="settings"
                    class="nav-item w-full flex gap-3 items-center px-4 py-3 rounded-xl text-sm"><span>⚙</span> Cài
                    đặt</button></nav>
            <div class="mx-4 mt-10 p-4 rounded-xl bg-indigo-50 dark:bg-slate-800 text-sm">
                <b>Quản trị hệ thống</b>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Xin chào, {{ auth()->user()->name }}
                </p>
            </div>
        </aside>
        <div class="flex-1 lg:ml-64 min-w-0">
            <header
                class="sticky top-0 z-20 h-[72px] bg-white dark:bg-[#1c2434] border-b border-slate-200 dark:border-slate-700 flex items-center justify-between px-5 lg:px-8">
                <div class="flex gap-4 items-center"><button id="menuBtn"
                        class="rounded-xl border border-slate-200 dark:border-slate-600 px-3 py-2">☰</button>
                    <div
                        class="hidden md:flex items-center border border-slate-200 dark:border-slate-600 rounded-xl px-4 py-2 text-sm text-slate-400 w-72">
                        ⌕ <input class="ml-2 bg-transparent outline-none w-full" placeholder="Tìm kiếm chức năng..."
                            id="searchNav"></div>
                </div>
                <div class="flex gap-3 items-center"><button id="themeBtn"
                        class="rounded-xl border border-slate-200 dark:border-slate-600 px-3 py-2"
                        title="Sáng / tối">☾</button><span
                        class="rounded-full bg-indigo-100 text-indigo-700 font-bold w-9 h-9 grid place-items-center">AD</span><span
                        class="hidden sm:block text-sm font-semibold">{{ auth()->user()->name }}</span></div>
            </header>
            <main class="p-5 lg:p-8 max-w-[1600px] mx-auto">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-6">
                    <div>
                        <h1 id="pageTitle" class="text-2xl font-bold">Tổng quan hệ thống</h1>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">ChoDoCu / Trang quản trị / <span
                                id="breadcrumb">Tổng quan</span></p>
                    </div>
                    <div class="text-sm border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2">
                        📅 Dữ liệu năm {{ $year }}
                    </div>
                </div>

                <section id="dashboard" class="page">

                    <!-- 4 thẻ thống kê -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-5">

                        <!-- Người dùng -->
                        <div class="card p-6">
                            <div class="text-2xl mb-5">♙</div>
                            <p class="text-sm text-slate-500">Người dùng</p>

                            <div class="flex justify-between items-center mt-2">
                                <b class="text-3xl">
                                    {{ number_format($totalUsers, 0, ',', '.') }}
                                </b>
                                <span class="text-xs text-slate-400">
                                    Tổng tài khoản
                                </span>
                            </div>
                        </div>

                        <!-- Tin đang bán -->
                        <div class="card p-6">
                            <div class="text-2xl mb-5">▤</div>
                            <p class="text-sm text-slate-500">Tin đang bán</p>

                            <div class="flex justify-between items-center mt-2">
                                <b class="text-3xl">
                                    {{ number_format($totalListings, 0, ',', '.') }}
                                </b>
                                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-lg">
                                    Đang hiển thị
                                </span>
                            </div>
                        </div>

                        <!-- Chờ duyệt -->
                        <div class="card p-6">
                            <div class="text-2xl mb-5">◷</div>
                            <p class="text-sm text-slate-500">Chờ duyệt</p>

                            <div class="flex justify-between items-center mt-2">
                                <b class="text-3xl">
                                    {{ number_format($pendingListings, 0, ',', '.') }}
                                </b>
                                <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">
                                    Cần xử lý
                                </span>
                            </div>
                        </div>

                        <!-- Báo cáo -->
                        <div class="card p-6">
                            <div class="text-2xl mb-5">⚑</div>
                            <p class="text-sm text-slate-500">Báo cáo</p>

                            <div class="flex justify-between items-center mt-2">
                                <b class="text-3xl">
                                    {{ $totalReports === null ? '—' : number_format($totalReports) }}
                                </b>
                                <span class="text-xs text-slate-400">
                                    Chưa triển khai
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Biểu đồ -->
                    <div class="grid grid-cols-1 xl:grid-cols-5 gap-5 mb-5">

                        <!-- Tin đăng theo tháng -->
                        <div class="card p-6 xl:col-span-3">
                            <h2 class="font-bold text-lg">
                                Tin đăng theo tháng
                            </h2>
                            <p class="text-sm text-slate-400">
                                Số lượng tin đăng mới năm {{ $year }}
                            </p>
                            <div id="monthlyChart"></div>
                        </div>

                        <!-- Kiểm duyệt -->
                        <div class="card p-6 xl:col-span-2">
                            <h2 class="font-bold text-lg">
                                Mục tiêu kiểm duyệt
                            </h2>
                            <p class="text-sm text-slate-400">
                                Ước tính tỷ lệ xử lý tin trong tháng
                            </p>

                            <div id="goalChart"></div>

                            <div class="grid grid-cols-3 text-center border-t dark:border-slate-700 pt-4 text-sm">

                                <div>
                                    Chờ duyệt<br>
                                    <b>{{ number_format($pendingThisMonth) }}</b>
                                </div>

                                <div>
                                    Đã duyệt<br>
                                    <b>{{ number_format($approvedThisMonth) }}</b>
                                </div>

                                <div>
                                    Tỷ lệ xử lý<br>
                                    <b>{{ number_format($moderationRate, 2) }}%</b>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Hoạt động hệ thống -->
                    <div class="card p-6 mb-5">
                        <h2 class="font-bold text-lg">
                            Hoạt động hệ thống
                        </h2>
                        <p class="text-sm text-slate-400">
                            Xu hướng tin đăng và người dùng năm {{ $year }}
                        </p>
                        <div id="activityChart"></div>
                    </div>

                    <!-- Tin chờ duyệt gần đây -->
                    <div class="card p-6">
                        <h2 class="font-bold text-lg mb-4">
                            Tin chờ duyệt gần đây
                        </h2>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="text-slate-400 text-left border-b dark:border-slate-700">
                                    <tr>
                                        <th class="py-3">Sản phẩm</th>
                                        <th>Người bán</th>
                                        <th>Giá</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>

                                <tbody id="recentTable">
                                    @forelse ($recentPending as $listing)
                                                                    <tr class="border-b dark:border-slate-700">

                                                                        <td class="py-3 font-medium">
                                                                            {{ $listing->title }}
                                                                        </td>

                                                                        <td>
                                                                            {{ $listing->user?->name ?? 'Không xác định' }}
                                                                        </td>

                                                                        <td>
                                                                            {{ $listing->price !== null
                                        ? number_format($listing->price, 0, ',', '.') . ' đ'
                                        : 'Thỏa thuận' }}
                                                                        </td>

                                                                        <td>
                                                                            <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">
                                                                                Chờ duyệt
                                                                            </span>
                                                                        </td>

                                                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-slate-400">
                                                Không có tin đăng chờ duyệt.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>

                <section id="generic" class="page hidden">
                    <div class="card p-6">
                        <div class="flex flex-wrap gap-3 justify-between mb-5">
                            <div>
                                <h2 id="tableTitle" class="font-bold text-lg">Danh sách</h2>
                                <p class="text-sm text-slate-400">Quản lý dữ liệu hệ thống</p>
                            </div>
                            <div class="flex gap-2"><input id="filterTable"
                                    class="border dark:border-slate-600 dark:bg-slate-800 rounded-xl px-3 py-2 text-sm"
                                    placeholder="Tìm trong bảng..."><button id="addBtn"
                                    class="bg-indigo-600 text-white rounded-xl px-4 py-2 text-sm">+ Thêm mới</button>
                            </div>
                            <select id="statusFilter" class="border dark:border-slate-600
    dark:bg-slate-800 rounded-xl px-3 py-2 text-sm">

                                <option value="">Tất cả trạng thái</option>
                                <option value="Chờ duyệt">Chờ duyệt</option>
                                <option value="Đang bán">Đang bán</option>
                                <option value="Đã bán">Đã bán</option>
                                <option value="Từ chối">Từ chối</option>
                                <option value="Đã ẩn">Đã ẩn</option>

                            </select>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead id="genericHead" class="border-b dark:border-slate-700 text-slate-400"></thead>
                                <tbody id="genericBody"></tbody>
                            </table>
                            <div id="pagination" class="flex flex-wrap items-center justify-between
    gap-4 mt-5 pt-5 border-t dark:border-slate-700">

                                <div class="flex items-center gap-3">
                                    <span id="paginationInfo" class="text-sm text-slate-400">
                                    </span>

                                    <select id="pageSize" class="border rounded-lg px-3 py-2 text-sm
            dark:bg-slate-800 dark:border-slate-600">

                                        <option value="10">10 dòng</option>
                                        <option value="20">20 dòng</option>
                                        <option value="50">50 dòng</option>
                                        <option value="100">100 dòng</option>

                                    </select>
                                </div>

                                <div id="paginationButtons" class="flex items-center gap-2">
                                </div>

                            </div>
                        </div>
                        <p class="text-xs text-slate-400 mt-5">Kiểm duyệt tin đăng lưu vào hệ thống khi backend đã được
                            kết nối.</p>
                    </div>
                </section>
            </main>
        </div>
    </div>
    <div id="toast"
        class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white rounded-xl px-5 py-3 shadow-xl hidden text-sm"></div>
    <script>
        const titles = {
            dashboard: 'Tổng quan hệ thống',
            listings: 'Quản lý tin đăng',
            users: 'Quản lý người dùng',
            categories: 'Quản lý danh mục',
            reports: 'Báo cáo vi phạm',
            notifications: 'Thông báo',
            settings: 'Cài đặt hệ thống'
        };
        let current = 'dashboard';
        let currentPage = 1;
        let pageSize = 10;
        const listingsData = @json($listings);
        const usersData = @json($users);

        const statusNames = {
            published: 'Đang bán',
            pending: 'Chờ duyệt',
            sold: 'Đã bán',
            rejected: 'Từ chối',
            draft: 'Bản nháp',
            hidden: 'Đã ẩn',
        };

        const data = {
            listings: {
                title: 'Danh sách tin đăng',
                head: [
                    'ID',
                    'Tiêu đề',
                    'Người bán',
                    'Giá bán',
                    'Trạng thái',
                    'Ngày đăng'
                ],
                rows: listingsData.map(item => [
                    item.id,
                    item.title,
                    item.user?.name ?? 'Không xác định',
                    item.price != null
                        ? Number(item.price).toLocaleString('vi-VN') + ' đ'
                        : 'Thỏa thuận',
                    statusNames[item.status] ?? item.status,
                    item.created_at
                        ? new Date(item.created_at).toLocaleDateString('vi-VN')
                        : ''
                ])
            },

            users: {
                title: 'Danh sách người dùng',

                head: [
                    'ID',
                    'Họ và tên',
                    'Email',
                    'Vai trò',
                    'Tin đăng',
                    'Trạng thái',
                    'Ngày đăng ký'
                ],

                rows: usersData.map(item => [
                    item.id,
                    item.name,
                    item.email,
                    item.role,
                    item.listings_count,
                    item.status,

                    item.created_at
                        ? new Date(item.created_at)
                            .toLocaleDateString('vi-VN')
                        : ''
                ])
            }
        };
        function toast(msg) {
            const el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.remove('hidden');
            setTimeout(() => el.classList.add('hidden'), 2600)
        }

        function renderTable(filter = '') {
            const item = data[current];

            const head = document.getElementById('genericHead');
            const body = document.getElementById('genericBody');

            head.replaceChildren();
            body.replaceChildren();

            if (!item) {
                document.getElementById('tableTitle').textContent =
                    titles[current];

                const row = body.insertRow();
                row.insertCell().textContent = 'Chưa kết nối dữ liệu';
                document.getElementById('paginationInfo').textContent = '';
                document.getElementById('paginationButtons').replaceChildren();
                return;
            }

            document.getElementById('tableTitle').textContent =
                item.title;

            const headerRow = head.insertRow();

            [...item.head, 'Thao tác'].forEach(value => {
                const th = document.createElement('th');
                th.className = 'py-3 pr-5 whitespace-nowrap';
                th.textContent = value;
                headerRow.appendChild(th);
            });

            const statusFilter =
                document.getElementById('statusFilter').value;

            const filteredRows = item.rows.filter(row => {

                const matchesSearch = row.join(' ')
                    .toLowerCase()
                    .includes(filter.toLowerCase());

                const matchesStatus =
                    current !== 'listings' ||
                    !statusFilter ||
                    row[4] === statusFilter;

                return matchesSearch && matchesStatus;
            });
            const totalRows = filteredRows.length;

            const totalPages = Math.max(
                1, Math.ceil(totalRows / pageSize)
            );

            currentPage = Math.min(currentPage, totalPages);

            const start = (currentPage - 1) * pageSize;
            const end = start + pageSize;

            const rows = filteredRows.slice(start, end);

            renderPagination(totalRows, totalPages);

            rows.forEach(values => {
                const tr = body.insertRow();
                tr.className = 'border-b dark:border-slate-700';

                values.forEach(value => {
                    const td = tr.insertCell();
                    td.className = 'py-4 pr-5 whitespace-nowrap';
                    td.textContent = value ?? '';

                    if (value === 'Đang bán') {
                        td.classList.add('text-green-500');
                    }

                    if (value === 'Chờ duyệt') {
                        td.classList.add('text-amber-500');
                    }

                    if (value === 'Từ chối') {
                        td.classList.add('text-red-500');
                    }
                    if (value === 'Hoạt động') {
                        td.classList.add('text-green-500');
                    }

                    if (value === 'Đã khóa') {
                        td.classList.add('text-red-500');
                    }
                });

                const action = tr.insertCell();

                const actions = document.createElement('div');

                actions.className = 'flex items-center gap-3';

                function addAction(label, color, callback) {

                    const btn = document.createElement('button');

                    btn.type = 'button';
                    btn.textContent = label;
                    btn.className = color + ' text-sm font-semibold';
                    btn.onclick = callback;

                    actions.appendChild(btn);
                }

                if (current === 'listings') {

                    const id = values[0];
                    const status = values[4];

                    addAction('Xem', 'text-indigo-500', () => {
                        viewListing(id);
                    });

                    if (status === 'Chờ duyệt') {

                        addAction('Duyệt', 'text-green-500', () => {
                            moderateListing(id, 'published');
                        });

                        addAction('Từ chối', 'text-red-500', () => {
                            moderateListing(id, 'rejected');
                        });
                    }

                    if (status === 'Đang bán') {

                        addAction('Ẩn tin', 'text-amber-500', () => {
                            moderateListing(id, 'hidden');
                        });
                    }

                    if (
                        status === 'Từ chối' ||
                        status === 'Đã ẩn'
                    ) {

                        addAction('Duyệt lại', 'text-blue-500', () => {
                            moderateListing(id, 'pending');
                        });
                    }

                } else if (current === 'users') {

                    const user = usersData.find(
                        item => String(item.id) === String(values[0])
                    );

                    if (user) {

                        const url = @json(route(
                            'admin.users.show',
                            ['user' => '__ID__']
                        ));

                        const detailUrl = url.replace(
                            '__ID__',
                            encodeURIComponent(user.id)
                        );

                        addAction('Xem', 'text-indigo-500', () => {
                            window.location.href = detailUrl;
                        });

                        if (user.can_manage) {

                            if (user.status === 'Hoạt động') {

                                addAction('Khóa', 'text-red-500', () => {

                                    window.location.href =
                                        detailUrl + '#account-action';
                                });

                            } else {

                                addAction('Mở khóa', 'text-green-500', () => {

                                    window.location.href =
                                        detailUrl + '#account-action';
                                });
                            }
                        }
                    }

                } else {

                    addAction('Xem', 'text-indigo-500', () => {
                        toast('ID: ' + values[0]);
                    });
                }

                action.appendChild(actions);
            });

            if (!rows.length) {
                const tr = body.insertRow();
                const td = tr.insertCell();

                td.colSpan = item.head.length + 1;
                td.className = 'py-6 text-center text-slate-400';
                td.textContent = 'Không có dữ liệu phù hợp';
            }
        }
        const moderateUrl = @json(\Illuminate\Support\Facades\Route::has('admin.listings.moderate') ? route('admin.listings.moderate', ['listing' => '__ID__']) : null);
        const previewUrl = @json(\Illuminate\Support\Facades\Route::has('admin.listings.preview') ? route('admin.listings.preview', ['listing' => '__ID__']) : null);
        const processingListings = new Set();

        function viewListing(id) {
            if (!previewUrl) return toast('Chưa cấu hình route xem chi tiết.');
            window.open(previewUrl.replace('__ID__', encodeURIComponent(id)), '_blank', 'noopener,noreferrer');
        }

        async function moderateListing(id, status) {
            if (!moderateUrl) return toast('Chưa cấu hình route kiểm duyệt.');
            if (processingListings.has(id)) return;
            let reason = null;
            if (status === 'rejected') {
                reason = prompt('Nhập lý do từ chối tin đăng:');
                if (reason === null) return;
                reason = reason.trim();
                if (!reason || reason.length > 1000) return toast('Lý do phải từ 1 đến 1000 ký tự.');
            } else {
                const messages = {
                    published: 'Bạn muốn duyệt tin đăng này?',
                    hidden: 'Bạn muốn ẩn tin đăng này?',
                    pending: 'Chuyển tin về trạng thái chờ duyệt?'
                };
                if (!confirm(messages[status])) return;
            }
            processingListings.add(id);
            try {
                const response = await fetch(moderateUrl.replace('__ID__', encodeURIComponent(id)), {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status, reason })
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || !result.success) throw new Error(result.message || `Kiểm duyệt thất bại (HTTP ${response.status}).`);
                const row = data.listings.rows.find(r => String(r[0]) === String(id));
                if (row) row[4] = statusNames[result.status] ?? result.status;
                if (current === 'listings') renderTable(document.getElementById('filterTable').value);
                toast(result.message);
            } catch (error) {
                toast(error.message || 'Lỗi kết nối máy chủ.');
            } finally {
                processingListings.delete(id);
            }
        }

        function renderPagination(totalRows, totalPages) {

            const container = document.getElementById(
                'paginationButtons'
            );

            const info = document.getElementById(
                'paginationInfo'
            );

            container.replaceChildren();

            const start = totalRows === 0
                ? 0
                : (currentPage - 1) * pageSize + 1;

            const end = Math.min(
                currentPage * pageSize,
                totalRows
            );

            info.textContent =
                `Hiển thị ${start} - ${end} / ${totalRows} dữ liệu`;

            function createButton(label, targetPage, disabled, active) {

                const btn = document.createElement('button');

                btn.textContent = label;

                btn.className =
                    'px-3 py-2 rounded-lg text-sm border transition ';

                if (active) {
                    btn.className +=
                        'bg-indigo-600 text-white border-indigo-600';
                } else {
                    btn.className +=
                        'dark:border-slate-600 hover:bg-slate-200 ' +
                        'dark:hover:bg-slate-700';
                }

                if (disabled) {
                    btn.disabled = true;
                    btn.className +=
                        ' opacity-40 cursor-not-allowed';
                }

                btn.onclick = () => {

                    currentPage = targetPage;

                    renderTable(
                        document.getElementById('filterTable').value
                    );
                };

                container.appendChild(btn);
            }

            createButton('«', 1, currentPage === 1, false);

            createButton(
                '‹',
                currentPage - 1,
                currentPage === 1,
                false
            );

            const firstPage = Math.max(1, currentPage - 2);
            const lastPage = Math.min(totalPages, currentPage + 2);

            for (let i = firstPage; i <= lastPage; i++) {

                createButton(
                    i,
                    i,
                    false,
                    currentPage === i
                );
            }

            createButton(
                '›',
                currentPage + 1,
                currentPage === totalPages,
                false
            );

            createButton(
                '»',
                totalPages,
                currentPage === totalPages,
                false
            );
        }
        function page(p) {

            current = p;
            document.getElementById('addBtn')
                .classList.toggle('hidden', p === 'users');
            currentPage = 1;
            document.getElementById('dashboard').classList.toggle('hidden', p !== 'dashboard');
            document.getElementById('generic').classList.toggle('hidden', p === 'dashboard');
            document.getElementById('pageTitle').textContent = titles[p];
            document.getElementById('breadcrumb').textContent = titles[p];
            document.querySelectorAll('.nav-item').forEach(el => el.classList.toggle('nav-active', el.dataset.page === p));
            document.getElementById('statusFilter')
                .classList.toggle('hidden', p !== 'listings');

            document.getElementById('statusFilter').value = '';
            if (p !== 'dashboard') {
                document.getElementById('filterTable').value = '';
                renderTable()
            }
            document.getElementById('sidebar').classList.add('-translate-x-full')

        }
        document.querySelectorAll('.nav-item').forEach(b => b.onclick = () => page(b.dataset.page));
        document.getElementById('menuBtn').onclick = () => document.getElementById('sidebar').classList.toggle(
            '-translate-x-full');
        document.getElementById('themeBtn').onclick = () => {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('cdc-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light')
        };
        if (localStorage.getItem('cdc-theme') === 'dark') document.documentElement.classList.add('dark');
        document.getElementById('filterTable').oninput = e => {

            currentPage = 1;

            renderTable(e.target.value);
        };

        document.getElementById('statusFilter').onchange = () => {

            currentPage = 1;

            renderTable(
                document.getElementById('filterTable').value
            );
        };
        document.getElementById('pageSize').onchange = e => {

            pageSize = Number(e.target.value);

            currentPage = 1;

            renderTable(
                document.getElementById('filterTable').value
            );
        };
        document.getElementById('addBtn').onclick = () => toast('Chức năng thêm mới sẽ được kết nối Laravel sau.');
        document.getElementById('searchNav').oninput = e => {
            const s = e.target.value.toLowerCase();
            const found = Object.keys(titles).find(k => titles[k].toLowerCase().includes(s));
            if (s && found) page(found)
        };
        const requestedPage =
            new URLSearchParams(window.location.search).get('page');

        if (requestedPage === 'users') {
            page('users');
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const months = [
                'T1', 'T2', 'T3', 'T4',
                'T5', 'T6', 'T7', 'T8',
                'T9', 'T10', 'T11', 'T12'
            ];

            const listings = @json($monthlyListings);
            const users = @json($monthlyUsers);
            const moderationRate = @json($moderationRate);

            // 1. Biểu đồ tin đăng theo tháng
            new ApexCharts(
                document.querySelector('#monthlyChart'), {
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Tin đăng mới',
                    data: listings
                }],
                xaxis: {
                    categories: months
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '42%'
                    }
                },
                colors: ['#6679FF'],
                dataLabels: {
                    enabled: false
                },
                yaxis: {
                    min: 0,
                    labels: {
                        formatter: value => Math.round(value)
                    }
                }
            }
            ).render();

            // 2. Biểu đồ kiểm duyệt
            new ApexCharts(
                document.querySelector('#goalChart'), {
                chart: {
                    type: 'radialBar',
                    height: 240
                },
                series: [moderationRate],
                colors: ['#6679FF'],
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        hollow: {
                            size: '65%'
                        },
                        dataLabels: {
                            name: {
                                show: false
                            },
                            value: {
                                offsetY: -5,
                                fontSize: '26px',
                                formatter: value =>
                                    Number(value).toFixed(2) + '%'
                            }
                        }
                    }
                },
                labels: ['Đã xử lý']
            }
            ).render();

            // 3. Biểu đồ hoạt động hệ thống
            new ApexCharts(
                document.querySelector('#activityChart'), {
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Tin đăng mới',
                    data: listings
                },
                {
                    name: 'Người dùng mới',
                    data: users
                }
                ],
                xaxis: {
                    categories: months
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: [
                    '#6679FF',
                    '#10B981'
                ],
                dataLabels: {
                    enabled: false
                }
            }
            ).render();

        });

    </script>
</body>

</html>