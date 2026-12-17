<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Tin đăng yêu thích - ChoDoCu</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        body {
            margin: 0;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .favorites-container {
            max-width: 1200px;
            margin: 90px auto 40px;
            padding: 0 20px;
        }

        .favorites-heading {
            margin-bottom: 25px;
        }

        .favorites-heading h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .favorites-heading p {
            color: #777;
        }

        .favorites-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }

        .favorite-card {
            position: relative;
            background: white;
            border: 1px solid #eee;
            border-radius: 14px;
            overflow: hidden;
            transition: .2s;
        }

        .favorite-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .favorite-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            background: #eee;
        }

        .favorite-no-image {
            height: 200px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
        }

        .favorite-content {
            padding: 16px;
        }

        .favorite-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .favorite-title a {
            color: #222;
            text-decoration: none;
        }

        .favorite-price {
            font-size: 18px;
            font-weight: 700;
            color: #ef4444;
            margin-bottom: 10px;
        }

        .favorite-location {
            font-size: 13px;
            color: #777;
        }

        .favorite-remove {
            position: absolute;
            right: 12px;
            top: 12px;
        }

        .favorite-remove button {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: white;
            color: #ef4444;
            font-size: 18px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
            cursor: pointer;
        }

        .favorite-status {
            display: inline-block;
            padding: 5px 9px;
            font-size: 12px;
            border-radius: 5px;
            background: #f3f4f6;
            color: #777;
            margin-top: 10px;
        }

        .favorite-status.published {
            background: #dcfce7;
            color: #15803d;
        }

        .favorites-empty {
            padding: 70px 25px;
            background: white;
            border-radius: 16px;
            text-align: center;
        }

        .favorites-empty i {
            font-size: 70px;
            color: #ef4444;
        }

        .favorites-home {
            display: inline-block;
            margin-top: 15px;
            padding: 13px 24px;
            background: #16a34a;
            color: white;
            border-radius: 10px;
            text-decoration: none;
        }

        .favorites-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 25px;
        }

        .favorites-pagination a {
            padding: 10px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            color: #222;
            background: white;
        }
    </style>
</head>

<body>

    @include('main.header')

    <main class="favorites-container">

        <div class="favorites-heading">

            <h1>
                <i class="fa-solid fa-heart"
                    style="color:#ef4444"></i>

                Tin đăng yêu thích
            </h1>

            <p>
                Bạn đã lưu {{ $favorites->total() }} sản phẩm.
            </p>

        </div>

        @if($favorites->count())

            <div class="favorites-grid">

                @foreach($favorites as $favorite)

                    @php
                        $listing = $favorite->listing;

                        $published = $listing
                            && !$listing->trashed()
                            && $listing->status === 'published';

                        $sold = $listing
                            && !$listing->trashed()
                            && $listing->status === 'sold';

                        $available = $published || $sold;
                    @endphp

                    <article class="favorite-card">

                        @if($available && $listing->primaryImage)

                            @if($published)
                                <a href="{{ route(
                                    'listings.show',
                                    $listing->slug
                                ) }}">
                            @endif

                            <img
                                src="{{ $listing->primaryImage->image_path }}"
                                alt="{{ $listing->title }}"
                                class="favorite-image"
                                loading="lazy">

                            @if($published)
                                </a>
                            @endif

                        @else

                            <div class="favorite-no-image">
                                <i class="fa-regular fa-image"></i>
                                &nbsp; Không có hình ảnh
                            </div>

                        @endif

                        <!-- BỎ YÊU THÍCH -->
                        <form method="POST"
                            class="favorite-remove"
                            action="{{ route(
                                'favorites.destroy',
                                $favorite->listing_id
                            ) }}">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                aria-label="Bỏ lưu sản phẩm"
                                title="Bỏ lưu sản phẩm">

                                <i class="fa-solid fa-heart"></i>

                            </button>

                        </form>

                        <div class="favorite-content">

                            <div class="favorite-title">

                                @if($published)

                                    <a href="{{ route(
                                        'listings.show',
                                        $listing->slug
                                    ) }}">

                                        {{ $listing->title }}

                                    </a>

                                @elseif($sold)

                                    {{ $listing->title }}

                                @else

                                    Sản phẩm không còn khả dụng

                                @endif

                            </div>

                            @if($available)

                                <div class="favorite-price">

                                    {{ $listing->price !== null
                                        ? number_format(
                                            $listing->price,
                                            0, ',', '.'
                                        ) . ' đ'
                                        : 'Thỏa thuận' }}

                                </div>

                                <div class="favorite-location">

                                    <i class="fa-solid fa-location-dot"></i>

                                    {{ $listing->district }},
                                    {{ $listing->province }}

                                </div>

                            @endif

                            <span class="favorite-status
                                {{ $published ? 'published' : '' }}">

                                {{ $published
                                    ? 'Đang bán'
                                    : ($sold
                                        ? 'Đã bán'
                                        : 'Ngừng hiển thị') }}

                            </span>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="favorites-empty">

                <i class="fa-regular fa-heart"></i>

                <h2>Chưa có sản phẩm yêu thích</h2>

                <p style="color:#777;">

                    Hãy lưu những sản phẩm bạn quan tâm
                    để xem lại sau.

                </p>

                <a href="{{ route('home') }}"
                    class="favorites-home">

                    Khám phá sản phẩm

                </a>

            </div>

        @endif

        @if($favorites->hasPages())

            <div class="favorites-pagination">

                @if($favorites->previousPageUrl())

                    <a href="{{ $favorites->previousPageUrl() }}">
                        ← Trang trước
                    </a>

                @endif

                <span>

                    {{ $favorites->currentPage() }}
                    /
                    {{ $favorites->lastPage() }}

                </span>

                @if($favorites->nextPageUrl())

                    <a href="{{ $favorites->nextPageUrl() }}">
                        Trang sau →
                    </a>

                @endif

            </div>

        @endif

    </main>

    @include('main.footer')

</body>
</html>