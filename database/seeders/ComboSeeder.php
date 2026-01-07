<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComboSeeder extends Seeder
{
    public function run(): void
    {
        // Vô hiệu hóa FK để truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('Combo')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Dữ liệu mẫu cho Combo
        $comboData = [
            ['TenCombo' => 'Combo Nhỏ', 'MoTa' => '1 Bắp + 1 Nước', 'GiaCombo' => 50000, 'HinhAnh' => 'combo1.jpg', 'TrangThai' => true],
            ['TenCombo' => 'Combo Vừa', 'MoTa' => '2 Bắp + 1 Soda + 1 Kẹo', 'GiaCombo' => 80000, 'HinhAnh' => 'combo2.jpg', 'TrangThai' => true],
            ['TenCombo' => 'Combo Lớn', 'MoTa' => '1 Nước + 2 Kẹo', 'GiaCombo' => 70000, 'HinhAnh' => 'combo3.jpg', 'TrangThai' => true],
            ['TenCombo' => 'Combo Gia Đình', 'MoTa' => '1 Bắp + 1 Nước + 1 Kẹo', 'GiaCombo' => 100000, 'HinhAnh' => 'combo4.jpg', 'TrangThai' => true],
        ];

        DB::table('Combo')->insert($comboData);
    }
}
