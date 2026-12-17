<style>
.header-favorite-link {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    color: #222;
    text-decoration: none;
    font-size: 19px;
}

.header-favorite-link:hover {
    background: #f4f4f4;
    color: #ef4444;
}

.header-favorite-badge {
    position: absolute;
    top: -2px;
    right: -2px;
    min-width: 20px;
    height: 20px;
    padding: 0 5px;
    border-radius: 20px;
    background: #ef4444;
    color: white;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

.header-favorite-badge[hidden] {
    display: none;
}
</style>

<a href="{{ auth()->check()
        ? route('favorites.index')
        : route('login') }}"
    class="header-favorite-link"
    aria-label="Sản phẩm yêu thích"
    title="Sản phẩm yêu thích">

    <i class="fa-regular fa-heart"></i>

    @auth

        @php
            $favoriteCount = auth()->user()
                ->favorites()
                ->count();
        @endphp

        <span class="header-favorite-badge"
            data-favorite-count
            @if($favoriteCount === 0) hidden @endif>

            {{ $favoriteCount > 99
                ? '99+'
                : $favoriteCount }}

        </span>

    @endauth

</a>