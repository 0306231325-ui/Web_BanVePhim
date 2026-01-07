<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietComboSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('ChiTietCombo')->delete();
        DB::statement('ALTER TABLE ChiTietCombo AUTO_INCREMENT = 1');

        // Lấy tất cả đơn đặt vé
        $donDatVes = DB::table('DonDatVe')->get();

        foreach ($donDatVes as $don) {
            // Lấy tất cả combo
            $combos = DB::table('Combo')->where('TrangThai', true)->get();

            // Chọn ngẫu nhiên 0-2 combo cho mỗi đơn
            $soCombo = rand(0, 2);
            if ($soCombo > 0) {
                $combosChon = $combos->shuffle()->take($soCombo);
                foreach ($combosChon as $combo) {
                    $soLuong = rand(1, 3); // số lượng combo mỗi đơn
                    $thanhTien = $soLuong * $combo->GiaCombo;

                    DB::table('ChiTietCombo')->insert([
                        'MaDon' => $don->MaDon,
                        'MaCombo' => $combo->MaCombo,
                        'SoLuong' => $soLuong,
                        'ThanhTien' => $thanhTien,
                    ]);
                }
            }
        }
    }
}
