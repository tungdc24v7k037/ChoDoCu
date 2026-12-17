<button type="button"
    class="favorite-button {{ $listing->is_favorite ? 'is-favorite' : '' }}"
    data-favorite-button
    data-saved="{{ $listing->is_favorite ? '1' : '0' }}"
    data-listing-id="{{ $listing->id }}"
    data-store-url="{{ route('favorites.store', $listing->id) }}"
    data-destroy-url="{{ route('favorites.destroy', $listing->id) }}"
    aria-pressed="{{ $listing->is_favorite ? 'true' : 'false' }}"
    aria-label="Yêu thích">

    <i class="{{ $listing->is_favorite
        ? 'fa-solid fa-heart'
        : 'fa-regular fa-heart' }}">
    </i>

</button>

@once

<style>
.favorite-button {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 5;

    width: 32px;
    height: 32px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: none;
    border-radius: 50%;
    background: rgba(0, 0, 0, .2);
    color: white;

    font-size: 17px;
    cursor: pointer;

    transition: .2s;
}

.favorite-button.is-favorite {
    background: white;
    color: #ef4444;
}

.favorite-button:hover {
    transform: scale(1.08);
}

.favorite-button:disabled {
    opacity: .6;
    cursor: wait;
}

.listing-image-wrapper {
    position: relative;
}
</style>

<script>
document.addEventListener('click', async function (event) {

    const button = event.target.closest(
        '[data-favorite-button]'
    );

    if (!button) return;

    event.preventDefault();
    event.stopPropagation();

    const isLoggedIn = @json(auth()->check());

    if (!isLoggedIn) {

        window.location.href = @json(route('login'));

        return;
    }

    if (button.disabled) return;

    button.disabled = true;

    const saved = button.dataset.saved === '1';

    const url = saved
        ? button.dataset.destroyUrl
        : button.dataset.storeUrl;

    try {

        const response = await fetch(url, {

            method: saved ? 'DELETE' : 'PUT',

            headers: {
                'X-CSRF-TOKEN': @json(csrf_token()),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.status === 401) {

            window.location.href = @json(route('login'));

            return;
        }

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || 'Lỗi lưu sản phẩm!'
            );
        }

        // Đồng bộ các nút cùng một sản phẩm
        document.querySelectorAll(
            '[data-favorite-button]'
        ).forEach(function (item) {

            if (item.dataset.listingId !==
                button.dataset.listingId) return;

            item.dataset.saved = result.saved ? '1' : '0';

            item.classList.toggle(
                'is-favorite',
                result.saved
            );

            item.setAttribute(
                'aria-pressed',
                result.saved ? 'true' : 'false'
            );

            item.querySelector('i').className = result.saved
                ? 'fa-solid fa-heart'
                : 'fa-regular fa-heart';
        });

        // Cập nhật số lượng trên Header
        document.querySelectorAll(
            '[data-favorite-count]'
        ).forEach(function (badge) {

            badge.textContent = result.count > 99
                ? '99+'
                : result.count;

            badge.hidden = result.count === 0;
        });

    } catch (error) {

        console.error(error);

        alert(
            'Không thể lưu sản phẩm. Vui lòng thử lại.'
        );

    } finally {

        button.disabled = false;
    }
});
</script>

@endonce