<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Achievement;
use App\Models\Village;
use App\Models\Group;
use App\Models\Level;
use Illuminate\Http\Request;
use App\Models\AchievementChapter;
use Illuminate\Support\Facades\DB;

class AchievementController extends Controller
{
  public function index(Request $request)
  {
    // Redirect ke halaman kurikulum baru dengan notifikasi
    return redirect()->route('kurikulum.pencapaian-generus.index')
      ->with('info', 'Sistem pencapaian telah dipindahkan ke halaman Kurikulum yang baru dengan fitur yang lebih lengkap.');
  }



  public function show(Generation $generation)
  {
    // Cek apakah request dari AJAX (untuk backward compatibility)
    if (request()->ajax()) {
      // Return data achievements lama untuk compatibility
      $achievements = $generation->achievements()->get();
      return response()->json($achievements);
    }

    // Redirect ke halaman kurikulum show
    return redirect()->route('kurikulum.pencapaian-generus.show', $generation->uuid)
      ->with('info', 'Pencapaian generus sekarang dikelola di sistem kurikulum yang baru.');
  }

  public function update(Request $request, Generation $generation)
  {
    try {
      $request->validate([
        'achievements' => 'required|array',
        'achievements.*.type' => 'required|in:quran,hadith',
        'achievements.*.chapter' => 'required|string',
        'achievements.*.completed_pages' => 'required|integer|min:0',
        'achievements.*.percentage' => 'required|numeric|min:0|max:100'
      ]);

      DB::beginTransaction();

      foreach ($request->achievements as $achievementData) {
        $chapter = AchievementChapter::where('type', $achievementData['type'])
          ->where('name', $achievementData['chapter'])
          ->firstOrFail();

        $generation->achievements()->updateOrCreate(
          [
            'type' => $achievementData['type'],
            'chapter' => $achievementData['chapter']
          ],
          [
            'total_pages' => $chapter->total_pages,
            'completed_pages' => $achievementData['completed_pages'],
            'percentage' => $achievementData['percentage']
          ]
        );
      }

      DB::commit();

      return response()->json([
        'status' => 'success',
        'message' => 'Data berhasil disimpan. Silakan gunakan sistem kurikulum yang baru untuk fitur pencapaian yang lebih lengkap.',
        'redirect_url' => route('kurikulum.pencapaian-generus.show', $generation->uuid) // TAMBAHKAN INI
      ], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
      DB::rollBack();
      return response()->json([
        'status' => 'error',
        'message' => 'Validasi gagal',
        'errors' => $e->errors()
      ], 422);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json([
        'status' => 'error',
        'message' => 'Gagal menyimpan data: ' . $e->getMessage()
      ], 500);
    }
  }
}