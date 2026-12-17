<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Kiểm tra người dùng đang có phiên đăng nhập
        if ($request->user()?->isLocked()) {
            return $this->blockedResponse($request);
        }

        $response = $next($request);

        // Kiểm tra ngay sau khi đăng nhập
        if (
            $request->routeIs('login.submit')
            && $request->user()?->isLocked()
        ) {
            return $this->blockedResponse($request);
        }

        return $response;
    }

    private function blockedResponse(Request $request): Response
    {
        $user = $request->user();

        $message = 'Tài khoản của bạn đã bị khóa.';

        if ($user?->locked_until) {

            $message .= ' Thời hạn: '
                . $user->locked_until->format('d/m/Y H:i');

        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,
            ], 403);
        }

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => $message,
            ]);
    }
}