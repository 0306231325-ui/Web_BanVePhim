<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DonDatVeSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('DonDatVe')->delete();
        DB::statement('ALTER TABLE DonDatVe AUTO_INCREMENT = 1');

        // Lấy khách hàng, suất chiếu và nhân viên
        $khachHangs = DB::table('KhachHang')->get();
        $suatChieus = DB::table('SuatChieu')->get();
        $nhanViens = DB::table('NhanVien')->get();

        foreach ($khachHangs as $kh) {
            // Chọn ngẫu nhiên 1 suất chiếu
            $suat = $suatChieus->random();
            $nv = $nhanViens->random();

            DB::table('DonDatVe')->insert([
                'MaKhachHang' => $kh->MaKhachHang,
                'MaSuatChieu' => $suat->MaSuatChieu,
                'MaNhanVienBan' => $nv->MaNhanVien,
                'TongTien' => rand(100000, 500000),
                'SoLuongVe' => rand(1, 5),
                'TrangThai' => 'DaThanhToan',
                'NgayDat' => Carbon::now(),
            ]);
        }
    }
}
