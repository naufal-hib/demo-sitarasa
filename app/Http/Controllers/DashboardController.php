<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Village;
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
        $villages = Village::withCount([
            'generations',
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

        $genderCounts = DB::table('generations')
            ->select('village_id', 'level_id', 'gender')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('village_id', 'level_id', 'gender')
            ->get()
            ->groupBy('village_id');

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

        $chartData = $villages->map(function ($village) {
            return [
                'village' => $village->village,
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

        $title = 'Dashboard';

        return view('dashboard', compact('title', 'villages', 'villageData', 'chartData'));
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
