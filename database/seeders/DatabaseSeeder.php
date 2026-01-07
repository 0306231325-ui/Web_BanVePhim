<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $this->call([
        AdminSeeder::class,
        TheLoaiSeeder::class,
        DaoDienSeeder::class,
        DienVienSeeder::class,
        TinhThanhSeeder::class,
        LoaiGheSeeder::class,
        ComboSeeder::class,
        ComboSanPhamSeeder::class,
        NhanVienSeeder::class,
        LuongNhanVienSeeder::class,
        KhachHangSeeder::class,
        PhimSeeder::class, 
        PhimTheLoaiSeeder::class,
        PhimDaoDienSeeder::class,
        PhimDienVienSeeder::class,
        RapChieuSeeder::class,
        PhongChieuSeeder::class,
        GheSeeder::class,
        SuatChieuSeeder::class,
        
        DonDatVeSeeder::class,
        ChiTietDonDatVeSeeder::class,
        ChiTietComboSeeder::class,
        KhuyenMaiSeeder::class,

        TinTucSeeder::class,

    ]);
}

}
