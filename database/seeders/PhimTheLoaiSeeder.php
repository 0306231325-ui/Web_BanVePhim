<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhimTheLoaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('Phim_TheLoai')->insert([
            ['MaPhim' => 1, 'MaTheLoai' => 2], // Violet Evergarden - Tình cảm
            ['MaPhim' => 2, 'MaTheLoai' => 1], // Chainsaw Man - Hành động
            ['MaPhim' => 2, 'MaTheLoai' => 9], // Chainsaw Man - Kịch tính
            ['MaPhim' => 3, 'MaTheLoai' => 2], // Mắt Biếc - Tình cảm
            ['MaPhim' => 4, 'MaTheLoai' => 6], // Doremon - Hoạt hình
            ['MaPhim' => 4, 'MaTheLoai' => 7], // Doremon - Phiêu lưu
            ['MaPhim' => 5, 'MaTheLoai' => 4], // Annabelle - Kinh dị
            ['MaPhim' => 6, 'MaTheLoai' => 8], // Avengers - Siêu anh hùng
            ['MaPhim' => 6, 'MaTheLoai' => 1], // Avengers - Hành động
            ['MaPhim' => 7, 'MaTheLoai' => 1], // Venom - Hành động
            ['MaPhim' => 7, 'MaTheLoai' => 5], // Venom - Viễn tưởng
            ['MaPhim' => 8, 'MaTheLoai' => 1], // Chú Thuật Hồi Chiến - Hành động
            ['MaPhim' => 8, 'MaTheLoai' => 5], // Chú Thuật Hồi Chiến - Viễn tưởng
            ['MaPhim' => 9, 'MaTheLoai' => 7], // Đại Chiến Xứ Sở Cối Xay Gió - Phiêu lưu
            ['MaPhim' => 10, 'MaTheLoai' => 9], // Mưa Đỏ - Kịch tính
            ['MaPhim' => 11, 'MaTheLoai' => 5], // Avatar - Viễn tưởng
            ['MaPhim' => 12, 'MaTheLoai' => 6], // Shin - Hoạt hình
            ['MaPhim' => 13, 'MaTheLoai' => 3], // Spy x Family - Hài
            ['MaPhim' => 13, 'MaTheLoai' => 6], // Spy x Family - Hoạt hình
            ['MaPhim' => 14, 'MaTheLoai' => 3], // Làm Giàu Mới Ma - Hài
            ['MaPhim' => 15, 'MaTheLoai' => 2], // Mai - Tình cảm
        ]);
    }
}
