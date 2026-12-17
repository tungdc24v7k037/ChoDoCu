@php
    $isSeller = auth()->id() == $conversation->seller_id;
    $isBuyer = auth()->id() == $conversation->buyer_id;

    $ownTrade = $trade
        && $trade->conversation_id == $conversation->id;
@endphp

@if($ownTrade && $trade->status === 'confirmed')

    <div class="trade-box trade-success">

        <strong>
            <i class="fa-solid fa-circle-check"></i>
            Giao dịch thành công
        </strong>

        <p>
            {{ $trade->confirmed_at?->format('d/m/Y H:i') }}
        </p>

        @if($trade->review)

            <div class="trade-rating-result">

                @for($i = 1; $i <= 5; $i++)

                    <i class="{{ $i <= $trade->review->rating
                        ? 'fa-solid'
                        : 'fa-regular' }} fa-star"></i>

                @endfor

            </div>

            @if($trade->review->comment)
                <p class="trade-comment">{{ $trade->review->comment }}</p>
            @endif

        @elseif($isBuyer)

            <details>

                <summary>
                    Đánh giá người bán
                </summary>

                <form method="POST"
                    action="{{ route('reviews.store', $trade->id) }}">

                    @csrf

                    <select name="rating" required
                        class="trade-input">

                        <option value="5">★★★★★ Rất hài lòng</option>
                        <option value="4">★★★★ Hài lòng</option>
                        <option value="3">★★★ Bình thường</option>
                        <option value="2">★★ Không hài lòng</option>
                        <option value="1">★ Rất không hài lòng</option>

                    </select>

                    <textarea name="comment"
                        maxlength="1000"
                        rows="2"
                        class="trade-input"
                        placeholder="Chia sẻ trải nghiệm giao dịch..."></textarea>

                    <button type="submit"
                        class="trade-btn trade-btn-green">

                        Gửi đánh giá

                    </button>

                </form>

            </details>

        @else

            <p>Đang chờ người mua đánh giá.</p>

        @endif

    </div>

@elseif($ownTrade && $trade->status === 'pending')

    <div class="trade-box trade-pending">

        <strong>
            <i class="fa-regular fa-clock"></i>
            Đang chờ xác nhận giao dịch
        </strong>

        <p>

            @if($isSeller)

                Đang chờ người mua xác nhận.

            @else

                Người bán đã gửi yêu cầu xác nhận.
                Chỉ xác nhận nếu bạn đã hoàn tất giao dịch.

            @endif

        </p>

        @if($listing->trashed() || $listing->status !== 'published')
            <p style="color:#dc2626;">
                Sản phẩm không còn khả dụng. Vui lòng hủy yêu cầu.
            </p>
        @endif

        <form method="POST"
            action="{{ route('trades.update', $trade->id) }}">

            @csrf
            @method('PATCH')

            <div class="trade-actions">

                @if($isBuyer &&
                    !$listing->trashed() &&
                    $listing->status === 'published')

                    <button type="submit"
                        name="status"
                        value="confirmed"
                        class="trade-btn trade-btn-green">

                        Xác nhận đã mua

                    </button>

                @endif

                <button type="submit"
                    name="status"
                    value="cancelled"
                    class="trade-btn trade-btn-gray">

                    Hủy yêu cầu

                </button>

            </div>

        </form>

    </div>

@elseif($isSeller &&
    !$trade &&
    !$listing->trashed() &&
    $listing->status === 'published' &&
    $listing->user_id == auth()->id())

    <div class="trade-box">

        <form method="POST"
            action="{{ route('trades.store', $conversation->id) }}">

            @csrf

            <button type="submit"
                class="trade-btn trade-btn-green">

                <i class="fa-solid fa-handshake"></i>

                Xác nhận đã bán cho người này

            </button>

        </form>

    </div>

@elseif($listing->status === 'sold')

    <div class="trade-box">

        <strong>Sản phẩm đã bán</strong>

    </div>

@elseif($trade && !$ownTrade)

    <div class="trade-box">

        Sản phẩm đang có giao dịch khác.

    </div>

@endif