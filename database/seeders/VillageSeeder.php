<?php

namespace Database\Seeders;

use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Village::create(['village' => 'Utara 1', 'village_code' => 'U1']);
        Village::create(['village' => 'Utara 2', 'village_code' => 'U2']);
        Village::create(['village' => 'Baki', 'village_code' => 'BK']);
        Village::create(['village' => 'Selatan', 'village_code' => 'SL']);
    }
}