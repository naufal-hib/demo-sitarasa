<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use Barryvdh\DomPDF\PDF;
use App\Models\Generation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenerusExport;

class GeneratePdfController extends Controller
{
  public function index(Request $request)
  {
    // Ambil informasi user dan rolenya
    $user = Auth::user();
    // Gunakan pendekatan yang lebih umum untuk cek role
    $isAdminDesa = $user->roles->pluck('name')->contains('admindesa');
    $userVillageId = $user->village_id;

    // Buat query base yang akan digunakan untuk total dan pagination
    $query = Generation::with(['group', 'village', 'level', 'status']);

    // Filter untuk admin desa - hanya bisa melihat data desanya
    if ($isAdminDesa && $userVillageId) {
      $query->where('village_id', $userVillageId);
      // Force filter village_id untuk admin desa
      $request->merge(['village_id' => $userVillageId]);
    }

    // Hitung total generus sesuai role
    $totalQuery = clone $query;
    $totalGenerus = $totalQuery->count();

    // Buat query untuk filter yang akan digunakan
    $filteredQuery = clone $query;

    // Apply filters if they exist
    if ($request->village_id) {
      // Validasi untuk admin desa - pastikan hanya mengakses desanya
      if ($isAdminDesa && $request->village_id != $userVillageId) {
        return redirect()->route('generations.cetak-generus')
          ->with('error', 'Anda hanya dapat melihat data dari desa yang Anda kelola.');
      }

      $filteredQuery->where('village_id', $request->village_id);
    }

    if ($request->group_id) {
      $filteredQuery->where('group_id', $request->group_id);
    }

    // Hitung total yang terfilter terlebih dahulu
    $filteredGenerusCount = $filteredQuery->count();

    // Kemudian baru ambil data dengan pagination
    $generations = $filteredQuery->paginate(10)->appends($request->query());

    // Siapkan villages sesuai role
    if ($isAdminDesa) {
      // Admin desa hanya bisa melihat desanya
      $villages = Village::where('id', $userVillageId)->get();
    } else {
      // Admin daerah & superadmin bisa melihat semua desa
      $villages = Village::all();
    }

    // Get groups for selected village
    $groups = collect([]);
    if ($request->village_id) {
      $groups = Group::where('village_id', $request->village_id)->get();
    } elseif ($isAdminDesa && $userVillageId) {
      // Untuk admin desa tanpa request, load default groups dari desa mereka
      $groups = Group::where('village_id', $userVillageId)->get();
    }

    return view('generation.cetak-generus.index', [
      'title' => 'Cetak Data Generus',
      'generations' => $generations,
      'villages' => $villages,
      'groups' => $groups,
      'levels' => Level::all(),
      'statuses' => Status::select('status')->distinct()->get(),
      'totalGenerus' => $totalGenerus,
      'filteredGenerusCount' => $filteredGenerusCount,
      'isAdminDesa' => $isAdminDesa,
      'userVillageId' => $userVillageId,
    ]);
  }

  public function generatePDF(Request $request, PDF $pdf)
  {
    // Ambil informasi user dan rolenya
    $user = Auth::user();
    $isAdminDesa = $user->roles->pluck('name')->contains('admindesa');
    $userVillageId = $user->village_id;

    $query = Generation::with(['group', 'village', 'level', 'status']);

    // Filter untuk admin desa - hanya bisa mencetak data desanya
    if ($isAdminDesa && $userVillageId) {
      $query->where('village_id', $userVillageId);

      // Validasi untuk admin desa - pastikan hanya mengakses desanya
      if ($request->village_id && $request->village_id != $userVillageId) {
        return redirect()->route('generations.cetak-generus')
          ->with('error', 'Anda hanya dapat mencetak data dari desa yang Anda kelola.');
      }

      // Force village_id untuk admin desa
      $request->merge(['village_id' => $userVillageId]);
    }

    // Filter berdasarkan desa jika ada
    if ($request->village_id) {
      $query->where('village_id', $request->village_id);
    }

    // Filter berdasarkan kelompok jika ada
    if ($request->group_id) {
      $query->where('group_id', $request->group_id);
    }

    $generations = $query->get();

    // Get village and group info for the header
    $village = $request->village_id ? Village::find($request->village_id) : null;
    $group = $request->group_id ? Group::find($request->group_id) : null;

    // Urutan level yang diinginkan
    $desiredOrder = ['Caberawit', 'Pra Remaja', 'Remaja', 'Usman'];

    // Jika ada filter desa
    if ($village) {
      // Group generations by group first, then by level
      $groupedByVillage = collect([$village->id => $generations]);
    } else {
      // Group by village if no specific village selected
      $groupedByVillage = $generations->groupBy('village_id');
    }

    // Prepare data structure for PDF
    $organizedData = [];
    foreach ($groupedByVillage as $villageId => $villageGenerations) {
      $currentVillage = Village::find($villageId);
      $organizedData[$villageId] = [
        'village' => $currentVillage,
        'groups' => []
      ];

      // Group by group within village
      $groupedByGroup = $villageGenerations->groupBy('group_id');
      foreach ($groupedByGroup as $groupId => $groupGenerations) {
        $currentGroup = Group::find($groupId);

        // Group by level within group and sort according to desired order
        $groupedByLevel = $groupGenerations->groupBy('level.level')
          ->sortBy(function ($_, $level) use ($desiredOrder) {
            return array_search($level, $desiredOrder);
          });

        $organizedData[$villageId]['groups'][$groupId] = [
          'group' => $currentGroup,
          'levels' => $groupedByLevel
        ];
      }
    }

    $pdf = $pdf->loadView('generation.cetak-generus.pdf', [
      'organizedData' => $organizedData,
      'selectedVillage' => $village,
      'selectedGroup' => $group,
      'totalGenerus' => $generations->count()
    ]);

    $filename = "data-generus";
    if ($village) {
      $filename .= "-{$village->village}";
      if ($group) {
        $filename .= "-{$group->group}";
      }
    } else {
      $filename .= "-semua-desa";
    }
    $filename .= ".pdf";

    return $pdf->download($filename);
  }

  public function generateExcel(Request $request)
  {
    // Ambil informasi user dan rolenya
    $user = Auth::user();
    $isAdminDesa = $user->roles->pluck('name')->contains('admindesa');
    $userVillageId = $user->village_id;

    // Variabel untuk village_id dan group_id
    $village_id = $request->village_id;
    $group_id = $request->group_id;

    // Filter untuk admin desa - hanya bisa mencetak data desanya
    if ($isAdminDesa && $userVillageId) {
      // Validasi untuk admin desa - pastikan hanya mengakses desanya
      if ($village_id && $village_id != $userVillageId) {
        return redirect()->route('generations.cetak-generus')
          ->with('error', 'Anda hanya dapat mencetak data dari desa yang Anda kelola.');
      }

      // Force village_id untuk admin desa
      $village_id = $userVillageId;
    }

    $village = $village_id ? Village::find($village_id) : null;
    $group = $group_id ? Group::find($group_id) : null;

    $filename = "data-generus";
    if ($village) {
      $filename .= "-{$village->village}";
      if ($group) {
        $filename .= "-{$group->group}";
      }
    } else {
      $filename .= "-semua-desa";
    }
    $filename .= ".xlsx";

    // Pass user untuk filter di class export
    return Excel::download(new GenerusExport($village_id, $group_id, $user), $filename);
  }
}
