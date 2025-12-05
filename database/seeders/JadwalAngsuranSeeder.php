<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalAngsuranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    for ($i = 1; $i <= 12; $i++) {
        DB::table('jadwal_angsurans')->insert([
            'kontrak_no' => 'AGR00001',
            'angsuran_ke' => $i,
            'angsuran_per_bulan' => 12907000,
            'tanggal_jatuh_tempo' => date('Y-m-d', strtotime("2024-01-25 +".($i-1)." month")),
        ]);
    }
}

}
