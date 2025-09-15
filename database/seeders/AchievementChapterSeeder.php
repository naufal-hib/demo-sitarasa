<?php

// database/seeders/AchievementChapterSeeder.php
namespace Database\Seeders;

use App\Models\AchievementChapter;
use Illuminate\Database\Seeder;

class AchievementChapterSeeder extends Seeder
{
  public function run()
  {
    // Cek apakah data Juz sudah ada untuk menghindari duplikasi
    if (AchievementChapter::where('type', 'quran')->exists()) {
      $this->command->info('Data Juz Al-Quran sudah ada, melewati seeding...');
      return;
    }

    // Quran Chapters - 30 Juz dengan halaman yang tepat
    $quranChapters = [
      ['name' => 'JUZ 1', 'total_pages' => 20],   // Al-Fatihah - Al-Baqarah ayat 141
      ['name' => 'JUZ 2', 'total_pages' => 20],   // Al-Baqarah ayat 142 - Al-Baqarah ayat 252
      ['name' => 'JUZ 3', 'total_pages' => 20],   // Al-Baqarah ayat 253 - Ali Imran ayat 92
      ['name' => 'JUZ 4', 'total_pages' => 20],   // Ali Imran ayat 93 - An-Nisa ayat 23
      ['name' => 'JUZ 5', 'total_pages' => 20],   // An-Nisa ayat 24 - An-Nisa ayat 147
      ['name' => 'JUZ 6', 'total_pages' => 20],   // An-Nisa ayat 148 - Al-Maidah ayat 81
      ['name' => 'JUZ 7', 'total_pages' => 20],   // Al-Maidah ayat 82 - Al-An'am ayat 110
      ['name' => 'JUZ 8', 'total_pages' => 20],   // Al-An'am ayat 111 - Al-A'raf ayat 87
      ['name' => 'JUZ 9', 'total_pages' => 20],   // Al-A'raf ayat 88 - Al-Anfal ayat 40
      ['name' => 'JUZ 10', 'total_pages' => 20],  // Al-Anfal ayat 41 - At-Taubah ayat 92
      ['name' => 'JUZ 11', 'total_pages' => 20],  // At-Taubah ayat 93 - Hud ayat 5
      ['name' => 'JUZ 12', 'total_pages' => 20],  // Hud ayat 6 - Yusuf ayat 52
      ['name' => 'JUZ 13', 'total_pages' => 20],  // Yusuf ayat 53 - Ibrahim ayat 52
      ['name' => 'JUZ 14', 'total_pages' => 20],  // Al-Hijr ayat 1 - An-Nahl ayat 128
      ['name' => 'JUZ 15', 'total_pages' => 20],  // Al-Isra ayat 1 - Al-Kahf ayat 74
      ['name' => 'JUZ 16', 'total_pages' => 20],  // Al-Kahf ayat 75 - Taha ayat 135
      ['name' => 'JUZ 17', 'total_pages' => 20],  // Al-Anbiya ayat 1 - Al-Hajj ayat 78
      ['name' => 'JUZ 18', 'total_pages' => 20],  // Al-Mu'minun ayat 1 - Al-Furqan ayat 20
      ['name' => 'JUZ 19', 'total_pages' => 20],  // Al-Furqan ayat 21 - An-Naml ayat 55
      ['name' => 'JUZ 20', 'total_pages' => 20],  // An-Naml ayat 56 - Al-Ankabut ayat 45
      ['name' => 'JUZ 21', 'total_pages' => 20],  // Al-Ankabut ayat 46 - Al-Ahzab ayat 30
      ['name' => 'JUZ 22', 'total_pages' => 20],  // Al-Ahzab ayat 31 - Yasin ayat 27
      ['name' => 'JUZ 23', 'total_pages' => 20],  // Yasin ayat 28 - Az-Zumar ayat 31
      ['name' => 'JUZ 24', 'total_pages' => 20],  // Az-Zumar ayat 32 - Fussilat ayat 46
      ['name' => 'JUZ 25', 'total_pages' => 20],  // Fussilat ayat 47 - Al-Jatsiyah ayat 37
      ['name' => 'JUZ 26', 'total_pages' => 20],  // Al-Ahqaf ayat 1 - Az-Zariyat ayat 30
      ['name' => 'JUZ 27', 'total_pages' => 20],  // Az-Zariyat ayat 31 - Al-Hadid ayat 29
      ['name' => 'JUZ 28', 'total_pages' => 20],  // Al-Mujadilah ayat 1 - At-Tahrim ayat 12
      ['name' => 'JUZ 29', 'total_pages' => 20],  // Al-Mulk ayat 1 - Al-Mursalat ayat 50
      ['name' => 'JUZ 30', 'total_pages' => 20],  // An-Naba ayat 1 - An-Nas ayat 6 (Juz Amma)
    ];

    foreach ($quranChapters as $chapter) {
      AchievementChapter::create([
        'type' => 'quran',
        'name' => $chapter['name'],
        'total_pages' => $chapter['total_pages']
      ]);
    }

    // Hadith Chapters
    $hadithChapters = [
      ['name' => 'Kitabussolah', 'total_pages' => 50],
      ['name' => 'K. Adab', 'total_pages' => 30],
      ['name' => 'K. Adilah', 'total_pages' => 25],
      ['name' => 'K. Janaiz', 'total_pages' => 40],
      ['name' => 'K. Shoum', 'total_pages' => 35],
    ];

    foreach ($hadithChapters as $chapter) {
      AchievementChapter::create([
        'type' => 'hadith',
        'name' => $chapter['name'],
        'total_pages' => $chapter['total_pages']
      ]);
    }
  }
}