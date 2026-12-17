<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('listing_created'))

<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: 'success',
        title: 'Đăng tin thành công!',
        html: `
            <div style="line-height: 1.7; color: #555;">

                Tin đăng của bạn đã được gửi thành công.

                <div style="
                    margin: 18px auto;
                    padding: 10px 20px;
                    background: #fff7e6;
                    color: #d97706;
                    border-radius: 20px;
                    width: fit-content;
                    font-weight: 600;
                ">
                    ⏳ Đang chờ kiểm duyệt
                </div>

                Tin đăng sẽ xuất hiện trên website
                sau khi được quản trị viên phê duyệt.

            </div>
        `,
        confirmButtonText: 'Quản lý tin đăng',
        confirmButtonColor: '#16a34a',
        showCancelButton: true,
        cancelButtonText: 'Về trang chủ',
        cancelButtonColor: '#64748b',
        allowOutsideClick: false,
        width: 480

    }).then(function(result) {

        if (result.dismiss === Swal.DismissReason.cancel) {
            window.location.href = @json(route('home'));
        }

    });

});
</script>

@elseif(session('success'))

<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: 'success',
        title: 'Thành công!',
        text: @json(session('success')),
        confirmButtonColor: '#16a34a',
        confirmButtonText: 'Đồng ý'
    });

});
</script>

@elseif($errors->any())

<script>
document.addEventListener('DOMContentLoaded', function () {

    const errors = @json($errors->all());

    Swal.fire({
        icon: 'error',
        title: 'Không thể thực hiện!',
        text: errors.join('\n'),
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Kiểm tra lại'
    });

});
</script>

@endif