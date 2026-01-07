<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GheSeeder extends Seeder
{
    public function run(): void
    {
        $phongs = DB::table('PhongChieu')->get();

        foreach ($phongs as $phong) {
            $hangs = ['A', 'B', 'C', 'D', 'E']; // 5 hàng
            $soGheMotHang = 10; // 10 ghế mỗi hàng

            $gheData = [];

            foreach ($hangs as $hang) {
                // Xác định loại ghế theo hàng
                $maLoaiGhe = match ($hang) {
                    'C' => 2, // VIP
                    'E' => 3, // Ghế đôi
                    default => 1, // Ghế thường
                };

                for ($soThuTu = 1; $soThuTu <= $soGheMotHang; $soThuTu++) {
                    $gheData[] = [
                        'TenGhe' => $hang . $soThuTu,
                        'HangGhe' => $hang,
                        'SoThuTu' => $soThuTu,
                        'MaPhong' => $phong->MaPhong,
                        'MaLoaiGhe' => $maLoaiGhe,
                        'TrangThai' => 'Trong',
                    ];
                }
            }

            DB::table('Ghe')->insert($gheData);
        }
    }
}
