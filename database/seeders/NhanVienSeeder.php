<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('NhanVien')->insert([
            [
                'TenDangNhap' => 'nhanvien1',
                'MatKhau' => Hash::make('123456'),
                'Email' => 'nhanvien1@movieapp.com',
                'HoTen' => 'Nguyễn Văn Nhân',
                'SoDienThoai' => '0901234567',
                'CCCD' => '012345678901',
                'NgaySinh' => '1998-05-20',
                'GioiTinh' => 'Nam',
                'DiaChi' => '123 Lê Lợi, TP. Hồ Chí Minh',
                'NgayVaoLam' => '2022-06-01',
                'MaAdminQuanLy' => 1,
                'TrangThai' => true,
            ],
            [
                'TenDangNhap' => 'nhanvien2',
                'MatKhau' => Hash::make('123456'),
                'Email' => 'nhanvien2@movieapp.com',
                'HoTen' => 'Trần Thị Hạnh',
                'SoDienThoai' => '0907654321',
                'CCCD' => '098765432109',
                'NgaySinh' => '1995-09-12',
                'GioiTinh' => 'Nu',
                'DiaChi' => '456 Nguyễn Huệ, Hà Nội',
                'NgayVaoLam' => '2023-01-10',
                'MaAdminQuanLy' => 1,
                'TrangThai' => true,
            ],
            [
                'TenDangNhap' => 'nhanvien3',
                'MatKhau' => Hash::make('123456'),
                'Email' => 'nhanvien3@movieapp.com',
                'HoTen' => 'Phạm Minh Khang',
                'SoDienThoai' => '0912345678',
                'CCCD' => '032165498765',
                'NgaySinh' => '2000-03-14',
                'GioiTinh' => 'Nam',
                'DiaChi' => '789 Phan Chu Trinh, Đà Nẵng',
                'NgayVaoLam' => '2024-03-01',
                'MaAdminQuanLy' => 1,
                'TrangThai' => true,
            ],
        ]);
    }
}
