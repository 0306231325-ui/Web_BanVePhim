<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DaoDienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DaoDien')->insert([
            [
                'MaDaoDien' => 1,
                'TenDaoDien' => 'Ishtar',
                'TieuSu' => 'Đạo diễn anime nổi tiếng Nhật Bản',
                'HinhAnh' => 'images/DaoDien/Ishtar.jpg',
            ],
            [
                'MaDaoDien' => 2,
                'TenDaoDien' => 'Ryu Nakayama',
                'TieuSu' => 'Đạo diễn Chainsaw Man',
                'HinhAnh' => 'images/DaoDien/Ryu_Nakayama.jpg',
            ],
            [
                'MaDaoDien' => 3,
                'TenDaoDien' => 'Victor Vũ',
                'TieuSu' => 'Đạo diễn phim Việt Nam tài năng',
                'HinhAnh' => 'images/DaoDien/Victor_Vu.jpg',
            ],
            [
                'MaDaoDien' => 4,
                'TenDaoDien' => 'John R. Leonetti',
                'TieuSu' => 'Đạo diễn phim kinh dị nổi tiếng',
                'HinhAnh' => 'images/DaoDien/John_R_Leonetti.jpg',
            ],
            [
                'MaDaoDien' => 5,
                'TenDaoDien' => 'Anthony Russo',
                'TieuSu' => 'Đạo diễn Marvel Cinematic Universe',
                'HinhAnh' => 'images/DaoDien/Anthony_Russo.jpg',
            ],
            [
                'MaDaoDien' => 6,
                'TenDaoDien' => 'Ruben Fleischer',
                'TieuSu' => 'Đạo diễn phim Venom',
                'HinhAnh' => 'images/DaoDien/Ruben_Fleischer.jpg',
            ],
        ]);
    }
}
