<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Users;

class LoginController extends Controller
{
    /**
     * Hiển thị trang đăng nhập
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Bạn đã đăng nhập!');
        }

        return view('admin.login');
    }

    /**
     * Xử lý đăng nhập
     */
    public function login(Request $request)
    {

        if (Auth::check()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Bạn đã đăng nhập!');
        }

        // Validate
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Tìm user theo email
        $user = Users::where('email', $request->email)->first();

        // Email không tồn tại
        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Tài khoản không tồn tại!');
        }

        // Sai mật khẩu
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput()
                ->with('error', 'Sai mật khẩu!');
        }

        // Đăng nhập
        Auth::login($user);

        // Tạo session mới chống session fixation
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Đăng nhập thành công!');
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hủy session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Đăng xuất thành công!');
    }
}