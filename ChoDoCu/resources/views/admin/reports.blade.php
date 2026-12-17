<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Quản lý báo cáo - ChoDoCu</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#101828] text-slate-100 min-h-screen">

    @php
        $statusNames = [
            'pending' => 'Chờ xử lý',
            'resolved' => 'Đã xử lý',
            'dismissed' => 'Không chấp nhận',
        ];

        $statusColors = [
            'pending' => 'text-amber-400',
            'resolved' => 'text-green-400',
            'dismissed' => 'text-slate-400',
        ];

        $filters = [
            'all' => 'Tất cả báo cáo',
            'pending' => 'Chờ xử lý',
            'resolved' => 'Đã xử lý',
            'dismissed' => 'Không chấp nhận',
        ];
    @endphp

    <main class="max-w-7xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold">
                Quản lý báo cáo vi phạm
            </h1>

            <a href="{{ route('admin') }}" class="bg-slate-700 px-4 py-3 rounded-xl">
                ← Dashboard
            </a>

        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

            @foreach($filters as $value => $label)

                    <a href="{{ route('admin.reports', ['status' => $value]) }}" class="bg-[#1c2434] border rounded-2xl p-5
                                    {{ $status === $value
                ? 'border-indigo-500'
                : 'border-slate-700' }}">

                        <p class="text-sm text-slate-400">
                            {{ $label }}
                        </p>

                        <h2 class="text-3xl font-bold mt-3">
                            {{ $counts[$value] }}
                        </h2>

                    </a>

            @endforeach

        </div>

        @if(session('success'))

            <div class="bg-green-900/30 text-green-400
                        p-4 rounded-xl mb-5">

                {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-900/30 text-red-400
                        p-4 rounded-xl mb-5">

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <div class="space-y-4">

            @forelse($reports as $report)

                    <section class="bg-[#1c2434] border
                                    border-slate-700 rounded-2xl p-6">

                        <div class="flex justify-between
                                        flex-wrap gap-3 mb-4">

                            <div>

                                <p class="text-sm text-slate-400">
                                    Báo cáo #{{ $report->id }}
                                </p>

                                <h2 class="text-lg font-bold mt-1">

                                    {{ $report->listing?->title
                ?? 'Tin đăng không tồn tại' }}

                                </h2>

                            </div>

                            <span class="text-sm font-semibold
                                            {{ $statusColors[$report->status] ?? '' }}">

                                {{ $statusNames[$report->status]
                ?? $report->status }}

                            </span>

                        </div>
                        @if($report->listing)

                                <div class="bg-[#101828] border border-slate-700
                                            rounded-xl p-4 mb-5">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                        <!-- HÌNH ẢNH SẢN PHẨM -->
                                        <div>

                                            @if($report->listing->images->isNotEmpty())

                                                <div class="grid grid-cols-2 gap-3">

                                                    @foreach($report->listing->images as $image)

                                                        <a href="{{ $image->image_path }}" target="_blank" rel="noopener noreferrer">

                                                            <img src="{{ $image->image_path }}" alt="{{ $report->listing->title }}"
                                                                loading="lazy" class="w-full h-48 object-contain
                                                                                        bg-slate-800 rounded-xl
                                                                                        cursor-zoom-in">

                                                        </a>

                                                    @endforeach

                                                </div>

                                            @else

                                                <div class="h-48 flex items-center
                                                                        justify-center bg-slate-800
                                                                        rounded-xl text-slate-400">

                                                    Không có hình ảnh

                                                </div>

                                            @endif

                                        </div>

                                        <!-- THÔNG TIN SẢN PHẨM -->
                                        <div>

                                            <h2 class="text-xl font-bold mb-3">

                                                {{ $report->listing->title }}

                                            </h2>

                                            <p class="text-2xl font-bold
                                                        text-green-400 mb-5">

                                                {{ $report->listing->price !== null
                            ? number_format(
                                $report->listing->price,
                                0,
                                ',',
                                '.'
                            ) . ' đ'
                            : 'Thỏa thuận' }}

                                            </p>

                                            <div class="space-y-3 text-sm">

                                                <p>
                                                    <span class="text-slate-400">
                                                        Người bán:
                                                    </span>

                                                    {{ $report->listing->user?->name
                            ?? 'Không xác định' }}
                                                </p>

                                                <p>
                                                    <span class="text-slate-400">
                                                        Danh mục:
                                                    </span>

                                                    {{ $report->listing->category?->name
                            ?? 'Không xác định' }}
                                                </p>

                                                <p>
                                                    <span class="text-slate-400">
                                                        Số điện thoại:
                                                    </span>

                                                    {{ $report->listing->phone
                            ?? 'Chưa cung cấp' }}
                                                </p>

                                                <p>
                                                    <span class="text-slate-400">
                                                        Khu vực:
                                                    </span>

                                                    {{ $report->listing->district }},
                                                    {{ $report->listing->province }}
                                                </p>

                                                <p>
                                                    <span class="text-slate-400">
                                                        Tình trạng:
                                                    </span>

                                                    {{ $report->listing->condition === 'new'
                            ? 'Đồ mới'
                            : 'Đã qua sử dụng' }}
                                                </p>

                                            </div>

                                            <div class="mt-5">

                                                <h3 class="font-bold mb-2">
                                                    Mô tả sản phẩm
                                                </h3>

                                                <div class="text-sm text-slate-300
                                                            whitespace-pre-wrap break-words">{{ $report->listing->description }}</div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                        @endif
                        <div class="grid grid-cols-1
                                        md:grid-cols-2 gap-4 text-sm">

                            <div>
                                <p class="text-slate-400">
                                    Người báo cáo
                                </p>

                                <p class="mt-1">
                                    {{ $report->user?->name
                ?? 'Không xác định' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-slate-400">
                                    Lý do báo cáo
                                </p>

                                <p class="text-red-400 mt-1">

                                    {{ \App\Models\Report::REASONS[$report->reason]
                ?? $report->reason }}

                                </p>
                            </div>

                            <div>
                                <p class="text-slate-400">
                                    Ngày báo cáo
                                </p>

                                <p class="mt-1">

                                    {{ $report->created_at
                ->format('d/m/Y H:i') }}

                                </p>
                            </div>

                            <div>
                                <p class="text-slate-400">
                                    Trạng thái tin đăng
                                </p>

                                <p class="mt-1">

                                    {{ $report->listing?->status
                ?? 'Không tồn tại' }}

                                </p>
                            </div>

                        </div>

                        <div class="mt-5 p-4 bg-[#101828]
                                        rounded-xl">

                            <strong class="text-sm">
                                Mô tả báo cáo
                            </strong>

                            <p class="text-slate-300 mt-2
                                            whitespace-pre-wrap break-words">

                                {{ $report->description
                ?: 'Không có mô tả bổ sung.' }}

                            </p>

                        </div>

                        @if($report->listing && !$report->listing->trashed())

                                    <div class="flex flex-wrap gap-3 mt-5 mb-5">

                                        @if($report->listing->status === 'published')

                                                    <a href="{{ route(
                                                'listings.show',
                                                $report->listing->slug
                                            ) }}" target="_blank" rel="noopener noreferrer" class="bg-indigo-600 hover:bg-indigo-700
                                                text-white px-5 py-3 rounded-xl text-sm">

                                                        Xem tin đăng

                                                    </a>

                                        @endif

                                        <a href="{{ route(
                                'admin.listings.preview',
                                $report->listing->id
                            ) }}" class="bg-amber-600 hover:bg-amber-700
                                text-white px-5 py-3 rounded-xl text-sm">

                                            Kiểm duyệt tin đăng

                                        </a>

                                    </div>

                        @endif

                        @if($report->status === 'pending')

                                    <form method="POST" class="mt-5" action="{{ route(
                                'admin.reports.resolve',
                                $report->id
                            ) }}">

                                        @csrf
                                        @method('PATCH')

                                        <textarea name="admin_note" rows="3" maxlength="1000" required
                                            placeholder="Nhập kết quả hoặc lý do xử lý báo cáo..." class="bg-[#101828] border
                                                                        border-slate-600 rounded-xl
                                                                        p-3 w-full"></textarea>

                                        <div class="flex gap-3 mt-3">

                                            <button type="submit" name="status" value="resolved" class="bg-green-600 hover:bg-green-700
                                                                            px-5 py-3 rounded-xl">

                                                Xác nhận đã xử lý

                                            </button>

                                            <button type="submit" name="status" value="dismissed" class="bg-slate-700 hover:bg-slate-600
                                                                            px-5 py-3 rounded-xl">

                                                Không chấp nhận

                                            </button>

                                        </div>

                                    </form>

                        @else

                                <div class="mt-5 text-sm
                                                            border-t border-slate-700 pt-4">

                                    <p class="text-slate-400">
                                        Người xử lý:
                                        {{ $report->reviewer?->name
                            ?? 'Không xác định' }}
                                    </p>

                                    <p class="text-slate-300 mt-2">
                                        {{ $report->admin_note }}
                                    </p>

                                </div>

                        @endif

                    </section>

            @empty

                <div class="text-center text-slate-400 p-12">

                    Chưa có báo cáo nào.

                </div>

            @endforelse

        </div>

        <div class="mt-6">
            {{ $reports->links() }}
        </div>

    </main>

</body>

</html>