<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LuongNhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('LuongNhanVien')->insert([
            [
                'MaNhanVien' => 1,
                'MaAdminTao' => 1,
                'Thang' => 10,
                'Nam' => 2025,
                'LuongCoBan' => 8000000,
                'PhuCap' => 500000,
                'Thuong' => 1000000,
                'TongLuong' => 9500000,
            ],
            [
                'MaNhanVien' => 2,
                'MaAdminTao' => 1,
                'Thang' => 10,
                'Nam' => 2025,
                'LuongCoBan' => 7500000,
                'PhuCap' => 400000,
                'Thuong' => 800000,
                'TongLuong' => 8700000,
            ],
            [
                'MaNhanVien' => 3,
                'MaAdminTao' => 1,
                'Thang' => 10,
                'Nam' => 2025,
                'LuongCoBan' => 7000000,
                'PhuCap' => 300000,
                'Thuong' => 500000,
                'TongLuong' => 7800000,
            ],
        ]);
    }
}
