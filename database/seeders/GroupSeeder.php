<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $villages = [
            'U1' => [
                ['group' => 'Prenggan Timur', 'group_code' => 'PT'],
                ['group' => 'Sanggrahan', 'group_code' => 'SG'],
                ['group' => 'Karang', 'group_code' => 'KR'],
                ['group' => 'Mantung', 'group_code' => 'MN'],
                ['group' => 'Candi Selatan', 'group_code' => 'CS'],
                ['group' => 'Candi Utara', 'group_code' => 'CU'],
                ['group' => 'Cemani', 'group_code' => 'CM'],
            ],
            'U2' => [
                ['group' => 'Gondang', 'group_code' => 'GD'],
                ['group' => 'Plumbon', 'group_code' => 'PL'],
                ['group' => 'Ngenden', 'group_code' => 'NG'],
                ['group' => 'Badongan', 'group_code' => 'BD'],
                ['group' => 'Prenggan Barat', 'group_code' => 'PB'],
                ['group' => 'Prenggan Selatan', 'group_code' => 'PS'],
                ['group' => 'Dukuh', 'group_code' => 'DK'],
            ],
            'BK' => [
                ['group' => 'Kragilan', 'group_code' => 'KG'],
                ['group' => 'Kemasan', 'group_code' => 'KM'],
                ['group' => 'Dukuh Mancasan', 'group_code' => 'DM'],
                ['group' => 'Jetis', 'group_code' => 'JT'],
                ['group' => 'Bakalan', 'group_code' => 'BL'],
                ['group' => 'Jungkang', 'group_code' => 'JK'],
                ['group' => 'Karang Beton', 'group_code' => 'KB'],
                ['group' => 'Mancasan', 'group_code' => 'MC'],
                ['group' => 'Sayangan', 'group_code' => 'SY'],
                ['group' => 'Branglor Utara', 'group_code' => 'BU'],
                ['group' => 'Branglor Selatan', 'group_code' => 'BS'],
                ['group' => 'Jotangan', 'group_code' => 'JO'],
                ['group' => 'Teplok', 'group_code' => 'TP'],
                ['group' => 'Kauman', 'group_code' => 'KA'],
            ],
            'SL' => [
                ['group' => 'Nampan', 'group_code' => 'NP'],
                ['group' => 'Beran', 'group_code' => 'BR'],
                ['group' => 'Gedangan', 'group_code' => 'GE'],
                ['group' => 'Soka', 'group_code' => 'SO'],
                ['group' => 'Padakan', 'group_code' => 'PD'],
                ['group' => 'Temulus Timur', 'group_code' => 'TT'],
                ['group' => 'Temulus Utara', 'group_code' => 'TU'],
                ['group' => 'Temulus Barat', 'group_code' => 'TB'],
                ['group' => 'Tegal Baru', 'group_code' => 'TG'],
                ['group' => 'Kadokan', 'group_code' => 'KD'],
            ]
        ];
        foreach ($villages as $key => $value) {
            $village = Village::where('village_code', $key)->first();

            foreach ($value as $group) {
                Group::create([
                    'group' => $group['group'],
                    'group_code' => $group['group_code'],
                    'village_id' => $village->id
                ]);
            }
        }
    }
}