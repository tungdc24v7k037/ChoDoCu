<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Đặt lại mật khẩu - Chợ Đồ Cũ</title>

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

        <h2>Đặt lại mật khẩu</h2>

        <p class="reset-description">

            Tạo mật khẩu mới để bảo vệ tài khoản của bạn.

        </p>

        @if($errors->any())

            <div class="reset-error">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        <form action="{{ route('password.update') }}"
            method="POST">

            @csrf

            <input type="hidden"
                name="token"
                value="{{ $token }}">

            <div class="reset-form-group">

                <label for="email">
                    Email
                </label>

                <input type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    readonly
                    required>

            </div>

            <div class="reset-form-group">

                <label for="password">
                    Mật khẩu mới
                </label>

                <input type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    maxlength="64"
                    required
                    autocomplete="new-password"
                    placeholder="Ít nhất 8 ký tự">

            </div>

            <div class="reset-form-group">

                <label for="password_confirmation">
                    Xác nhận mật khẩu mới
                </label>

                <input type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Nhập lại mật khẩu mới">

            </div>

            <button type="submit" class="reset-button">

                Đặt lại mật khẩu

            </button>

        </form>

        <a href="{{ route('password.request') }}"
            class="reset-back-link">

            Yêu cầu liên kết mới

        </a>

    </div>

</body>

</html>