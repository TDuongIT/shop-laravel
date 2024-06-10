<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
    
        $request->session()->regenerate();
    
        // if ($request->user()->status !== 'active') {
        //     // Đăng xuất người dùng và chuyển hướng tới trang đăng nhập với thông báo lỗi
        //     Auth::logout();
        //     return redirect()->route('login')->withErrors(['message' => 'Tài khoản của bạn chưa được kích hoạt. Vui lòng kiểm tra email để xác thực.']);
        // }
    
        if ($request->user()->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }
    
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
