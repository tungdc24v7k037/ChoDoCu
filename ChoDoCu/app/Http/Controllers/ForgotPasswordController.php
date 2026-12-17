<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class ForgotPasswordController extends Controller
{
    // Giao diện nhập email
    public function index()
    {
        return view('auth.forgot-password');
    }

    // Gửi liên kết đặt lại mật khẩu
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
        ]);

        try {

            Password::sendResetLink([
                'email' => $validated['email'],
            ]);

        } catch (\Throwable $e) {

            report($e);
        }

        // Không tiết lộ email có tồn tại trong hệ thống hay không
        return back()->with(
            'success',
            'Nếu email đã được đăng ký, bạn sẽ nhận được liên kết đặt lại mật khẩu. Vui lòng kiểm tra Gmail.'
        );
    }

    // Hiển thị form đặt lại mật khẩu
    public function resetForm(
        Request $request,
        string $token
    ) {

        $email = $request->query('email');

        return view('auth.reset-password', [
            'token' => $token,
            'email' => is_string($email) ? $email : '',
        ]);
    }

    // Xử lý mật khẩu mới
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|max:64|confirmed',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $status = Password::reset(
            $validated,
            function (User $user, string $password) {

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Đặt lại mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.'
                );
        }

        return back()
            ->withErrors([
                'email' => 'Liên kết không hợp lệ hoặc đã hết hạn. Vui lòng yêu cầu liên kết mới.',
            ])
            ->withInput(
                $request->only('email')
            );
    }
}