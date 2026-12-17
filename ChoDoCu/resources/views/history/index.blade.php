<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Sản phẩm đã xem - Chợ Đồ Cũ</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        .history-page {
            width: min(1000px, calc(100% - 30px));
            margin: 90px auto 40px;
        }

        .history-container {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
        }

        .history-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .history-header h2 {
            margin: 0;
            font-size: 23px;
        }

        .history-header h2 i {
            color: #16a34a;
            margin-right: 6px;
        }

        .clear-history {
            background: #fff;
            border: 1px solid #ef4444;
            color: #ef4444;
            border-radius: 8px;
            padding: 10px 15px;
            cursor: pointer;
        }

        .clear-history:hover {
            background: #fef2f2;
        }

        .history-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            color: #222;
            text-decoration: none;
        }

        .history-item:hover {
            background: #fafafa;
        }

        .history-image {
            width: 125px;
            height: 125px;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
            background: #f5f5f5;
        }

        .history-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .history-no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #aaa;
        }

        .history-info {
            flex: 1;
            min-width: 0;
        }

        .history-info h3 {
            margin: 0 0 8px;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .history-category {
            font-size: 13px;
            color: #999;
            margin-bottom: 8px;
        }

        .history-price {
            color: #e11d48;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .history-location,
        .history-time {
            font-size: 13px;
            color: #888;
            margin-top: 7px;
        }

        .history-arrow {
            color: #999;
        }

        .history-empty {
            padding: 80px 15px;
            text-align: center;
        }

        .history-empty > i {
            font-size: 65px;
            color: #16a34a;
        }

        .history-empty p {
            color: #888;
            line-height: 1.6;
        }

        .history-home-btn {
            display: inline-block;
            background: #16a34a;
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
        }

        .history-pagination {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 25px;
        }

        .history-page-btn {
            min-width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd;
            border-radius: 7px;
            color: #333;
            text-decoration: none;
        }

        .history-page-btn.active {
            background: #16a34a;
            border-color: #16a34a;
            color: #fff;
        }

        .history-success {
            margin-top: 15px;
            padding: 12px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            .history-container {
                padding: 15px;
            }

            .history-image {
                width: 90px;
                height: 100px;
            }

            .history-item {
                gap: 12px;
            }

            .history-price {
                font-size: 16px;
            }

            .history-arrow {
                display: none;
            }
        }
    </style>

</head>

<body>

    @include('main.header')

    <main class="history-page">

        <div class="history-container">

            <div class="history-header">

                <h2>
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Sản phẩm đã xem
                </h2>

                @if($histories->total() > 0)

                    <form method="POST"
                        action="{{ route('listings.history.clear') }}"
                        onsubmit="return confirm('Bạn có muốn xóa toàn bộ lịch sử xem không?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="clear-history">

                            <i class="fa-regular fa-trash-can"></i>
                            Xóa lịch sử

                        </button>

                    </form>

                @endif

            </div>

            @if(session('success'))

                <div class="history-success">
                    {{ session('success') }}
                </div>

            @endif

            @forelse($histories as $history)

                @php
                    $listing = $history->listing;
                @endphp

                @if(!$listing)
                    @continue
                @endif

                <a href="{{ route('listings.show', $listing->slug) }}"
                    class="history-item">

                    <div class="history-image">

                        @if($listing->primaryImage)

                            <img src="{{ $listing->primaryImage->image_path }}"
                                alt="{{ $listing->title }}">

                        @else

                            <div class="history-no-image">
                                <i class="fa-regular fa-image"></i>
                            </div>

                        @endif

                    </div>

                    <div class="history-info">

                        <h3>{{ $listing->title }}</h3>

                        <div class="history-category">
                            {{ $listing->category->name ?? '' }}
                        </div>

                        <div class="history-price">
                            {{ number_format($listing->price, 0, ',', '.') }} đ
                        </div>

                        <div class="history-location">

                            <i class="fa-solid fa-location-dot"></i>

                            {{ $listing->district }},
                            {{ $listing->province }}

                        </div>

                        <div class="history-time">

                            <i class="fa-regular fa-clock"></i>

                            Đã xem
                            {{ $history->last_viewed_at->diffForHumans() }}

                        </div>

                    </div>

                    <i class="fa-solid fa-chevron-right history-arrow"></i>

                </a>

            @empty

                <div class="history-empty">

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    <h3>Chưa có sản phẩm đã xem</h3>

                    <p>
                        Những sản phẩm bạn đã xem sẽ được
                        hiển thị tại đây.
                    </p>

                    <a href="{{ route('home') }}"
                        class="history-home-btn">

                        Khám phá sản phẩm

                    </a>

                </div>

            @endforelse

            @if($histories->hasPages())

                <div class="history-pagination">

                    @if(!$histories->onFirstPage())

                        <a href="{{ $histories->previousPageUrl() }}"
                            class="history-page-btn">

                            <i class="fa-solid fa-chevron-left"></i>

                        </a>

                    @endif

                    @for($page = max(1, $histories->currentPage() - 2);
                        $page <= min($histories->lastPage(), $histories->currentPage() + 2);
                        $page++)

                        <a href="{{ $histories->url($page) }}"
                            class="history-page-btn
                            {{ $histories->currentPage() == $page ? 'active' : '' }}">

                            {{ $page }}

                        </a>

                    @endfor

                    @if($histories->hasMorePages())

                        <a href="{{ $histories->nextPageUrl() }}"
                            class="history-page-btn">

                            <i class="fa-solid fa-chevron-right"></i>

                        </a>

                    @endif

                </div>

            @endif

        </div>

    </main>

</body>

</html>