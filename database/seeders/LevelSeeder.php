<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Level::create(['level' => 'Caberawit']);
        Level::create(['level' => 'Pra Remaja']);
        Level::create(['level' => 'Remaja']);
        Level::create(['level' => 'Usman']);
        Level::create(['level' => 'MT']);
    }
}
