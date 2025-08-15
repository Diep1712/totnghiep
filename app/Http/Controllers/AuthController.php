<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        // Validate dữ liệu đầu vào, bao gồm cả trường cccd mới
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|string|email|max:255|unique:users',
            'phone'    => 'required|string|max:15|unique:users',
            'cccd'     => 'nullable|string|digits:12|unique:users', // CCCD có 12 số, không bắt buộc, và phải là duy nhất
            'password' => ['required', 'confirmed', Password::min(8)], // Yêu cầu mật khẩu tối thiểu 8 ký tự và phải có xác nhận
            'role'     => 'required|in:user,admin',
        ]);
    
        // Tạo người dùng mới với đầy đủ thông tin
        User::create([
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $validated['phone'],
            'cccd'     => $validated['cccd'], // Thêm cccd vào
            'role'     => $validated['role'],
        ]);
    
        // Chuyển hướng đến trang đăng nhập với thông báo thành công
        return redirect()->route('login')->with('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.');
    }
    
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                // ✅ Redirect to the 'user.home' route as requested
                return redirect()->route('user.home');
            }
        }

        return back()->withInput()->with('login_error', 'Sai email hoặc mật khẩu.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
