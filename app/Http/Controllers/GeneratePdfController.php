<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use Barryvdh\DomPDF\PDF;
use App\Models\Generation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GeneratePdfController extends Controller
{
    public function index(Request $request)
    {
        $query = Generation::with(['group', 'village', 'level', 'status']);

        // Calculate total generus before filtering
        $totalGenerus = Generation::count();

        // Apply filters if they exist
        if ($request->village_id) {
            $query->where('village_id', $request->village_id);
        }
        if ($request->group_id) {
            $query->where('group_id', $request->group_id);
        }

        $generations = $query->paginate(10);

        // Calculate filtered generus count
        $filteredGenerusCount = $query->count();

        // Get groups for selected village
        $groups = collect([]);
        if ($request->village_id) {
            $groups = Group::where('village_id', $request->village_id)->get();
        }

        return view('generation.cetak-generus.index', [
            'title' => 'Cetak Data Generus',
            'generations' => $generations,
            'villages' => Village::all(),
            'groups' => $groups,
            'levels' => Level::all(),
            'statuses' => Status::select('status')->distinct()->get(),
            'totalGenerus' => $totalGenerus,
            'filteredGenerusCount' => $filteredGenerusCount,
        ]);
    }

    public function generatePDF(Request $request, PDF $pdf)
    {
        if (!$request->village_id || !$request->group_id) {
            return redirect()->back()->with('error', 'Silakan pilih Desa dan Kelompok terlebih dahulu');
        }

        $query = Generation::with(['group', 'village', 'level', 'status'])
            ->where('village_id', $request->village_id)
            ->where('group_id', $request->group_id);

        $generations = $query->get();

        // Get village and group names for the header
        $village = Village::find($request->village_id);
        $group = Group::find($request->group_id);

        // Urutan level yang diinginkan
        $desiredOrder = ['Caberawit', 'Pra Remaja', 'Remaja', 'Usman'];

        // Group generations by level and sort according to desired order
        $groupedGenerations = $generations->groupBy('level.level')->sortBy(function ($_, $level) use ($desiredOrder) {
            return array_search($level, $desiredOrder);
        });

        // Calculate totals
        $totalGenerus = $generations->count();
        $levelTotals = $groupedGenerations->map->count();

        $pdf = $pdf->loadView('generation.cetak-generus.pdf', [
            'groupedGenerations' => $groupedGenerations,
            'village' => $village,
            'group' => $group,
            'totalGenerus' => $totalGenerus,
            'levelTotals' => $levelTotals
        ]);

        $filename = "data-generus-{$village->village}-{$group->group}.pdf";
        return $pdf->download($filename);
    }
}
