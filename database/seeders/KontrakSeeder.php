<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class KontrakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
DB::table('kontrak')->insert([
    'kontrak_no' => 'AGR00001',
    'client_name' => 'SUGUS',
    'otr' => 240000000,
]);
}

}
