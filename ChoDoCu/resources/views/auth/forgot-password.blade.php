<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Quên mật khẩu - Chợ Đồ Cũ</title>

    <link rel="stylesheet"
        href="{{ asset('css/password-reset.css') }}">

</head>

<body>

    <div class="reset-card">

        <a href="{{ route('home') }}">

            <img src="{{ asset('img/logo.png') }}"
                class="reset-logo"
                alt="Chợ Đồ Cũ">

        </a>

        <h2>Quên mật khẩu?</h2>

        <p class="reset-description">

            Nhập email đã đăng ký để nhận liên kết
            đặt lại mật khẩu.

        </p>

        @if(session('success'))

            <div class="reset-success">
                {{ session('success') }}
            </div>

        @endif

        @if($errors->any())

            <div class="reset-error">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        <form action="{{ route('password.email') }}"
            method="POST">

            @csrf

            <div class="reset-form-group">

                <label for="email">
                    Địa chỉ email
                </label>

                <input type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                    value="{{ old('email') }}"
                    placeholder="example@gmail.com">

            </div>

            <button type="submit" class="reset-button">

                Gửi liên kết đặt lại mật khẩu

            </button>

        </form>

        <a href="{{ route('login') }}"
            class="reset-back-link">

            ← Quay lại đăng nhập

        </a>

    </div>

</body>

</html>