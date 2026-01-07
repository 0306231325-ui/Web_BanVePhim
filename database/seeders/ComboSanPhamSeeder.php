<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComboSanPhamSeeder extends Seeder
{
    public function run(): void
    {
        // Vô hiệu hóa FK để truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('Combo_SanPham')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Dữ liệu mẫu cho Combo_SanPham
        $comboSanPhamData = [
            // Combo 1 - Combo Nhỏ
            ['MaCombo' => 1, 'TenSanPham' => 'Bắp', 'SoLuong' => 1],
            ['MaCombo' => 1, 'TenSanPham' => 'Nước', 'SoLuong' => 1],

            // Combo 2 - Combo Vừa
            ['MaCombo' => 2, 'TenSanPham' => 'Bắp', 'SoLuong' => 2],
            ['MaCombo' => 2, 'TenSanPham' => 'Soda', 'SoLuong' => 1],
            ['MaCombo' => 2, 'TenSanPham' => 'Kẹo', 'SoLuong' => 1],

            // Combo 3 - Combo Lớn
            ['MaCombo' => 3, 'TenSanPham' => 'Nước', 'SoLuong' => 1],
            ['MaCombo' => 3, 'TenSanPham' => 'Kẹo', 'SoLuong' => 2],

            // Combo 4 - Combo Gia Đình
            ['MaCombo' => 4, 'TenSanPham' => 'Bắp', 'SoLuong' => 1],
            ['MaCombo' => 4, 'TenSanPham' => 'Nước', 'SoLuong' => 1],
            ['MaCombo' => 4, 'TenSanPham' => 'Kẹo', 'SoLuong' => 1],
        ];

        DB::table('Combo_SanPham')->insert($comboSanPhamData);
    }
}
