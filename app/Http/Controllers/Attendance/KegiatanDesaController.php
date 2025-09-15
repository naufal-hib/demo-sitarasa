<?php

namespace App\Http\Controllers\Attendance;

use App\Models\Village;
use App\Models\Attendance;
use Illuminate\Support\Str;
use App\Models\ActivityType;
use Illuminate\Http\Request;
use App\Models\AttendanceSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class KegiatanDesaController extends Controller
{
  use AuthorizesRequests;

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $currentVillageId = Auth::user()->village_id;
    $villageName = Village::where('id', $currentVillageId)->value('village');

    $kegiatanDesa = ActivityType::where('level', 'desa')->where('village_id', $currentVillageId)->get();
    return view('attendance.kegiatan-desa.index', [
      'kegiatanDesa' => $kegiatanDesa,
      'villageName' => $villageName,
      'title' => 'Desa',
    ]);
  }

  public function history()
  {
    $currentVillageId = Auth::user()->village_id;
    $villageName = Village::where('id', $currentVillageId)->value('village');

    $sessions = AttendanceSession::with(['activityType' => function ($query) use ($currentVillageId) {
      $query->where('village_id', $currentVillageId)
        ->whereNull('group_id');  // Menambahkan kondisi untuk activity_type.group_id
    }])
      ->whereHas('activityType', function ($query) use ($currentVillageId) {
        $query->where('village_id', $currentVillageId)
          ->whereNull('group_id');  // Menambahkan kondisi yang sama di whereHas
      })
      ->orderBy('start_time', 'desc')
      ->paginate(10);

    return view('attendance.kegiatan-desa.history', compact('sessions', 'villageName'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('attendance.kegiatan-desa.create', [
      'title' => 'Keg Desa',
      'villages' => Village::all(),
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $validatedData = $request->validate([
      'name' => 'required|string|max:255',
      'level' => 'required|in:desa',
      'village_id' => 'required|exists:villages,id',
    ]);
    $activity = ActivityType::create($validatedData);

    if ($activity) {
      return redirect()->route('kegiatan-desa.index')->with('success', 'Data kegiatan desa berhasil ditambahkan.');
    } else {
      return redirect()->route('kegiatan-desa.index')->with('error', 'Data kegiatan desa gagal ditambahkan.');
    }
  }

  /**
   * Display the specified resource.
   */
  public function show($id)
  {
    // Dapatkan session dengan eager loading untuk activityType
    $session = AttendanceSession::with('activityType')->findOrFail($id);

    // Dapatkan data kehadiran dengan eager loading untuk generation dan relasinya
    $attendanceData = Attendance::with(['generation' => function ($query) {
      $query->with(['group']); // Eager load group data
    }])
      ->where('session_id', $id)
      ->get();

    // Hitung statistik kehadiran
    $statistics = [
      'hadir' => $attendanceData->where('status', 'hadir')->count(),
      'izin' => $attendanceData->where('status', 'izin')->count(),
      'alfa' => $attendanceData->where('status', 'alfa')->count(),
      'total' => $attendanceData->count()
    ];

    // Kelompokkan data berdasarkan group (jika diperlukan)
    $groupedAttendances = $attendanceData->groupBy('generation.group.name');

    return view('attendance.kegiatan-desa.show', [
      'session' => $session,
      'attendances' => $attendanceData,
      'groupedAttendances' => $groupedAttendances,
      'statistics' => $statistics,
      'title' => 'Detail Kehadiran ' . $session->activityType->name
    ]);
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
  public function destroy($id)
  {
    // Find the activity type
    $activityType = ActivityType::findOrFail($id);

    // Start a database transaction
    DB::beginTransaction();

    try {
      // Delete all associated attendance sessions and their details
      AttendanceSession::where('activity_type_id', $id)->delete();

      // Delete the activity type
      $activityType->delete();

      // Commit the transaction
      DB::commit();

      // Redirect back with success message
      return redirect('/attendance/kegiatan-desa')
        ->with('success', 'Kegiatan berhasil dihapus beserta seluruh riwayat absensi.');
    } catch (\Exception $e) {
      // Rollback the transaction in case of error
      DB::rollBack();

      // Redirect back with error message
      return redirect()->back()
        ->with('error', 'Terjadi kesalahan saat menghapus kegiatan: ' . $e->getMessage());
    }
  }

  public function destroySession($id): JsonResponse
  {
    try {
      $session = AttendanceSession::findOrFail($id);

      // Validate user's village
      if ($session->activityType->village_id !== Auth::user()->village_id) {
        return response()->json([
          'success' => false,
          'message' => 'Anda tidak memiliki izin menghapus kegiatan ini.'
        ], 403);
      }

      // Dynamically detect the correct column name
      $sessionColumnName = $this->detectSessionColumnName('attendances');

      // Use a database transaction for safety
      DB::transaction(function () use ($session, $sessionColumnName) {
        // Delete all related attendances first
        DB::table('attendances')->where($sessionColumnName, $session->id)->delete();

        // Then delete the session
        $session->delete();
      });

      return response()->json([
        'success' => true,
        'message' => 'Kegiatan berhasil dihapus.'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal menghapus kegiatan: ' . $e->getMessage()
      ], 500);
    }
  }

  private function detectSessionColumnName(string $table): string
  {
    $possibleColumnNames = [
      'attendance_session_id',
      'session_id',
      'activity_session_id',
      'kegiatan_session_id'
    ];

    foreach ($possibleColumnNames as $columnName) {
      if (Schema::hasColumn($table, $columnName)) {
        return $columnName;
      }
    }

    throw new \Exception("No suitable session column found in {$table} table");
  }

  public function downloadPDF(AttendanceSession $session)
  {
    $activityType = $session->activityType;
    $villageName = $activityType->village->village ?? 'Desa Tidak Diketahui';

    $attendanceData = Attendance::with(['generation.group', 'generation.level'])
      ->where('session_id', $session->id)
      ->get()
      ->groupBy('generation.group.group');

    $groupData = [];
    $totalHadirMale = 0;
    $totalHadirFemale = 0;
    $totalIzinMale = 0;
    $totalIzinFemale = 0;

    foreach ($attendanceData as $groupName => $attendances) {
      // Hitung berdasarkan status dan gender
      $hadir = $attendances->where('status', 'hadir');
      $izin = $attendances->where('status', 'izin');

      // Peserta Hadir
      $hadirMale = $hadir->filter(fn($item) => $item->generation->gender === 'L')
        ->map(fn($att) => [
          'name' => $att->generation->name,
          'level' => optional($att->generation->level)->level ?? '-',
          'gender' => 'L'
        ])->values()->toArray();

      $hadirFemale = $hadir->filter(fn($item) => $item->generation->gender === 'P')
        ->map(fn($att) => [
          'name' => $att->generation->name,
          'level' => optional($att->generation->level)->level ?? '-',
          'gender' => 'P'
        ])->values()->toArray();

      // Peserta Izin
      $izinList = $izin->map(fn($att) => [
        'name' => $att->generation->name,
        'level' => optional($att->generation->level)->level ?? '-',
        'gender' => $att->generation->gender === 'L' ? 'L' : 'P'
      ])->values()->toArray();

      $groupData[] = [
        'group_name' => $groupName ?? 'Tanpa Kelompok',
        'hadir_male' => count($hadirMale),
        'hadir_female' => count($hadirFemale),
        'total_izin' => count($izinList),
        'hadir_male_list' => $hadirMale,
        'hadir_female_list' => $hadirFemale,
        'izin_list' => $izinList
      ];

      // Akumulasi total
      $totalHadirMale += count($hadirMale);
      $totalHadirFemale += count($hadirFemale);
      $totalIzinMale += count(array_filter($izinList, fn($item) => $item['gender'] === 'L'));
      $totalIzinFemale += count(array_filter($izinList, fn($item) => $item['gender'] === 'P'));
    }

    $data = [
      'activityName' => $activityType->name,
      'sessionDate' => $session->start_time->format('d F Y'),
      'villageName' => $villageName,
      'groupData' => $groupData,
      'total_hadir_male' => $totalHadirMale,
      'total_hadir_female' => $totalHadirFemale,
      'total_izin' => $totalIzinMale + $totalIzinFemale,
      'total_izin_male' => $totalIzinMale,
      'total_izin_female' => $totalIzinFemale
    ];

    $pdf = app('dompdf.wrapper');
    $pdf->loadView('attendance.kegiatan-desa.attendance-report', $data);
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download('absensi-' . Str::slug($activityType->name) . '-' . $session->start_time->format('Y-m-d') . '.pdf');
  }

  // AttendanceController.php
  private function processAttendanceByGroup($attendances)
  {
    $groupData = [];

    // Group attendances by group
    $groupedAttendances = $attendances->groupBy(function ($item) {
      return $item->generation->group->group;
    });

    foreach ($groupedAttendances as $groupName => $groupAttendances) {
      $maleCount = $groupAttendances->filter(function ($item) {
        return $item->generation->gender === 'L';
      })->count();

      $femaleCount = $groupAttendances->filter(function ($item) {
        return $item->generation->gender === 'P';
      })->count();

      $groupData[] = [
        'group' => $groupName,
        'male' => $maleCount,
        'female' => $femaleCount,
        'total' => $maleCount + $femaleCount
      ];
    }

    return $groupData;
  }

  public function previewAttendance(AttendanceSession $session)
  {
    $activityType = $session->activityType;

    $attendanceData = Attendance::with(['generation.group'])
      ->where('session_id', $session->id)
      ->get()
      ->groupBy('status');

    $presentGroupData = [];
    $permittedGroupData = [];

    if (isset($attendanceData['hadir'])) {
      $presentGroupData = $this->processAttendanceByGroup($attendanceData['hadir']);
    }

    if (isset($attendanceData['izin'])) {
      $permittedGroupData = $this->processAttendanceByGroup($attendanceData['izin']);
    }

    $data = [
      'activityName' => $activityType->name,
      'sessionDate' => $session->start_time->format('d F Y'),
      'presentGroupData' => $presentGroupData,
      'permittedGroupData' => $permittedGroupData,
      'session' => $session
    ];

    return response()->json($data);
  }
}
