<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GenerationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure required related data exists
        $group = Group::firstOrCreate(['id' => 11], ['group_code' => 'BD', 'name' => 'Default Group']);
        $village = Village::firstOrCreate(['id' => 2], ['village_code' => 'U2', 'name' => 'Default Village']);
        $level = Level::firstOrCreate(['id' => 4], ['name' => 'Default Level']);
        $status = Status::firstOrCreate(['id' => 4], ['name' => 'Default Status']);
        // Membuat data yang diminta
        Generation::create([
            'name' => 'Muh Naufal Hibatulloh',
            'born_date' => Carbon::parse('2000-10-31')->format('Y-m-d'),
            'gender' => 'L',
            'whatsapp' => '62895397978257',
            'group_id' => $group->id,
            'village_id' => $village->id,
            'level_id' => $level->id,
            'status_id' => $status->id,
        ]);
        // Membuat 10 data acak tambahan
        Generation::factory(500)->create();
    }
}