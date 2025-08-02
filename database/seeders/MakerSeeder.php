<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MakerSeeder extends Seeder
{
    public function run()
    {
        DB::table('makers')->insert([
            ['name' => 'コカ・コーラ'],
            ['name' => 'サントリー'],
            ['name' => 'キリン'],
        ]);
    }
}
