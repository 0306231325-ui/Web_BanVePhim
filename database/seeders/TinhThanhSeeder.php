<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinhThanhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('TinhThanh')->insert([
    ['MaTinhThanh' => 1, 'TenTinhThanh' => 'Hà Nội'],
    ['MaTinhThanh' => 2, 'TenTinhThanh' => 'TP. Hồ Chí Minh'],
    ['MaTinhThanh' => 3, 'TenTinhThanh' => 'Đà Nẵng'],
    ['MaTinhThanh' => 4, 'TenTinhThanh' => 'Cần Thơ'],
    ['MaTinhThanh' => 5, 'TenTinhThanh' => 'Hải Phòng'],
    ['MaTinhThanh' => 6, 'TenTinhThanh' => 'Nha Trang'],
    ['MaTinhThanh' => 7, 'TenTinhThanh' => 'Vũng Tàu'],
    ['MaTinhThanh' => 8, 'TenTinhThanh' => 'Huế'],
    ['MaTinhThanh' => 9, 'TenTinhThanh' => 'Biên Hòa'],
    ['MaTinhThanh' => 10, 'TenTinhThanh' => 'Bắc Ninh'],
]);

    }
}
