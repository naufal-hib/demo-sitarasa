<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GenerationsImport implements ToModel, WithHeadingRow
{
    private $rowCount = 0;

    public function model(array $row)
    {
        
        // Debugging log
        Log::info('Processing Row', $row);

        // Cari ID Desa
        $village = Village::where('village', $row['desa'])->first();
        if (!$village) {
            Log::error('Desa tidak ditemukan: ' . $row['desa']);
            return null;
        }

        // Cari ID Kelompok
        $group = Group::where('group', $row['kelompok'])
            ->where('village_id', $village->id)
            ->first();
        if (!$group) {
            Log::error('Kelompok tidak ditemukan: ' . $row['kelompok'] . ' di Desa ' . $village->village);
            return null;
        }

        // Cari ID Level
        $level = Level::where('level', $row['jenjang'])->first();
        if (!$level) {
            Log::error('Jenjang tidak ditemukan: ' . $row['jenjang']);
            return null;
        }

        // Cari ID Status
        $status = Status::where('ket_status', $row['keterangan_status'])
            ->where('status', $row['status'])
            ->first();
        if (!$status) {
            Log::error('Status tidak ditemukan: ' . $row['keterangan_status'] . ' - ' . $row['status']);
            return null;
        }

        // Ubah format tanggal
        try {
            $born_date = Carbon::createFromFormat('d/m/Y', $row['tanggal_lahir'])->format('Y-m-d');
        } catch (\Exception $e) {
            Log::error('Format tanggal salah: ' . $row['tanggal_lahir']);
            return null;
        }

        return new Generation([
            'name' => $row['nama'],
            'born_date' => $born_date,
            'gender' => $row['jenis_kelamin'],
            'village_id' => $village->id,
            'group_id' => $group->id,
            'level_id' => $level->id,
            'status_id' => $status->id,
            'whatsapp' => $row['no_hp'] ?? null,
            'age' => Carbon::parse($born_date)->age
        ]);

        
    }

    public function getRowCount()
    {
        return $this->rowCount;
    }

    public function chunkSize(): int
    {
        return 100; // Proses 100 baris per chunk
    }
}