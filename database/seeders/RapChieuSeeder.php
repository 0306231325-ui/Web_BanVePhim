<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RapChieuSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('RapChieu')->delete();
        DB::statement('ALTER TABLE RapChieu AUTO_INCREMENT = 1');

        DB::table('RapChieu')->insert([
            [
                'TenRap' => 'CGV Aeon Tân Phú',
                'DiaChi' => '30 Bờ Bao Tân Thắng, Q. Tân Phú, TP. HCM',
                'MaTinhThanh' => 1,
                'SoPhong' => 3,
            ],
            [
                'TenRap' => 'Lotte Cinema Cần Thơ',
                'DiaChi' => 'TTTM Sense City, Q. Ninh Kiều, Cần Thơ',
                'MaTinhThanh' => 2,
                'SoPhong' => 3,
            ],
            [
                'TenRap' => 'Galaxy Nguyễn Du',
                'DiaChi' => '116 Nguyễn Du, Quận 1, TP. HCM',
                'MaTinhThanh' => 1,
                'SoPhong' => 3,
            ],
            [
                'TenRap' => 'Beta Biên Hòa',
                'DiaChi' => 'Tầng 3 Vincom Biên Hòa, Đồng Nai',
                'MaTinhThanh' => 3,
                'SoPhong' => 3,
            ],
            [
                'TenRap' => 'CGV Đà Nẵng',
                'DiaChi' => 'Tầng 4 Vincom Ngô Quyền, Đà Nẵng',
                'MaTinhThanh' => 4,
                'SoPhong' => 3,
            ],
        ]);
    }
}
