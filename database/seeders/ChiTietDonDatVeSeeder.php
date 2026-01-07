<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietDonDatVeSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('ChiTietDonDatVe')->delete();
        DB::statement('ALTER TABLE ChiTietDonDatVe AUTO_INCREMENT = 1');

        $donDatVes = DB::table('DonDatVe')->get();

        foreach ($donDatVes as $don) {
            // Lấy danh sách ghế của phòng suất chiếu
            $suat = DB::table('SuatChieu')->where('MaSuatChieu', $don->MaSuatChieu)->first();
            $ghePhong = DB::table('Ghe')->where('MaPhong', $suat->MaPhong)->get();

            // Chọn ngẫu nhiên số lượng ghế bằng số lượng vé
            $gheChon = $ghePhong->shuffle()->take($don->SoLuongVe);

            foreach ($gheChon as $ghe) {
                DB::table('ChiTietDonDatVe')->insert([
                    'MaDon' => $don->MaDon,
                    'MaGhe' => $ghe->MaGhe,
                    'SoLuong' => 1,
                    'GiaVe' => DB::table('LoaiGhe')->where('MaLoaiGhe', $ghe->MaLoaiGhe)->first()->GiaVe,
                ]);

                // Cập nhật trạng thái ghế
                DB::table('Ghe')->where('MaGhe', $ghe->MaGhe)->update([
                    'TrangThai' => 'DaDat'
                ]);
            }
        }
    }
}
