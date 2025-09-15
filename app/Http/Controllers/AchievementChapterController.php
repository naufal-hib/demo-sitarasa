<?php

namespace App\Http\Controllers;

use App\Models\AchievementChapter;
use Illuminate\Http\Request;

class AchievementChapterController extends Controller
{
  public function index()
  {
    $chapters = AchievementChapter::all();
    return view('masterdata.pencapaian.index', compact('chapters'));
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'type' => 'required|in:quran,hadith',
      'name' => 'required|string|max:255',
      'total_pages' => 'required|integer|min:1',
    ]);

    AchievementChapter::create($validated);

    return redirect()->back()->with('success', 'Data berhasil ditambahkan');
  }

  public function update(Request $request, AchievementChapter $achievementChapter)
  {
    $validated = $request->validate([
      'type' => 'required|in:quran,hadith',
      'name' => 'required|string|max:255',
      'total_pages' => 'required|integer|min:1',
    ]);

    $achievementChapter->update($validated);

    return redirect()->back()->with('success', 'Data berhasil diperbarui');
  }

  public function destroy(AchievementChapter $achievementChapter)
  {
    $achievementChapter->delete();
    return redirect()->back()->with('success', 'Data berhasil dihapus');
  }
}
