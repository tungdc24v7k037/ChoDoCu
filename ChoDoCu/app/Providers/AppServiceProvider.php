<?php

namespace App\Providers;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Carbon::setLocale('vi');
         ResetPassword::createUrlUsing(function ($user, string $token) {

    return rtrim(config('app.url'), '/') . route(
        'password.reset',
        [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ],
        false      
    );
    VerifyEmail::toMailUsing(function ($notifiable, $url) {

    return (new MailMessage)
        ->subject('Xác thực tài khoản - Chợ Đồ Cũ')
        ->greeting('Xin chào ' . $notifiable->name . '!')
        ->line('Cảm ơn bạn đã đăng ký tài khoản tại Chợ Đồ Cũ.')
        ->line('Vui lòng xác thực địa chỉ email để sử dụng các chức năng mua bán.')
        ->action('Xác thực tài khoản', $url)
        ->line('Nếu bạn không đăng ký tài khoản này, vui lòng bỏ qua email.')
        ->salutation('Trân trọng, Chợ Đồ Cũ');

});
});
    }


}