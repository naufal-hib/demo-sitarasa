<?php

namespace Database\Seeders;

use App\Models\ActivityType;
use Illuminate\Database\Seeder;


class ActivityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /// Data untuk level daerah
        $daerahActivities = [
            [
                'name' => 'Pengajian Muda-Mudi Daerah',
                'level' => 'daerah',
                'description' => 'Kegiatan pengajian rutin bagi muda-mudi di tingkat daerah.',
            ],
            [
                'name' => 'Asrama Sabtu SMA-SMK-Mahasiswa',
                'level' => 'daerah',
                'description' => 'Kegiatan asrama Sabtu untuk siswa SMA/SMK dan mahasiswa.',
            ],
        ];

        // Data untuk level desa
        $desaActivities = [
            [
                'name' => 'Pengajian Umum Muda-Mudi Desa',
                'level' => 'desa',
                'village_id' => 1,
                'description' => 'Pengajian umum bagi muda-mudi di tingkat desa.',
            ],
            [
                'name' => 'Pengajian Usman Muda-Mudi Desa',
                'level' => 'desa',
                'village_id' => 2,
                'description' => 'Pengajian khusus Usman untuk muda-mudi di desa.',
            ],
            [
                'name' => 'Musyawarah Pengurus Muda-Mudi Desa',
                'level' => 'desa',
                'village_id' => 3,
                'description' => 'Musyawarah pengurus muda-mudi di tingkat desa.',
            ],
        ];

        // Data untuk level kelompok
        $kelompokActivities = [
            [
                'name' => 'Pengajian Muda-Mudi Kelompok',
                'level' => 'kelompok',
                'village_id' => 2,
                'group_id' => 11,
                'description' => 'Pengajian rutin bagi muda-mudi di tingkat kelompok.',
            ],
            [
                'name' => 'Pengajian Caberawit',
                'level' => 'kelompok',
                'village_id' => 1,
                'group_id' => 1,
                'description' => 'Pengajian Caberawit untuk anak-anak kecil di tingkat kelompok.',
            ],
            [
                'name' => 'Pengajian Pra Remaja',
                'level' => 'kelompok',
                'village_id' => 1,
                'group_id' => 2,
                'description' => 'Pengajian untuk pra-remaja di kelompok.',
            ],
        ];

        // Menggunakan Eloquent create() untuk membuat data
        foreach (array_merge($daerahActivities, $desaActivities, $kelompokActivities) as $activity) {
            ActivityType::create($activity);
        }
    }
}
