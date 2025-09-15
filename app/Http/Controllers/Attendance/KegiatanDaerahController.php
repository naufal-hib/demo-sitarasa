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

class KegiatanDaerahController extends Controller
{
  use AuthorizesRequests;

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $kegiatanDaerah = ActivityType::where('level', 'daerah')->get();
    return view('attendance.kegiatan-daerah.index', [
      'kegiatanDaerah' => $kegiatanDaerah,
      'title' => 'Kegiatan Khusus Daerah',
    ]);
  }

  public function history()
  {
    $sessions = AttendanceSession::with(['activityType' => function ($query) {
      $query->whereNull('village_id')
        ->whereNull('group_id');
    }])
      ->whereHas('activityType', function ($query) {
        $query->whereNull('village_id')
          ->whereNull('group_id');
      })
      ->orderBy('start_time', 'desc')
      ->paginate(10);

    return view('attendance.kegiatan-daerah.history', compact('sessions'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('attendance.kegiatan-daerah.create', [
      'title' => 'Buat Kegiatan Khusus Daerah',
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $validatedData = $request->validate([
      'name' => 'required|string|max:255',
      'level' => 'required|in:daerah',
    ]);
    $activity = ActivityType::create($validatedData);

    if ($activity) {
      return redirect()->route('kegiatan-daerah.index')->with('success', 'Data kegiatan daerah berhasil ditambahkan.');
    } else {
      return redirect()->route('kegiatan-daerah.index')->with('error', 'Data kegiatan daerah gagal ditambahkan.');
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

    return view('attendance.kegiatan-daerah.show', [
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
      return redirect('/attendance/kegiatan-daerah')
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

    $attendanceData = Attendance::with(['generation.village', 'generation.group', 'generation.level'])
      ->where('session_id', $session->id)
      ->get()
      ->groupBy([
        function ($item) {
          return $item->generation->village->village;
        },
        function ($item) {
          return optional($item->generation->group)->group ?? 'Tanpa Kelompok';
        }
      ]);

    $villageData = [];
    $totalHadirMale = 0;
    $totalHadirFemale = 0;
    $totalIzinMale = 0;
    $totalIzinFemale = 0;

    foreach ($attendanceData as $villageName => $groups) {
      $villageHadirMale = 0;
      $villageHadirFemale = 0;
      $villageIzinMale = 0;
      $villageIzinFemale = 0;
      $groupDetails = [];

      foreach ($groups as $groupName => $attendances) {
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
        $izinMale = $izin->filter(fn($item) => $item->generation->gender === 'L')
          ->map(fn($att) => [
            'name' => $att->generation->name,
            'level' => optional($att->generation->level)->level ?? '-',
            'gender' => 'L'
          ])->values()->toArray();

        $izinFemale = $izin->filter(fn($item) => $item->generation->gender === 'P')
          ->map(fn($att) => [
            'name' => $att->generation->name,
            'level' => optional($att->generation->level)->level ?? '-',
            'gender' => 'P'
          ])->values()->toArray();

        // Di dalam loop groups
        $groupDetails[] = [
          'group_name' => $groupName,
          'hadir_male' => count($hadirMale),
          'hadir_female' => count($hadirFemale),
          'total_izin' => count($izinMale) + count($izinFemale), // Total izin tanpa gender
          'hadir_male_list' => $hadirMale,
          'hadir_female_list' => $hadirFemale,
          'izin_list' => array_merge($izinMale, $izinFemale) // Gabungkan list izin
        ];

        // Akumulasi total desa
        $villageHadirMale += count($hadirMale);
        $villageHadirFemale += count($hadirFemale);
        $villageIzinMale += count($izinMale);
        $villageIzinFemale += count($izinFemale);
      }

      $villageData[] = [
        'village' => $villageName,
        'hadir_male' => $villageHadirMale,
        'hadir_female' => $villageHadirFemale,
        'izin_male' => $villageIzinMale,
        'izin_female' => $villageIzinFemale,
        'groups' => $groupDetails
      ];

      // Total keseluruhan
      $totalHadirMale += $villageHadirMale;
      $totalHadirFemale += $villageHadirFemale;
      $totalIzinMale += $villageIzinMale;
      $totalIzinFemale += $villageIzinFemale;
    }

    $data = [
      'activityName' => $activityType->name,
      'sessionDate' => $session->start_time->format('d F Y'),
      'villageData' => $villageData,
      'total_hadir_male' => $totalHadirMale,
      'total_hadir_female' => $totalHadirFemale,
      'total_izin_male' => $totalIzinMale,
      'total_izin_female' => $totalIzinFemale,
      'grand_total' => $totalHadirMale + $totalHadirFemale + $totalIzinMale + $totalIzinFemale
    ];

    $pdf = app('dompdf.wrapper');
    $pdf->loadView('attendance.kegiatan-daerah.attendance-report', $data);
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download('absensi-' . Str::slug($activityType->name) . '-' . $session->start_time->format('Y-m-d') . '.pdf');
  }

  // AttendanceController.php
  public function previewAttendance(AttendanceSession $session)
  {
    $activityType = $session->activityType;

    $attendanceData = Attendance::with(['generation.village'])
      ->where('session_id', $session->id)
      ->get()
      ->groupBy(function ($item) {
        return $item->generation->village->village;
      });

    $villageData = [];

    foreach ($attendanceData as $villageName => $attendances) {
      $maleCount = $attendances->filter(function ($item) {
        return $item->generation->gender === 'L';
      })->count();

      $femaleCount = $attendances->filter(function ($item) {
        return $item->generation->gender === 'P';
      })->count();

      $villageData[] = [
        'village' => $villageName,
        'male' => $maleCount,
        'female' => $femaleCount,
        'total' => $maleCount + $femaleCount
      ];
    }

    $data = [
      'activityName' => $activityType->name,
      'sessionDate' => $session->start_time->format('d F Y'),
      'villageData' => $villageData,
      'session' => $session
    ];

    return response()->json($data);
  }
}
