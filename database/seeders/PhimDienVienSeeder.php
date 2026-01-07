<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhimDienVienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('Phim_DienVien')->insert([
            ['MaPhim' => 1, 'MaDienVien' => 1, 'VaiDien' => 'Violet Evergarden'],
            ['MaPhim' => 2, 'MaDienVien' => 2, 'VaiDien' => 'Denji'],
            ['MaPhim' => 3, 'MaDienVien' => 3, 'VaiDien' => 'Ngạn'],
            ['MaPhim' => 5, 'MaDienVien' => 4, 'VaiDien' => 'Mia Form'],
            ['MaPhim' => 6, 'MaDienVien' => 5, 'VaiDien' => 'Iron Man'],
            ['MaPhim' => 7, 'MaDienVien' => 6, 'VaiDien' => 'Venom/Eddie Brock'],
        ]);
    }
}
