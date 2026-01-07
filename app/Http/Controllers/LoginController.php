<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Models\NhanVien;
use App\Models\Admin;

class LoginController extends Controller
{
    // Hiển thị giao diện login/register
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Đăng nhập cho Admin / Nhân viên / Khách hàng
     */
    public function loginUser(Request $request)
    {
        $request->validate([
            'tenDangNhap' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->tenDangNhap;
        $password = $request->password;

        // --- 1️⃣ Admin
        $admin = Admin::where('TenDangNhap', $username)->first();
        if ($admin && $admin->MatKhau === $password) {
            $request->session()->put('admin', $admin);
            return redirect('/admin/dashboard')->with('success', 'Đăng nhập quản trị thành công!');
        }

        // --- 2️⃣ Nhân viên
        $nv = NhanVien::where('TenDangNhap', $username)->first();
        if ($nv && $nv->MatKhau === $password) {
            $request->session()->put('nhanvien', $nv);
            return redirect('/nhanvien/dashboard')->with('success', 'Đăng nhập nhân viên thành công!');
        }

        // --- 3️⃣ Khách hàng
        $kh = KhachHang::where('TenDangNhap', $username)->first();
        if ($kh && $kh->MatKhau === $password) {
            $request->session()->put('khachhang', $kh);
            return redirect('/')->with('success', 'Đăng nhập khách hàng thành công!');
        }

        return back()->withErrors([
            'tenDangNhap' => 'Tên đăng nhập hoặc mật khẩu không chính xác.',
        ])->onlyInput('tenDangNhap');
    }

    /**
     * Đăng ký khách hàng
     */
   public function registerUser(Request $request)
{
    // Giữ validate để hiện lỗi trong form (thiếu, định dạng sai, ...)
    $request->validate([
        'tenDangNhap' => 'required|string',
        'email' => 'required|email',
        'password' => 'required|string|min:4',
        'hoTen' => 'required|string|max:100',
        'soDienThoai' => 'nullable|string|max:15',
    ]);

    // 🔍 Kiểm tra trùng tên đăng nhập
    if (KhachHang::where('TenDangNhap', $request->tenDangNhap)->exists()) {
        return back()->with('error', 'Tên đăng nhập đã tồn tại! Vui lòng chọn tên khác.');
    }

    // 🔍 Kiểm tra trùng email
    if (KhachHang::where('Email', $request->email)->exists()) {
        return back()->with('error', 'Email đã được sử dụng! Vui lòng nhập email khác.');
    }

    try {
        $kh = new KhachHang();
        $kh->TenDangNhap = $request->tenDangNhap;
        $kh->Email = $request->email;
        $kh->MatKhau = $request->password; // chưa mã hóa
        $kh->HoTen = $request->hoTen;
        $kh->SoDienThoai = $request->soDienThoai;
        $kh->save();

        // ✅ Đăng ký thành công → hiển thị thông báo thành công
        return redirect()->route('login')->with('success', 'Đăng ký thành công! Bạn có thể đăng nhập ngay.');
    } catch (\Exception $e) {
        // Lỗi hệ thống (DB, ...), hiển thị alert ngoài
        return back()->with('error', 'Đăng ký thất bại! Vui lòng thử lại sau.');
    }
}



    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/')->with('success', 'Đăng xuất thành công!');
    }
}
