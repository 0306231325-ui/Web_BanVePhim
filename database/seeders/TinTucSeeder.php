<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TinTucSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('TinTuc')->delete();
        DB::statement('ALTER TABLE TinTuc AUTO_INCREMENT = 1');

        $tinTucData = [
            [
                'TieuDe' => 'Violet Evergarden – Bộ phim cảm động',
                'NoiDung' => 'Câu chuyện cảm động về cô gái máy tìm hiểu cảm xúc con người',
                'HinhAnh' => 'tintuc2.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Chainsaw Man – Chàng trai chiến đấu với quỷ',
                'NoiDung' => 'Chàng trai có thể biến thành cưa máy chiến đấu với quỷ',
                'HinhAnh' => 'tintuc1.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            
            [
                'TieuDe' => 'Chú Thuật Hồi Chiến – Phim hành động phép thuật',
                'NoiDung' => 'Phim hành động – phép thuật cực kỳ hấp dẫn.',
                'HinhAnh' => 'chuthuat.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Đại Chiến Xứ Sở Cối Xay Gió – Phiêu lưu sử thi',
                'NoiDung' => 'Cuộc phiêu lưu sử thi trong thế giới giả tưởng.',
                'HinhAnh' => 'coixaygio.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Mưa Đỏ – Phim tâm lý hình sự',
                'NoiDung' => 'Phim tâm lý – hình sự đầy kịch tính.',
                'HinhAnh' => 'muado.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Avatar – Khoa học viễn tưởng kinh điển',
                'NoiDung' => 'Tác phẩm khoa học viễn tưởng kinh điển.',
                'HinhAnh' => 'avatar.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Shin – Cậu Bé Bút Chì – Hoạt hình vui nhộn',
                'NoiDung' => 'Phim hoạt hình vui nhộn cho mọi lứa tuổi.',
                'HinhAnh' => 'shin.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Spy x Family – Gia đình điệp viên',
                'NoiDung' => 'Gia đình điệp viên với những bí mật thú vị.',
                'HinhAnh' => 'spyxfamily.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Làm Giàu Mới Ma – Hài hước xã hội hiện đại',
                'NoiDung' => 'Hài hước và châm biếm xã hội hiện đại.',
                'HinhAnh' => 'lamgiauvoima.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
            [
                'TieuDe' => 'Mai – Phim tình cảm Việt Nam',
                'NoiDung' => 'Phim tình cảm Việt Nam đầy cảm xúc.',
                'HinhAnh' => 'mai.jpg',
                'NgayDang' => Carbon::now(),
                'LuotXem' => rand(0, 500),
                'TrangThai' => true
            ],
        ];

        DB::table('TinTuc')->insert($tinTucData);
    }
}
