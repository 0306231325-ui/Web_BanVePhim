<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KhuyenMaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('KhuyenMai')->insert([
            [
                'TenKhuyenMai' => 'Giảm 10% vé hôm nay',
                'MoTa' => 'Áp dụng cho tất cả các suất chiếu trong ngày',
                'MaGiam' => 'Giam10',
                'PhanTramGiam' => 10,
                'SoTienGiamToiDa' => 0,
                'NgayBatDau' => Carbon::today(),
                'NgayKetThuc' => Carbon::today()->addDays(1),
                'TrangThai' => true,
            ],
            [
                'TenKhuyenMai' => 'Combo Popcorn giảm 20%',
                'MoTa' => 'Áp dụng cho combo bắp nước',
                'MaGiam' => 'COMBO20',
                'PhanTramGiam' => 20,
                'SoTienGiamToiDa' => 50000,
                'NgayBatDau' => Carbon::today(),
                'NgayKetThuc' => Carbon::today()->addDays(7),
                'TrangThai' => true,
            ],
        ]);
    }
}
