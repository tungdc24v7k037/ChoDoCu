<style>
.listing-report-trigger {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 15px;
    padding: 10px;
    border: none;
    background: transparent;
    color: #dc2626;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
}

.listing-report-dialog {
    width: min(460px, calc(100% - 32px));
    max-height: 90vh;
    border: none;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    font-family: Inter, Arial, sans-serif;
    color: #222;
}

.listing-report-dialog::backdrop {
    background: rgba(0,0,0,.55);
}

.listing-report-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.listing-report-heading h2 {
    margin: 0;
    font-size: 20px;
}

.listing-report-close {
    border: none;
    background: #f3f4f6;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
}

.listing-report-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #f1f1f1;
    font-size: 14px;
    cursor: pointer;
}

.listing-report-option input {
    accent-color: #16a34a;
}

.listing-report-description {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 12px;
    margin-top: 15px;
    resize: vertical;
    font-family: inherit;
}

.listing-report-submit {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: #dc2626;
    color: white;
    font-weight: 600;
    margin-top: 15px;
    cursor: pointer;
}

.listing-report-submit:disabled {
    opacity: .6;
}

.listing-report-success {
    padding: 14px;
    background: #dcfce7;
    color: #15803d;
    border-radius: 10px;
    margin-top: 15px;
    font-size: 14px;
}
</style>

@if(session('report_success'))

    <div class="listing-report-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('report_success') }}
    </div>

@endif

@auth

    @if(auth()->id() != $listing->user_id)

        <button type="button"
            class="listing-report-trigger"
            id="openReportDialog">

            <i class="fa-regular fa-flag"></i>

            Báo cáo tin đăng

        </button>

        <dialog id="listingReportDialog"
            class="listing-report-dialog">

            <div class="listing-report-heading">

                <h2>Báo cáo tin đăng</h2>

                <button type="button"
                    class="listing-report-close"
                    id="closeReportDialog">
                    ×
                </button>

            </div>

            <p style="font-size:14px;color:#777;">
                Vui lòng chọn lý do báo cáo sản phẩm.
            </p>

            <form method="POST"
                id="listingReportForm"
                action="{{ route('reports.store', $listing->id) }}">

                @csrf

                @foreach(\App\Models\Report::REASONS as $value => $label)

                    <label class="listing-report-option">

                        <input type="radio"
                            name="reason"
                            value="{{ $value }}"
                            required
                            @checked(old('reason') === $value)>

                        {{ $label }}

                    </label>

                @endforeach

                <textarea
                    name="description"
                    maxlength="1000"
                    rows="3"
                    class="listing-report-description"
                    placeholder="Mô tả bổ sung...">{{ old('description') }}</textarea>

                @if($errors->getBag('report')->any())

                    <ul style="color:#dc2626;font-size:13px;">

                        @foreach($errors->getBag('report')->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                @endif

                <button type="submit"
                    class="listing-report-submit">

                    Gửi báo cáo

                </button>

            </form>

        </dialog>

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const dialog = document.getElementById('listingReportDialog');
            const open = document.getElementById('openReportDialog');
            const close = document.getElementById('closeReportDialog');
            const form = document.getElementById('listingReportForm');

            open.addEventListener('click', function () {
                dialog.showModal();
            });

            close.addEventListener('click', function () {
                dialog.close();
            });

            form.addEventListener('submit', function () {

                const button = form.querySelector(
                    'button[type="submit"]'
                );

                button.disabled = true;
                button.textContent = 'Đang gửi báo cáo...';
            });

            @if($errors->getBag('report')->any())
                dialog.showModal();
            @endif
        });
        </script>

    @endif

@else

    <a href="{{ route('login') }}"
        class="listing-report-trigger">

        <i class="fa-regular fa-flag"></i>

        Báo cáo tin đăng

    </a>

@endauth