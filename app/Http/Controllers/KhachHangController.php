<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;

class KhachHangController extends Controller
{
    /**
     * Hiển thị trang thông tin cá nhân
     */
    public function showProfile()
    {
        $kh = session('khachhang');

        if (!$kh) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để xem thông tin cá nhân.');
        }

        return view('khachhang.profile', compact('kh'));
    }

    /**
     * Hiển thị form chỉnh sửa thông tin cá nhân
     */
    public function edit()
    {
        $kh = session('khachhang');

        if (!$kh) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để chỉnh sửa thông tin.');
        }

        return view('khachhang.profile_edit', compact('kh'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function update(Request $request)
    {
        $kh = session('khachhang');

        if (!$kh) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập trước khi cập nhật.');
        }

        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email',
            'SoDienThoai' => 'nullable|string|max:15',
        ]);

        $khachHang = KhachHang::find($kh->MaKhachHang);

        if ($khachHang) {
            $khachHang->update($validated);
            session(['khachhang' => $khachHang]); // cập nhật lại session
            return back()->with('success', 'Cập nhật thông tin thành công!');
        }

        return back()->with('error', 'Không tìm thấy thông tin khách hàng.');
    }
}
