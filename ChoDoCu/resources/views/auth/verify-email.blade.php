<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Xác thực email - Chợ Đồ Cũ</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #dcfce7, #f5f5f5);
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .verify-card {
            width: 440px;
            max-width: 100%;
            background: white;
            padding: 32px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .06);
        }

        .logo {
            width: 160px;
            margin-bottom: 20px;
        }

        .verify-icon {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 35px;
        }

        h2 {
            margin: 0 0 15px;
            color: #222;
        }

        .description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        .email-box {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            overflow-wrap: anywhere;
        }

        .notice {
            background: #fef3c7;
            color: #92400e;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #15803d;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .verify-btn {
            display: block;
            width: 100%;
            background: #16a34a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .verify-btn:hover {
            background: #15803d;
        }

        .home-link {
            display: inline-block;
            color: #16a34a;
            text-decoration: none;
            margin-top: 20px;
        }

        .logout-btn {
            background: none;
            border: none;
            color: #777;
            margin-top: 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="verify-card">

        <a href="{{ route('home') }}">
            <img src="{{ asset('img/logo.png') }}"
                class="logo"
                alt="Chợ Đồ Cũ">
        </a>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(auth()->user()->hasVerifiedEmail())

            <div class="verify-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h2>Xác thực thành công!</h2>

            <p class="description">
                Email của bạn đã được xác thực.
                Bạn có thể sử dụng các chức năng mua bán
                trên Chợ Đồ Cũ.
            </p>

            <a href="{{ route('home') }}"
                class="verify-btn">
                Tiếp tục trải nghiệm
            </a>

        @else

            <div class="verify-icon">
                <i class="fa-regular fa-envelope"></i>
            </div>

            <h2>Xác thực địa chỉ email</h2>

            <p class="description">
                Vui lòng kiểm tra Gmail và nhấn
                vào liên kết xác thực tài khoản.
            </p>

            <div class="email-box">
                <small>Email của bạn</small>

                <p>
                    <strong>
                        {{ auth()->user()->email }}
                    </strong>
                </p>
            </div>

            <div class="notice">
                <i class="fa-solid fa-circle-info"></i>

                Không nhận được email?
                Hãy kiểm tra hộp thư rác (Spam)
                hoặc yêu cầu gửi lại.
            </div>

            <form action="{{ route('verification.send') }}"
                method="POST">

                @csrf

                <button type="submit" class="verify-btn">
                    Gửi lại email xác thực
                </button>

            </form>

            <a href="{{ route('home') }}"
                class="home-link">
                Về trang chủ
            </a>

        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="logout-btn" type="submit">
                Đăng xuất
            </button>
        </form>

    </div>

</body>

</html>