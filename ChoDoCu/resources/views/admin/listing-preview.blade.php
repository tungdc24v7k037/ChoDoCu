<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kiểm duyệt tin đăng - ChoDoCu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, system-ui, sans-serif;
        }

        .card {
            background: #1c2434;
            border: 1px solid #344054;
            border-radius: 18px;
        }

        .thumbnail {
            transition: all 0.2s;
        }

        .thumbnail:hover {
            opacity: 0.8;
        }

        .thumbnail.active {
            border-color: #818cf8;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>

<body class="bg-[#101828] text-slate-100 min-h-screen">

    @php
        $statusNames = [
            'pending' => 'Chờ duyệt',
            'published' => 'Đang bán',
            'rejected' => 'Từ chối',
            'hidden' => 'Đã ẩn',
            'sold' => 'Đã bán',
            'draft' => 'Bản nháp',
        ];

        $statusColors = [
            'pending' => 'text-amber-400 bg-amber-500/10',
            'published' => 'text-green-400 bg-green-500/10',
            'rejected' => 'text-red-400 bg-red-500/10',
            'hidden' => 'text-slate-400 bg-slate-500/10',
            'sold' => 'text-blue-400 bg-blue-500/10',
            'draft' => 'text-slate-400 bg-slate-500/10',
        ];

        $conditionNames = [
            'new' => 'Mới',
            'used' => 'Đã qua sử dụng',
            'like_new' => 'Như mới',
        ];

        $images = $listing->images
            ->sortByDesc('is_primary')
            ->values();

        $imageUrls = $images->map(
            fn ($image) => $image->image_path
        )->values();

        $address = collect([
            $listing->address,
            $listing->ward,
            $listing->district,
            $listing->province,
        ])->filter()->implode(', ');
    @endphp

    <main class="max-w-7xl mx-auto p-4 md:p-8">

        <!-- Tiêu đề -->
        <div class="flex flex-wrap justify-between
            items-center gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold">
                    Chi tiết tin đăng #{{ $listing->id }}
                </h1>

                <p class="text-slate-400 text-sm mt-2">
                    ChoDoCu / Quản trị / Kiểm duyệt tin đăng
                </p>
            </div>

            <a href="{{ route('admin') }}"
                class="bg-slate-700 hover:bg-slate-600
                px-4 py-3 rounded-xl text-sm">

                ← Quay lại

            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- HÌNH ẢNH SẢN PHẨM -->
            <section class="card p-5">

                <div class="flex justify-between
                    items-center mb-4">

                    <h2 class="font-bold text-lg">
                        Hình ảnh sản phẩm
                    </h2>

                    <span class="text-slate-400 text-sm">
                        {{ $images->count() }} hình ảnh
                    </span>
                </div>

                @if($images->isNotEmpty())

                    <!-- Ảnh lớn -->
                    <div class="relative bg-[#101828]
                        rounded-xl overflow-hidden">

                        <img
                            id="mainImage"
                            src="{{ $images->first()->image_path }}"
                            alt="Hình ảnh sản phẩm"
                            onclick="openLightbox()"
                            onerror="imageError(this)"
                            class="w-full h-[380px]
                            object-contain cursor-zoom-in">

                        @if($images->count() > 1)

                            <button type="button"
                                onclick="changeImage(-1)"
                                class="absolute left-3 top-1/2
                                -translate-y-1/2 bg-black/60
                                rounded-full w-10 h-10">

                                ❮

                            </button>

                            <button type="button"
                                onclick="changeImage(1)"
                                class="absolute right-3 top-1/2
                                -translate-y-1/2 bg-black/60
                                rounded-full w-10 h-10">

                                ❯

                            </button>

                        @endif

                        <span id="imageCounter"
                            class="absolute bottom-3 right-3
                            bg-black/70 px-3 py-1
                            rounded-lg text-sm">

                            1 / {{ $images->count() }}

                        </span>

                    </div>

                    <!-- Danh sách ảnh nhỏ -->
                    <div class="grid grid-cols-4 sm:grid-cols-5
                        gap-3 mt-4">

                        @foreach($images as $index => $image)

                            <button type="button"
                                onclick="selectImage({{ $index }})"
                                class="thumbnail relative border-2
                                rounded-xl overflow-hidden
                                {{ $index === 0
                                    ? 'active border-indigo-400'
                                    : 'border-slate-700' }}">

                                <img
                                    src="{{ $image->image_path }}"
                                    alt="Ảnh {{ $index + 1 }}"
                                    loading="lazy"
                                    onerror="imageError(this)"
                                    class="w-full h-20 object-cover">

                                @if($image->is_primary)

                                    <span class="absolute bottom-0
                                        left-0 right-0 bg-indigo-600
                                        text-white text-[10px] py-1">

                                        Ảnh đại diện

                                    </span>

                                @endif

                            </button>

                        @endforeach

                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Bấm vào ảnh lớn để xem toàn màn hình.
                    </p>

                @else

                    <div class="h-[380px] rounded-xl
                        bg-[#101828] flex items-center
                        justify-center text-slate-400">

                        Sản phẩm chưa có hình ảnh.

                    </div>

                @endif

            </section>

            <!-- THÔNG TIN SẢN PHẨM -->
            <section class="card p-6">

                <div class="flex justify-between
                    items-start gap-3 mb-5">

                    <h2 class="text-xl font-bold">
                        {{ $listing->title }}
                    </h2>

                    <span class="shrink-0 text-xs
                        px-3 py-2 rounded-lg
                        {{ $statusColors[$listing->status]
                            ?? 'text-slate-400' }}">

                        {{ $statusNames[$listing->status]
                            ?? $listing->status }}

                    </span>

                </div>

                <div class="text-3xl font-bold
                    text-green-400 mb-6">

                    {{ $listing->price !== null
                        ? number_format(
                            $listing->price, 0, ',', '.'
                        ) . ' đ'
                        : 'Thỏa thuận' }}

                </div>

                <div class="grid grid-cols-2 gap-6 text-sm">

                    <div>
                        <p class="text-slate-400 mb-2">
                            Người bán
                        </p>

                        <p>
                            {{ $listing->user?->name
                                ?? 'Không xác định' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 mb-2">
                            Danh mục
                        </p>

                        <p>
                            {{ $listing->category?->name
                                ?? 'Không xác định' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 mb-2">
                            Số điện thoại
                        </p>

                        <p>
                            {{ $listing->phone
                                ?? 'Chưa cung cấp' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 mb-2">
                            Tình trạng sản phẩm
                        </p>

                        <p>
                            {{ $conditionNames[$listing->condition]
                                ?? $listing->condition }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 mb-2">
                            Ngày đăng
                        </p>

                        <p>
                            {{ $listing->created_at?->format(
                                'd/m/Y H:i'
                            ) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 mb-2">
                            Cập nhật lần cuối
                        </p>

                        <p>
                            {{ $listing->updated_at?->format(
                                'd/m/Y H:i'
                            ) }}
                        </p>
                    </div>

                    <div class="col-span-2">

                        <p class="text-slate-400 mb-2">
                            Địa chỉ
                        </p>

                        <p>
                            {{ $address ?: 'Chưa cung cấp' }}
                        </p>

                    </div>

                </div>

            </section>

        </div>

        <!-- MÔ TẢ SẢN PHẨM -->
        <section class="card p-6 mt-6">

            <h2 class="font-bold text-lg mb-5">
                Mô tả sản phẩm
            </h2>

            <div class="whitespace-pre-wrap break-words
                text-slate-300 leading-relaxed">{{ $listing->description }}</div>

        </section>

        <!-- LÝ DO TỪ CHỐI -->
        @if($listing->rejection_reason)

            <section class="bg-red-950/30 border
                border-red-900 rounded-2xl p-6 mt-6">

                <h2 class="text-red-400 font-bold mb-3">
                    Lý do từ chối
                </h2>

                <p class="whitespace-pre-wrap">
                    {{ $listing->rejection_reason }}
                </p>

            </section>

        @endif

        <!-- KIỂM DUYỆT -->
        <section class="card p-6 mt-6">

            <h2 class="font-bold text-lg mb-5">
                Kiểm duyệt tin đăng
            </h2>

            @if($listing->status === 'pending')

                <label for="reason"
                    class="text-sm text-slate-400">

                    Lý do từ chối

                </label>

                <textarea
                    id="reason"
                    rows="4"
                    maxlength="1000"
                    placeholder="Nhập lý do nếu từ chối tin đăng..."
                    class="w-full bg-[#101828] border
                    border-slate-600 rounded-xl p-4
                    mt-2 outline-none
                    focus:border-indigo-500"></textarea>

                <div class="flex flex-wrap gap-3 mt-5">

                    <button type="button"
                        onclick="moderate('published')"
                        class="moderation-btn bg-green-600
                        hover:bg-green-700 px-6 py-3
                        rounded-xl font-semibold">

                        ✓ Duyệt tin đăng

                    </button>

                    <button type="button"
                        onclick="moderate('rejected')"
                        class="moderation-btn bg-red-600
                        hover:bg-red-700 px-6 py-3
                        rounded-xl font-semibold">

                        ✕ Từ chối tin đăng

                    </button>

                </div>

            @elseif($listing->status === 'published')

                <button type="button"
                    onclick="moderate('hidden')"
                    class="moderation-btn bg-amber-600
                    px-6 py-3 rounded-xl">

                    Ẩn tin đăng

                </button>

            @elseif(in_array(
                $listing->status,
                ['hidden', 'rejected']
            ))

                <button type="button"
                    onclick="moderate('pending')"
                    class="moderation-btn bg-indigo-600
                    px-6 py-3 rounded-xl">

                    Chuyển về chờ duyệt

                </button>

            @else

                <p class="text-slate-400">
                    Tin đăng hiện không cần kiểm duyệt.
                </p>

            @endif

            <p id="message" class="mt-4 text-sm"></p>

        </section>

    </main>

    <!-- XEM ẢNH TOÀN MÀN HÌNH -->
    <div id="lightbox"
        role="dialog"
        aria-label="Xem ảnh sản phẩm"
        aria-modal="true"
        onclick="if(event.target === this) closeLightbox()"
        class="hidden fixed inset-0 z-50
        bg-black/95 items-center justify-center">

        <button type="button"
            onclick="closeLightbox()"
            class="absolute top-5 right-6 text-3xl">

            ✕

        </button>

        <button type="button"
            onclick="changeImage(-1)"
            class="absolute left-5 text-3xl z-10">

            ❮

        </button>

        <img id="lightboxImage"
            alt="Ảnh sản phẩm phóng lớn"
            class="max-w-[85vw] max-h-[85vh]
            object-contain">

        <button type="button"
            onclick="changeImage(1)"
            class="absolute right-5 text-3xl z-10">

            ❯

        </button>

        <span id="lightboxCounter"
            class="absolute bottom-5
            bg-slate-800 rounded-lg px-4 py-2">
        </span>

    </div>

    <script>
        const images = @json($imageUrls);

        let currentImage = 0;
        let processing = false;

        const moderateUrl = @json(
            route('admin.listings.moderate', $listing->id)
        );

        // Chọn ảnh
        function selectImage(index) {

            if (!images.length) return;

            if (index < 0 || index >= images.length) {
                return;
            }

            currentImage = index;

            const mainImage =
                document.getElementById('mainImage');

            const lightboxImage =
                document.getElementById('lightboxImage');

            if (mainImage) {
                mainImage.src = images[index];
            }

            lightboxImage.src = images[index];

            const counter =
                `${index + 1} / ${images.length}`;

            const imageCounter =
                document.getElementById('imageCounter');

            if (imageCounter) {
                imageCounter.textContent = counter;
            }

            document.getElementById(
                'lightboxCounter'
            ).textContent = counter;

            document.querySelectorAll(
                '.thumbnail'
            ).forEach((item, i) => {

                item.classList.toggle(
                    'active', i === index
                );

                item.classList.toggle(
                    'border-indigo-400', i === index
                );

                item.classList.toggle(
                    'border-slate-700', i !== index
                );
            });
        }

        // Chuyển ảnh
        function changeImage(direction) {

            if (!images.length) return;

            const next = (
                currentImage + direction + images.length
            ) % images.length;

            selectImage(next);
        }

        // Mở ảnh toàn màn hình
        function openLightbox() {

            if (!images.length) return;

            const lightbox =
                document.getElementById('lightbox');

            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');

            selectImage(currentImage);

            document.body.style.overflow = 'hidden';
        }

        // Đóng ảnh toàn màn hình
        function closeLightbox() {

            const lightbox =
                document.getElementById('lightbox');

            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');

            document.body.style.overflow = '';
        }

        // Xử lý ảnh lỗi
        function imageError(image) {

            image.onerror = null;

            const placeholder = `
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="640" height="400">
                    <rect width="100%" height="100%"
                        fill="#101828"/>
                    <text x="50%" y="50%"
                        fill="#94a3b8"
                        font-size="20"
                        text-anchor="middle">
                        Khong the tai hinh anh
                    </text>
                </svg>
            `;

            image.src =
                'data:image/svg+xml;charset=utf-8,' +
                encodeURIComponent(placeholder);
        }

        document.getElementById(
            'lightboxImage'
        ).onerror = function () {
            imageError(this);
        };

        // Điều khiển bằng bàn phím
        document.addEventListener('keydown', event => {

            const lightbox =
                document.getElementById('lightbox');

            if (lightbox.classList.contains('hidden')) {
                return;
            }

            if (event.key === 'Escape') {
                closeLightbox();
            }

            if (event.key === 'ArrowLeft') {
                changeImage(-1);
            }

            if (event.key === 'ArrowRight') {
                changeImage(1);
            }
        });

        // Kiểm duyệt tin đăng
        async function moderate(status) {

            if (processing) return;

            const reason = document
                .getElementById('reason')
                ?.value.trim() || '';

            if (status === 'rejected' && !reason) {

                alert('Vui lòng nhập lý do từ chối.');

                return;
            }

            const confirmations = {
                published: 'Xác nhận duyệt tin đăng?',
                rejected: 'Xác nhận từ chối tin đăng?',
                hidden: 'Xác nhận ẩn tin đăng?',
                pending: 'Chuyển tin về chờ duyệt?'
            };

            if (!confirm(confirmations[status])) {
                return;
            }

            processing = true;

            const message =
                document.getElementById('message');

            const buttons =
                document.querySelectorAll('.moderation-btn');

            buttons.forEach(btn => btn.disabled = true);

            message.className =
                'mt-4 text-sm text-slate-400';

            message.textContent = 'Đang xử lý...';

            try {

                const response = await fetch(moderateUrl, {

                    method: 'PATCH',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document
                            .querySelector(
                                'meta[name="csrf-token"]'
                            ).content
                    },

                    body: JSON.stringify({
                        status: status,
                        reason: reason || null
                    })
                });

                const result = await response.json();

                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Kiểm duyệt thất bại.'
                    );
                }

                alert(result.message);

                window.location.reload();

            } catch (error) {

                message.className =
                    'mt-4 text-sm text-red-400';

                message.textContent = error.message;

            } finally {

                processing = false;

                buttons.forEach(
                    btn => btn.disabled = false
                );
            }
        }
    </script>

</body>
</html>