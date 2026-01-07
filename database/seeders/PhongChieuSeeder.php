<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhongChieuSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('Ghe')->delete(); // xóa ghế trước
        DB::table('SuatChieu')->delete(); // xóa luôn suất chiếu
        DB::table('PhongChieu')->delete(); // xóa phòng
        DB::statement('ALTER TABLE PhongChieu AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE Ghe AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE SuatChieu AUTO_INCREMENT = 1');

        $raps = DB::table('RapChieu')->get();
        $phongChieuData = [];

        foreach ($raps as $rap) {
            for ($i = 1; $i <= $rap->SoPhong; $i++) {
                $phongChieuData[] = [
                    'TenPhong' => 'Phòng ' . $i,
                    'MaRap' => $rap->MaRap,
                    'SoGhe' => 50,
                ];
            }
        }

        DB::table('PhongChieu')->insert($phongChieuData);
    }
}
