<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuatChieuSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('SuatChieu')->delete();
        DB::statement('ALTER TABLE SuatChieu AUTO_INCREMENT = 1');

        // Lấy danh sách phim đang chiếu
        $phimsDangChieu = DB::table('Phim')
            ->where('TrangThai', 'DangChieu')
            ->get();

        // Lấy danh sách rạp
        $raps = DB::table('RapChieu')->get();

        foreach ($raps as $rap) {
    $phongs = DB::table('PhongChieu')
        ->where('MaRap', $rap->MaRap)
        ->get();

    $phimsChieuRiengRap = $phimsDangChieu->shuffle()->take(5);

    // Đặt giờ bắt đầu cho toàn rạp, không reset mỗi phòng
    $suatBatDau = Carbon::createFromTime(7, 0, 0);

    foreach ($phongs as $phong) {
        foreach ($phimsChieuRiengRap as $phim) {
            if ($suatBatDau->hour >= 24) break;

            DB::table('SuatChieu')->insert([
                'MaPhim' => $phim->MaPhim,
                'MaPhong' => $phong->MaPhong,
                'NgayChieu' => Carbon::today(),
                'GioBatDau' => $suatBatDau->toTimeString(),
                'GioKetThuc' => $suatBatDau->copy()->addMinutes($phim->ThoiLuong)->toTimeString(),
            ]);

            // Cập nhật giờ bắt đầu của suất tiếp theo cho toàn rạp
            $suatBatDau->addMinutes($phim->ThoiLuong + 15);
        }

        // Sau khi chiếu hết phim ở phòng này, cho phòng kế tiếp bắt đầu trễ hơn 10 phút
        $suatBatDau->addMinutes(10);
    }
}

        }
    }

