<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Vui lòng nhập Tên.',
            'name.string' => 'Vui lòng nhập đúng định dạng Tên.',
            'name.max' => 'Tên không được dài quá 255 ký tự.',
            'email.required' => 'Vui lòng nhập Email.',
            'email.string' => 'Vui lòng nhập đúng định dạng email.',
            'email.email' => 'Email không hợp lệ.',
            'email.max' => 'Email không được dài quá 255 ký tự.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'inactive',
        ]);

        

        if ($user) {
            Auth::login($user);
            $user->sendEmailVerificationNotification();
            toastr('Đăng ký thành công, vui lòng kiểm tra email để xác thực tài khoản', 'success', 'success');
        } else {
            toastr('Đã xảy ra lỗi khi đăng ký', 'error', 'error');
            return back();
        }

        return redirect()->route('login');
    }

}
