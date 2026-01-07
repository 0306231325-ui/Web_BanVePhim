<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoaiGheSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('LoaiGhe')->insert([
            [
                'TenLoaiGhe' => 'Ghế Thường',
                'GiaVe' => 70000
            ],
            [
                'TenLoaiGhe' => 'Ghế VIP',
                'GiaVe' => 100000
            ],
            [
                'TenLoaiGhe' => 'Ghế Đôi',
                'GiaVe' => 150000
            ],
        ]);
    }
}
