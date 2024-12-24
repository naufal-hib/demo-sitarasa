<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Generation>
 */
class GenerationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $village = Village::inRandomOrder()->first();
        $group = Group::where('village_id', $village->id)->inRandomOrder()->first();

        $born_date = Carbon::today()->subYears(fake()->numberBetween(12, 30))->subDays(fake()->numberBetween(0, 365));

        // Generate a WhatsApp number starting with 62 and 11 or 12 digits after 62
        $whatsappNumber = '62' . '8' . $this->faker->numerify(str_repeat('#', fake()->numberBetween(9, 10)));

        // Select level and determine status based on level_id
        $level = Level::inRandomOrder()->first();
        $statusQuery = Status::query();

        switch ($level->level) {
            case 'Caberawit':
                $statusQuery->where('ket_status', 'SD');
                break;
            case 'Pra Remaja':
                $statusQuery->where('ket_status', 'SMP');
                break;
            case 'Remaja':
                $statusQuery->whereIn('ket_status', ['SMA/SMK', 'Masih Mondok']);
                break;
            case 'Usman':
                // For Usman, determine status_id based on the specified status and ket_status conditions
                $statusOptions = [
                    ['status' => 'Sekolah', 'ket_status' => 'Kuliah'],
                    ['status' => 'Mondok', 'ket_status' => ['Masih Mondok', 'Hadist Besar', 'Tugas']],
                    ['status' => 'Kerja', 'ket_status' => ['Karyawan Swasta', 'PNS', 'Freelance', 'Wiraswasta', 'Lainnya']]
                ];
                $chosenStatus = collect($statusOptions)->random();
                $statusQuery->where('status', $chosenStatus['status']);

                if (is_array($chosenStatus['ket_status'])) {
                    $statusQuery->whereIn('ket_status', $chosenStatus['ket_status']);
                } else {
                    $statusQuery->where('ket_status', $chosenStatus['ket_status']);
                }
                break;
            case 'MT':
                $statusQuery->where('status', 'MT')->whereIn('ket_status', ['Active', 'Purna']);
                break;
        }

        $status = $statusQuery->inRandomOrder()->first();

        return [
            'name' => $this->faker->name,
            'born_date' => $born_date->format('Y-m-d'),
            'gender' => $this->faker->randomElement(['L', 'P']),
            'whatsapp' => $whatsappNumber,
            'level_id' => $level->id,
            'status_id' => $status->id,
            'group_id' => $group->id,
            'village_id' => $village->id
        ];
    }
}