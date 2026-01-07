<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
DB::table('KhachHang')->truncate(); // Xóa + reset AUTO_INCREMENT
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('KhachHang')->insert([
            [
                'TenDangNhap' => 'user1',
                'MatKhau' => '123456',  // không mã hóa
                'Email' => 'user1@gmail.com',
                'HoTen' => 'Nguyễn Văn A',
                'SoDienThoai' => '0909000001',
                'TrangThai' => true,
            ],
            [
                'TenDangNhap' => 'user2',
                'MatKhau' => '123456', 
                'Email' => 'user2@gmail.com',
                'HoTen' => 'Trần Thị B',
                'SoDienThoai' => '0909000002',
                'TrangThai' => true,
            ],
            [
                'TenDangNhap' => 'user3',
                'MatKhau' => '123456', 
                'Email' => 'user3@gmail.com',
                'HoTen' => 'Lê Văn C',
                'SoDienThoai' => '0909000003',
                'TrangThai' => true,
            ],
        ]);
    }
}
