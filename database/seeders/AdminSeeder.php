<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // vô hiệu hóa FK tạm thời
DB::table('Admin')->truncate(); // xóa sạch + reset AUTO_INCREMENT
DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // bật lại FK

        DB::table('Admin')->insert([
            [
                'TenDangNhap' => 'admin',
                'MatKhau' => '123456', 
                'Email' => 'admin@movieapp.com',
                'HoTen' => 'Quản trị viên chính',
                'SoDienThoai' => '0909123456',
                'TrangThai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'TenDangNhap' => 'support',
                'MatKhau' => '123456', 
                'Email' => 'support@movieapp.com',
                'HoTen' => 'Hỗ trợ viên hệ thống',
                'SoDienThoai' => '0909345678',
                'TrangThai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
