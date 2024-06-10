<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status !== 'active') {
            // Đăng xuất người dùng và chuyển hướng họ tới trang thông báo
            auth()->logout();
            return redirect('/login')->withErrors(['message' => 'Tài khoản của bạn chưa được kích hoạt. Vui lòng kiểm tra email để xác thực.']);
        }

        return $next($request);
    }
}
