<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create(['status' => 'Sekolah', 'ket_status' => 'SD']);
        Status::create(['status' => 'Sekolah', 'ket_status' => 'SMP']);
        Status::create(['status' => 'Sekolah', 'ket_status' => 'SMA/SMK']);
        Status::create(['status' => 'Sekolah', 'ket_status' => 'Kuliah']);

        Status::create(['status' => 'Pendidikan', 'ket_status' => 'Akmil']);
        Status::create(['status' => 'Pendidikan', 'ket_status' => 'Akpol']);
        Status::create(['status' => 'Pendidikan', 'ket_status' => 'Lainnya']);

        Status::create(['status' => 'Mondok', 'ket_status' => 'Boarding School SD']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'Boarding School SMP']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'Boarding School SMA']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'PPM']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'Mondok Murni']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'Hadist Besar']);
        Status::create(['status' => 'Mondok', 'ket_status' => 'Tugas']);

        Status::create(['status' => 'MT', 'ket_status' => 'Active']);
        Status::create(['status' => 'MT', 'ket_status' => 'Segera Purna']);

        Status::create(['status' => 'Kerja', 'ket_status' => 'Karyawan Swasta']);
        Status::create(['status' => 'Kerja', 'ket_status' => 'PNS']);
        Status::create(['status' => 'Kerja', 'ket_status' => 'Freelance']);
        Status::create(['status' => 'Kerja', 'ket_status' => 'Wiraswasta']);
        Status::create(['status' => 'Kerja', 'ket_status' => 'Lainnya']);
    }
}
