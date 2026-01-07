<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DienVienSeeder extends Seeder
{
    public function run(): void
    {
         DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('DienVien')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::table('DienVien')->insert([
            [
                'MaDienVien' => 1,
                'TenDienVien' => 'Yui Ishikawa',
                'TieuSu' => 'Diễn viên lồng tiếng Violet Evergarden',
                'HinhAnh' => 'Yui_Ishikawa.jpg',
            ],
            [
                'MaDienVien' => 2,
                'TenDienVien' => 'Kana Hanazawa',
                'TieuSu' => 'Diễn viên lồng tiếng Chainsaw Man',
                'HinhAnh' => 'Kana_Hanazawa.jpg',
            ],
            [
                'MaDienVien' => 3,
                'TenDienVien' => 'Trúc Anh',
                'TieuSu' => 'Diễn viên chính phim Mắt Biếc',
                'HinhAnh' => 'Truc_Anh.jpg',
            ],
            [
                'MaDienVien' => 4,
                'TenDienVien' => 'Annabelle Wallis',
                'TieuSu' => 'Diễn viên chính phim Annabelle',
                'HinhAnh' => 'Annabelle_Wallis.jpg',
            ],
            [
                'MaDienVien' => 5,
                'TenDienVien' => 'Robert Downey Jr.',
                'TieuSu' => 'Diễn viên Iron Man',
                'HinhAnh' => 'Robert_Downey_Jr.jpg',
            ],
            [
                'MaDienVien' => 6,
                'TenDienVien' => 'Tom Hardy',
                'TieuSu' => 'Diễn viên chính phim Venom',
                'HinhAnh' => 'Tom_Hardy.jpg',
            ],
            [
                'MaDienVien' => 10,
                'TenDienVien' => 'Ryu Nakayama',
                'TieuSu' => null,
                'HinhAnh' => 'Ryu_Nakayama.jpg',
            ],
        ]);
    }
}
