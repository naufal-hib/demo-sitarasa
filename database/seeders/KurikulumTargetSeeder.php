<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KurikulumTarget;

class KurikulumTargetSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        KurikulumTarget::truncate();

        $targets = $this->getTargetData();

        foreach ($targets as $target) {
            KurikulumTarget::create($target);
        }
    }

    private function getTargetData()
    {
        return [
            // ======================
            // CABERAWIT KELAS A (PAUD)
            // ======================
            [
                'class_level' => 'PAUD',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty PAUD - Tilawaty 2',
                'assessment_type' => 'rating',
                'description' => 'Bacaan Al Qur\'an untuk PAUD',
                'sort_order' => 1,
            ],

            // Hafalan Surat PAUD
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fatihah',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat An Nas',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Falaq',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ikhlas',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat An Nashr',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al-Masad',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Kautsar',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Maun',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Quraisy',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ashr',
                'assessment_type' => 'rating',
                'sort_order' => 10,
            ],

            // Hafalan Doa PAUD (LENGKAP)
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Asmaul Husna 1-40',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa akan tidur dan setelah bangun tidur',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa akan makan dan setelah selesai makan',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa kebaikan dunia akhirat',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa untuk kedua orang tua',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketetapan iman dan minta ilmu',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'PAUD',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilham baik dan doa berpakaian',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],

            // ======================
            // TK (SAMA DENGAN PAUD)
            // ======================
            [
                'class_level' => 'TK',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty PAUD - Tilawaty 2',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Surat TK (sama dengan PAUD)
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fatihah',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat An Nas',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Falaq',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ikhlas',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat An Nashr',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al-Masad',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Kautsar',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Maun',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Quraisy',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ashr',
                'assessment_type' => 'rating',
                'sort_order' => 10,
            ],

            // Hafalan Doa TK (sama dengan PAUD)
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Asmaul Husna 1-40',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa akan tidur dan setelah bangun tidur',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa akan makan dan setelah selesai makan',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa kebaikan dunia akhirat',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa untuk kedua orang tua',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketetapan iman dan minta ilmu',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'TK',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilham baik dan doa berpakaian',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],

            // ======================
            // CABERAWIT KELAS B (SD 1-2)
            // ======================
            [
                'class_level' => 'SD1',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty 1 - 4',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty 1 - 4',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Surat SD 1-2 (sama untuk keduanya)
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Kautsar',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Maun',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Quraisy',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fiil',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_surat',
                'item_name' => 'Al Humazah',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],

            // Hafalan Doa SD1 (LENGKAP)
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketetapan iman dan minta ilmu',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilham baik dan memakai pakaian',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa masuk dan keluar rumah',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa pagi dan sore',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa masuk dan keluar masjid',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD1',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilmu yang bermanfaat',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],

            // Copy surat dan doa untuk SD2
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Kautsar',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Maun',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Quraisy',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fiil',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_surat',
                'item_name' => 'Al Humazah',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],

            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketetapan iman dan minta ilmu',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilham baik dan memakai pakaian',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa masuk dan keluar rumah',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa pagi dan sore',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa masuk dan keluar masjid',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD2',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta ilmu yang bermanfaat',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],

            // ======================
            // CABERAWIT KELAS C (SD 3-4)
            // ======================
            [
                'class_level' => 'SD3',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty 4 - 6',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 1',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'bacaan_quran',
                'item_name' => 'Tanda tanda waqof',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'bacaan_quran',
                'item_name' => 'Bacaan surat pendek (An-Nas s/d An-Nazi\'at)',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            // Hafalan Surat SD3 (LENGKAP)
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Bayyinah',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Qodr',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Alaq',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat At Tin',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Insyirah',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],

            // Hafalan Doa SD3 (LENGKAP)
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Asmaul Husna 1 - 99',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa menjenguk orang sakit',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika memakai pakaian baru',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika naik kendaraan',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa lailatul qodar',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika masuk pasar',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari syirik',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari siksa kubur',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa sujud Al Qur\'an',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Kumpulan doa Nabi Muhammad',
                'assessment_type' => 'rating',
                'sort_order' => 10,
            ],
            [
                'class_level' => 'SD3',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari sifat munafik',
                'assessment_type' => 'rating',
                'sort_order' => 11,
            ],

            // Makna Al Quran SD3
            [
                'class_level' => 'SD3',
                'category' => 'makna_quran',
                'item_name' => 'Surat An Nas s/d Quroisy',
                'assessment_type' => 'pages',
                'total_pages' => 20,
                'sort_order' => 1,
            ],

            // Copy untuk SD4 (sama dengan SD3)
            [
                'class_level' => 'SD4',
                'category' => 'bacaan_quran',
                'item_name' => 'Tilawaty 4 - 6',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 1',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'bacaan_quran',
                'item_name' => 'Tanda tanda waqof',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'bacaan_quran',
                'item_name' => 'Bacaan surat pendek (An-Nas s/d An-Nazi\'at)',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            // Copy hafalan surat dan doa untuk SD4
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Bayyinah',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Qodr',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Alaq',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat At Tin',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Insyirah',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],

            // Hafalan Doa SD4 (copy dari SD3)
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Asmaul Husna 1 - 99',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa menjenguk orang sakit',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika memakai pakaian baru',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika naik kendaraan',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa lailatul qodar',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika masuk pasar',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari syirik',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari siksa kubur',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa sujud Al Qur\'an',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Kumpulan doa Nabi Muhammad',
                'assessment_type' => 'rating',
                'sort_order' => 10,
            ],
            [
                'class_level' => 'SD4',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa berlindung dari sifat munafik',
                'assessment_type' => 'rating',
                'sort_order' => 11,
            ],

            [
                'class_level' => 'SD4',
                'category' => 'makna_quran',
                'item_name' => 'Surat An Nas s/d Quroisy',
                'assessment_type' => 'pages',
                'total_pages' => 20,
                'sort_order' => 1,
            ],

            // ======================
            // CABERAWIT KELAS D (SD 5-6)
            // ======================
            [
                'class_level' => 'SD5',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 2 - Juz 10',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Surat SD5 (LENGKAP)
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Adh Dhuhaa',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Lail',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat As Syams',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Al Balad',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fajr',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ghaasyiyah',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al-A\'laa',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],

            // Hafalan Doa SD5 (LENGKAP)
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa dimudahkan dalam segala urusan',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa dipilihkan sesuatu yang baik',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta 10 kebaikan (tetapnya iman, hati khusu\', tegaknya agama dll)',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika ada petir',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa perlindungan dari bencana',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa perlindungan dari penganiyayaan',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika takut pada orang kafir',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika berada di tempat yang baru',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika mimpi baik dan jelek',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],

            // Makna Al Quran & Hadist SD5
            [
                'class_level' => 'SD5',
                'category' => 'makna_quran',
                'item_name' => 'Surat At Takatsur s/d Al Fajr',
                'assessment_type' => 'pages',
                'total_pages' => 50,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'makna_hadist',
                'item_name' => 'K.Sholah (1-151)',
                'assessment_type' => 'pages',
                'total_pages' => 151,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'makna_hadist',
                'item_name' => 'An-Naba\', An-Nazi\'at, \'Abasa, At-Taqwir, Al-Infithor, An Naba\', Al Fajr',
                'assessment_type' => 'pages',
                'total_pages' => 30,
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD5',
                'category' => 'makna_hadist',
                'item_name' => 'K. Adab (1-32)',
                'assessment_type' => 'pages',
                'total_pages' => 32,
                'sort_order' => 3,
            ],

            // Copy untuk SD6 (sama dengan SD5)
            [
                'class_level' => 'SD6',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 2 - Juz 10',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Copy hafalan surat SD6
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Adh Dhuhaa',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Lail',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat As Syams',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Al Balad',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Fajr',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Ghaasyiyah',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al-A\'laa',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],

            // Copy hafalan doa SD6
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa dimudahkan dalam segala urusan',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa dipilihkan sesuatu yang baik',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa minta 10 kebaikan (tetapnya iman, hati khusu\', tegaknya agama dll)',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika ada petir',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa perlindungan dari bencana',
                'assessment_type' => 'rating',
                'sort_order' => 5,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa perlindungan dari penganiyayaan',
                'assessment_type' => 'rating',
                'sort_order' => 6,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika takut pada orang kafir',
                'assessment_type' => 'rating',
                'sort_order' => 7,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika berada di tempat yang baru',
                'assessment_type' => 'rating',
                'sort_order' => 8,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'hafalan_doa',
                'item_name' => 'Doa ketika mimpi baik dan jelek',
                'assessment_type' => 'rating',
                'sort_order' => 9,
            ],

            [
                'class_level' => 'SD6',
                'category' => 'makna_quran',
                'item_name' => 'Surat At Takatsur s/d Al Fajr',
                'assessment_type' => 'pages',
                'total_pages' => 50,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'makna_hadist',
                'item_name' => 'K.Sholah (1-151)',
                'assessment_type' => 'pages',
                'total_pages' => 151,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'makna_hadist',
                'item_name' => 'An-Naba\', An-Nazi\'at, \'Abasa, At-Taqwir, Al-Infithor, An Naba\', Al Fajr',
                'assessment_type' => 'pages',
                'total_pages' => 30,
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SD6',
                'category' => 'makna_hadist',
                'item_name' => 'K. Adab (1-32)',
                'assessment_type' => 'pages',
                'total_pages' => 32,
                'sort_order' => 3,
            ],

            // ======================
            // PRA REMAJA (SMP 1-3)
            // ======================
            [
                'class_level' => 'SMP1',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 21-22',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Dalil SMP1 (LENGKAP)
            [
                'class_level' => 'SMP1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 5 Bab: mengaji, mengamal, memberla, sambung jamaah, toat',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 4 Tali Keimanan: bersyukur, mempersungguh, mengagungkan, berdoa',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMP1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 6 Tobiah Luhur: rukun, kompak, kerjasama yang baik, jujur, amanah, mujhid muzhid',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SMP1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil Tri Sukses Generasi: alim faqih, akhlaqul karimah, kemandirian',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            [
                'class_level' => 'SMP1',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an juz 21-22',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP1',
                'category' => 'makna_hadist',
                'item_name' => 'K.Sholah',
                'assessment_type' => 'pages',
                'total_pages' => 200,
                'sort_order' => 1,
            ],

            // SMP2
            [
                'class_level' => 'SMP2',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 23-24',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Surat SMP2
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Buruj',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Insyiqaaq',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],

            // Hafalan Dalil SMP2 (sama dengan SMP1)
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 5 Bab: mengaji, mengamal, memberla, sambung jamaah, toat',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 4 Tali Keimanan: bersyukur, mempersungguh, mengagungkan, berdoa',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 6 Tobiah Luhur: rukun, kompak, kerjasama yang baik, jujur, amanah, mujhid muzhid',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SMP2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil Tri Sukses Generasi: alim faqih, akhlaqul karimah, kemandirian',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            [
                'class_level' => 'SMP2',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an juz 23-24',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP2',
                'category' => 'makna_hadist',
                'item_name' => 'K.Adab dan K.Nawafil',
                'assessment_type' => 'pages',
                'total_pages' => 150,
                'sort_order' => 1,
            ],

            // SMP3
            [
                'class_level' => 'SMP3',
                'category' => 'bacaan_quran',
                'item_name' => 'Juz 25-26',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Surat SMP3
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat Al Insyiqaaq',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_surat',
                'item_name' => 'Surat \'Abasa',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],

            // Hafalan Dalil SMP3 (sama dengan SMP1 & SMP2)
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 5 Bab: mengaji, mengamal, memberla, sambung jamaah, toat',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 4 Tali Keimanan: bersyukur, mempersungguh, mengagungkan, berdoa',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 6 Tobiah Luhur: rukun, kompak, kerjasama yang baik, jujur, amanah, mujhid muzhid',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SMP3',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil Tri Sukses Generasi: alim faqih, akhlaqul karimah, kemandirian',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            [
                'class_level' => 'SMP3',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 25-26',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMP3',
                'category' => 'makna_hadist',
                'item_name' => 'K.Da\'wat dan K.Adilah',
                'assessment_type' => 'pages',
                'total_pages' => 180,
                'sort_order' => 1,
            ],

            // ======================
            // REMAJA (SMA 1-3)
            // ======================
            [
                'class_level' => 'SMA1',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 7 - Juz 8',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Dalil SMA1
            [
                'class_level' => 'SMA1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 5 Bab: Mengaji, Mengamal, Membela, Sambung Jamaah, Toat',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 4 Tali Keimanan: Bersyukur, Mempersungguh, Mengagungkan, Bedoa',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMA1',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 6 Tobiah Luhur: Rukun, Kompak, Kerjasama yang baik, Jujur, Amanah, Mujhid Muzhid',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],

            [
                'class_level' => 'SMA1',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 7 - Juz 8',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA1',
                'category' => 'makna_hadist',
                'item_name' => 'Kitabu Imaroh dan Kitabu Janaiz',
                'assessment_type' => 'pages',
                'total_pages' => 120,
                'sort_order' => 1,
            ],

            // SMA2
            [
                'class_level' => 'SMA2',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 9 - 10',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Ayat SMA2 (LENGKAP)
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_ayat',
                'item_name' => 'Al Baqoroh Ayat 1 s/d 4',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_ayat',
                'item_name' => 'Al Baqoroh Ayat 255 s/d 257',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_ayat',
                'item_name' => 'Al Baqoroh Ayat 284 s/d 286',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_ayat',
                'item_name' => 'As Shof Ayat 10 s/d 13',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            // Hafalan Dalil SMA2
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil 6 Tobiah Luhur: Jujur, Amanah, Mujhid Muzhid',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA2',
                'category' => 'hafalan_dalil',
                'item_name' => 'Dalil Tri Sukses Generasi: Alim Faqih, Akhlaqul Karimah, Kemandirian',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],

            [
                'class_level' => 'SMA2',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 9 - 10',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA2',
                'category' => 'makna_hadist',
                'item_name' => 'K.Ahkam dan K.Jihad',
                'assessment_type' => 'pages',
                'total_pages' => 150,
                'sort_order' => 1,
            ],

            // SMA3
            [
                'class_level' => 'SMA3',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 11 - Juz 12',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],

            // Hafalan Ayat SMA3 (LENGKAP)
            [
                'class_level' => 'SMA3',
                'category' => 'hafalan_ayat',
                'item_name' => 'Surat Al Hasyr Ayat 22 s/d 24',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA3',
                'category' => 'hafalan_ayat',
                'item_name' => 'Surat Al Mu\'min Ayat 1 s/d 11 dan Ayat 115 s/d 118',
                'assessment_type' => 'rating',
                'sort_order' => 2,
            ],
            [
                'class_level' => 'SMA3',
                'category' => 'hafalan_ayat',
                'item_name' => 'Surat Al kahfi Ayat 1 s/d 10',
                'assessment_type' => 'rating',
                'sort_order' => 3,
            ],
            [
                'class_level' => 'SMA3',
                'category' => 'hafalan_ayat',
                'item_name' => 'Surat Al Mulk Ayat 1 s/d 30',
                'assessment_type' => 'rating',
                'sort_order' => 4,
            ],

            [
                'class_level' => 'SMA3',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 11 - Juz 12',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'SMA3',
                'category' => 'makna_hadist',
                'item_name' => 'K.Manasik Wal Jihad dan K.Shoum',
                'assessment_type' => 'pages',
                'total_pages' => 160,
                'sort_order' => 1,
            ],

            // ======================
            // PRANIKAH (USMAN 1-4)
            // ======================
            [
                'class_level' => 'PRANIKAH1',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 19 - 22',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH1',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 1 - 2',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH1',
                'category' => 'makna_hadist',
                'item_name' => 'K.Manasikil Haji Halaman 1 - 60',
                'assessment_type' => 'pages',
                'total_pages' => 60,
                'sort_order' => 1,
            ],

            [
                'class_level' => 'PRANIKAH2',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 23 - Juz 24',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH2',
                'category' => 'makna_quran',
                'item_name' => 'Juz 2',
                'assessment_type' => 'pages',
                'total_pages' => 20,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH2',
                'category' => 'makna_hadist',
                'item_name' => 'K.Manasikil Haji Halaman 61 - 113',
                'assessment_type' => 'pages',
                'total_pages' => 53,
                'sort_order' => 1,
            ],

            [
                'class_level' => 'PRANIKAH3',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 25 - Juz 26',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH3',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 3 - Juz 4',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH3',
                'category' => 'makna_hadist',
                'item_name' => 'K.Nikah Halaman 1 - 48',
                'assessment_type' => 'pages',
                'total_pages' => 48,
                'sort_order' => 1,
            ],

            [
                'class_level' => 'PRANIKAH4',
                'category' => 'bacaan_quran',
                'item_name' => 'Al Qur\'an Juz 27 - Juz 28',
                'assessment_type' => 'rating',
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH4',
                'category' => 'makna_quran',
                'item_name' => 'Al Qur\'an Juz 4 - Juz 5',
                'assessment_type' => 'pages',
                'total_pages' => 40,
                'sort_order' => 1,
            ],
            [
                'class_level' => 'PRANIKAH4',
                'category' => 'makna_hadist',
                'item_name' => 'K.Nikah halaman 49 s/d 108',
                'assessment_type' => 'pages',
                'total_pages' => 60,
                'sort_order' => 1,
            ],
        ];
    }
}