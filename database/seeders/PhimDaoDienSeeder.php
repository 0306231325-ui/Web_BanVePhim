<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhimDaoDienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('Phim_DaoDien')->insert([
            ['MaPhim' => 1, 'MaDaoDien' => 1],
            ['MaPhim' => 2, 'MaDaoDien' => 2],
            ['MaPhim' => 3, 'MaDaoDien' => 3],
            ['MaPhim' => 5, 'MaDaoDien' => 4],
            ['MaPhim' => 6, 'MaDaoDien' => 5],
            ['MaPhim' => 7, 'MaDaoDien' => 6],
        ]);
    }
}
