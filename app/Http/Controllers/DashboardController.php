<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Level;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    // EXISTING CODE - Villages dengan counts (TETAP)
    $villages = Village::withCount([
      'generations',
      'generations as tk_count' => function ($query) {
        $query->where('status_id', 22);
      },
      'generations as sd_count' => function ($query) {
        $query->where('status_id', 1);
      },
      'generations as smp_count' => function ($query) {
        $query->where('status_id', 2);
      },
      'generations as sma_smk_count' => function ($query) {
        $query->where('status_id', 3);
      },
      'generations as kuliah_count' => function ($query) {
        $query->where('status_id', 4);
      },
      'generations as masih_mondok_count' => function ($query) {
        $query->whereIn('status_id', [8, 9, 10, 11, 12]);
      },
      'generations as hadis_besar_count' => function ($query) {
        $query->where('status_id', 13);
      },
      'generations as tugas_count' => function ($query) {
        $query->where('status_id', 14);
      },
      'generations as mt_active_count' => function ($query) {
        $query->where('status_id', 15);
      },
      'generations as mt_purna_count' => function ($query) {
        $query->where('status_id', 16);
      },
    ])->get();

    $levels = Level::all();

    // EXISTING CODE - Gender counts (FIXED - AWARE SOFT DELETE)
    $genderCounts = DB::table('generations')
      ->select('village_id', 'level_id', 'gender')
      ->selectRaw('COUNT(*) as count')
      ->whereNull('deleted_at')  // FIX: Add soft delete awareness
      ->groupBy('village_id', 'level_id', 'gender')
      ->get()
      ->groupBy('village_id');

    // EXISTING CODE - Village data mapping (TETAP)
    $villageData = $villages->map(function ($village) use ($levels, $genderCounts) {
      $data = [];
      foreach ($levels as $level) {
        $villageGenderCounts = $genderCounts[$village->id] ?? collect();
        $male = $villageGenderCounts
          ->where('level_id', $level->id)
          ->where('gender', 'L')
          ->first()->count ?? 0;
        $female = $villageGenderCounts
          ->where('level_id', $level->id)
          ->where('gender', 'P')
          ->first()->count ?? 0;

        $data[$level->level] = [
          'male' => $male,
          'female' => $female,
          'total' => $male + $female
        ];
      }
      $data['total'] = $village->generations_count;
      return $data;
    });

    // EXISTING CODE - Chart data (TETAP)
    $chartData = $villages->map(function ($village) {
      return [
        'village' => $village->village,
        'TK' => $village->tk_count,
        'SD' => $village->sd_count,
        'SMP' => $village->smp_count,
        'SMA_SMK' => $village->sma_smk_count,
        'Kuliah' => $village->kuliah_count,
        'Masih_Mondok' => $village->masih_mondok_count,
        'Hadis_Besar' => $village->hadis_besar_count,
        'Tugas' => $village->tugas_count,
        'MT_Active' => $village->mt_active_count,
        'MT_Purna' => $village->mt_purna_count
      ];
    });

    // ===============================
    // NEW CODE - KPI Data untuk Dashboard
    // ===============================

    // 1. Total Generus Keseluruhan dengan Gender Breakdown (FIXED)
    $totalGenerus = DB::table('generations')
      ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN gender = "L" THEN 1 ELSE 0 END) as male,
                SUM(CASE WHEN gender = "P" THEN 1 ELSE 0 END) as female
            ')
      ->whereNull('deleted_at')  // FIX: Add soft delete awareness
      ->first();

    // 2. Total per Level dengan Gender Breakdown (FIXED)
    $levelStats = DB::table('generations')
      ->join('levels', 'generations.level_id', '=', 'levels.id')
      ->selectRaw('
                levels.level,
                levels.id as level_id,
                COUNT(*) as total,
                SUM(CASE WHEN generations.gender = "L" THEN 1 ELSE 0 END) as male,
                SUM(CASE WHEN generations.gender = "P" THEN 1 ELSE 0 END) as female
            ')
      ->whereNull('generations.deleted_at')  // FIX: Add soft delete awareness
      ->groupBy('levels.id', 'levels.level')
      ->get()
      ->keyBy('level');

    // 3. Total Kelompok dan Desa
    $totalVillages = Village::count();
    $totalGroups = Group::count();

    // 4. Kelompok dan Desa yang memiliki generus (aktif)
    $activeVillages = Village::whereHas('generations')->count();
    $activeGroups = Group::whereHas('generations')->count();

    // 5. Gender ratio calculation
    $genderRatio = [
      'male_percentage' => $totalGenerus->total > 0 ? round(($totalGenerus->male / $totalGenerus->total) * 100, 1) : 0,
      'female_percentage' => $totalGenerus->total > 0 ? round(($totalGenerus->female / $totalGenerus->total) * 100, 1) : 0,
    ];

    // 6. KPI Data per Village untuk Filter (FIXED - SOFT DELETE AWARE)
    $villageKPIData = $villages->map(function ($village) use ($levels) {
      // Use Eloquent to get soft-delete aware counts
      $villageGenerations = Generation::where('village_id', $village->id)->get();

      // Total gender untuk village ini
      $villageMale = $villageGenerations->where('gender', 'L')->count();
      $villageFemale = $villageGenerations->where('gender', 'P')->count();
      $villageTotal = $village->generations_count;

      // Gender ratio untuk village ini
      $genderRatio = [
        'male_percentage' => $villageTotal > 0 ? round(($villageMale / $villageTotal) * 100, 1) : 0,
        'female_percentage' => $villageTotal > 0 ? round(($villageFemale / $villageTotal) * 100, 1) : 0,
      ];

      // MT Status untuk village ini
      $mtActive = $villageGenerations->where('status_id', 15)->count();
      $mtPurna = $villageGenerations->where('status_id', 16)->count();

      // Jumlah kelompok di village ini
      $villageGroups = Group::where('village_id', $village->id)->count();

      // Per level untuk village ini
      $villageLevelStats = [];
      foreach ($levels as $level) {
        $levelGenerations = $villageGenerations->where('level_id', $level->id);
        $levelMale = $levelGenerations->where('gender', 'L')->count();
        $levelFemale = $levelGenerations->where('gender', 'P')->count();

        $villageLevelStats[$level->level] = [
          'male' => $levelMale,
          'female' => $levelFemale,
          'total' => $levelMale + $levelFemale
        ];
      }

      return [
        'village_id' => $village->id,
        'village_name' => $village->village,
        'total' => $villageTotal,
        'male' => $villageMale,
        'female' => $villageFemale,
        'level_stats' => $villageLevelStats,
        'gender_ratio' => $genderRatio,
        'mt_active' => $mtActive,
        'mt_purna' => $mtPurna,
        'total_groups' => $villageGroups,
        'total_villages' => 1 // Per village selalu 1
      ];
    });

    $title = 'Dashboard';

    return view('dashboard', compact(
      'title',
      'villages',
      'villageData',
      'chartData',
      // NEW VARIABLES untuk KPI
      'totalGenerus',
      'levelStats',
      'totalVillages',
      'totalGroups',
      'activeVillages',
      'activeGroups',
      'genderRatio',
      'villageKPIData'
    ));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}
