<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class TestController extends Controller
{
    public function testConnection()
    {
        try {
            // Test kết nối database
            $admins = Admin::all();
            
            return response()->json([
                'success' => true,
                'message' => 'Kết nối database thành công!',
                'data' => $admins
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi kết nối database: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testLogin()
    {
        // Test đăng nhập
        $username = 'admin';
        $password = '123456';
        
        $admin = Admin::where('TenDangNhap', $username)
                     ->where('MatKhau', $password)
                     ->where('TrangThai', true)
                     ->first();
        
        if ($admin) {
            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập thành công!',
                'user' => [
                    'MaAdmin' => $admin->MaAdmin,
                    'HoTen' => $admin->HoTen,
                    'Email' => $admin->Email,
                    'VaiTro' => 'Admin'
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Sai tên đăng nhập hoặc mật khẩu!'
            ], 401);
        }
    }
}