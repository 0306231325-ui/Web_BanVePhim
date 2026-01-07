<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheLoaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('TheLoai')->insert([
            ['MaTheLoai' => 1, 'TenTheLoai' => 'Hành động', 'MoTa' => null],
            ['MaTheLoai' => 2, 'TenTheLoai' => 'Tình cảm', 'MoTa' => null],
            ['MaTheLoai' => 3, 'TenTheLoai' => 'Hài', 'MoTa' => null],
            ['MaTheLoai' => 4, 'TenTheLoai' => 'Kinh dị', 'MoTa' => null],
            ['MaTheLoai' => 5, 'TenTheLoai' => 'Viễn tưởng', 'MoTa' => null],
            ['MaTheLoai' => 6, 'TenTheLoai' => 'Hoạt hình', 'MoTa' => null],
            ['MaTheLoai' => 7, 'TenTheLoai' => 'Phiêu lưu', 'MoTa' => null],
            ['MaTheLoai' => 8, 'TenTheLoai' => 'Siêu anh hùng', 'MoTa' => null],
            ['MaTheLoai' => 9, 'TenTheLoai' => 'Kịch tính', 'MoTa' => null],
        ]);
    }
}
