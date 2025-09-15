<?php

namespace App\Http\Controllers\Cai;

use App\Http\Controllers\Controller;
use App\Models\CaiActivity;
use App\Models\CaiAttendanceConfig;
use App\Models\CaiAttendanceSession;
use App\Models\CaiAttendance;
use App\Models\CaiParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CaiAttendanceExport;
use App\Exports\CaiDailyAttendanceExport;
use Carbon\Carbon;

class CaiAttendanceController extends Controller
{
  // Setup konfigurasi absensi
  public function setupConfig(Request $request, CaiActivity $caiActivity)
  {
    // Debug log untuk melihat data yang diterima
    \Log::info('Setup Config Request:', $request->all());

    // Validasi dasar
    $validated = $request->validate([
      'total_days' => 'required|integer|min:3|max:10',
      'activity_dates' => 'required|array',
      'activity_dates.*' => 'required|date', // Hapus validasi 'distinct' untuk debugging
      'sessions_per_day_config' => 'required|array',
      'sessions_per_day_config.*' => 'required|integer|min:1|max:7'
    ]);

    // Validasi manual untuk tanggal sequential
    $dates = $validated['activity_dates'];
    for ($i = 1; $i < count($dates); $i++) {
      if (strtotime($dates[$i]) < strtotime($dates[$i - 1])) {
        return back()->withErrors(['activity_dates' => 'Tanggal harus berurutan. Hari ' . ($i + 1) . ' tidak boleh lebih awal dari Hari ' . $i])->withInput();
      }
    }

    // Validasi jumlah array harus sama dengan total_days
    $totalDays = intval($validated['total_days']);
    $dateCount = count($validated['activity_dates']);
    $sessionCount = count($validated['sessions_per_day_config']);

    \Log::info("Total days: $totalDays, Date count: $dateCount, Session count: $sessionCount");

    if ($dateCount !== $totalDays || $sessionCount !== $totalDays) {
      return back()->with('error', 'Data tidak lengkap. Harap isi semua field. (Expected: ' . $totalDays . ', Got dates: ' . $dateCount . ', sessions: ' . $sessionCount . ')')->withInput();
    }

    DB::beginTransaction();
    try {
      // Hapus config lama jika ada
      $caiActivity->attendanceConfig()->delete();
      $caiActivity->attendanceSessions()->delete();

      // Hitung total sesi untuk backward compatibility
      $totalSessions = array_sum($validated['sessions_per_day_config']);
      $avgSessionsPerDay = round($totalSessions / $validated['total_days']);

      // Buat config baru
      $config = CaiAttendanceConfig::create([
        'cai_activity_id' => $caiActivity->id,
        'sessions_per_day' => $avgSessionsPerDay, // Untuk backward compatibility
        'sessions_per_day_config' => $validated['sessions_per_day_config'], // Config baru per hari
        'total_days' => $validated['total_days'],
        'activity_dates' => $validated['activity_dates']
      ]);

      // Generate sessions untuk setiap hari dengan jumlah sesi yang fleksibel
      foreach ($validated['activity_dates'] as $dayIndex => $date) {
        $dayNumber = $dayIndex + 1;
        $sessionsForThisDay = intval($validated['sessions_per_day_config'][$dayIndex]);

        \Log::info("Creating sessions for day $dayNumber: $sessionsForThisDay sessions on $date");

        for ($sessionNum = 1; $sessionNum <= $sessionsForThisDay; $sessionNum++) {
          CaiAttendanceSession::create([
            'cai_activity_id' => $caiActivity->id,
            'day_number' => $dayNumber,
            'date' => $date,
            'session_number' => $sessionNum,
            'session_name' => null, // Default null, akan ditampilkan sebagai "Sesi X"
            'status' => 'locked'
          ]);
        }
      }

      DB::commit();

      return redirect()->route('cai-attendance.dashboard', $caiActivity)
        ->with('success', 'Konfigurasi absensi berhasil dibuat');
    } catch (\Exception $e) {
      DB::rollback();
      \Log::error('Setup config error: ' . $e->getMessage());
      return back()->with('error', 'Gagal membuat konfigurasi: ' . $e->getMessage())->withInput();
    }
  }

  // Dashboard absensi
  public function dashboard(Request $request, CaiActivity $caiActivity)
  {
    $config = $caiActivity->attendanceConfig;

    // Check if reconfigure is requested
    if ($request->has('reconfigure') && $request->reconfigure == '1' && $config) {
      // Hapus konfigurasi lama dan data absensi
      DB::beginTransaction();
      try {
        // Hapus semua attendance records
        CaiAttendance::whereIn(
          'cai_attendance_session_id',
          $caiActivity->attendanceSessions->pluck('id')
        )->delete();

        // Hapus sessions
        $caiActivity->attendanceSessions()->delete();

        // Hapus config
        $config->delete();

        DB::commit();

        // Redirect ke halaman setup
        return redirect()->route('cai-attendance.dashboard', $caiActivity)
          ->with('info', 'Konfigurasi lama telah dihapus. Silakan buat konfigurasi baru.');
      } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Gagal menghapus konfigurasi: ' . $e->getMessage());
      }
    }

    if (!$config) {
      return view('cai.attendance.setup', ['activity' => $caiActivity]);
    }

    // Update status sessions berdasarkan tanggal
    $sessions = $caiActivity->attendanceSessions()
      ->orderBy('day_number')
      ->orderBy('session_number')
      ->get()
      ->each->updateStatusByDate();

    // Group by day
    $sessionsByDay = $sessions->groupBy('day_number');

    return view('cai.attendance.dashboard', [
      'activity' => $caiActivity,
      'config' => $config,
      'sessionsByDay' => $sessionsByDay
    ]);
  }

  // Halaman absensi per hari
  public function dailyAttendance(CaiActivity $caiActivity, $day)
  {
    $sessions = $caiActivity->attendanceSessions()
      ->where('day_number', $day)
      ->orderBy('session_number')
      ->get();

    if ($sessions->isEmpty()) {
      abort(404);
    }

    // Get attendance status untuk semua peserta
    $participants = $caiActivity->participants()->get();
    $attendanceData = [];

    foreach ($participants as $participant) {
      $attendanceData[$participant->id] = [
        'participant' => $participant,
        'sessions' => []
      ];

      foreach ($sessions as $session) {
        $attendance = CaiAttendance::where('cai_participant_id', $participant->id)
          ->where('cai_attendance_session_id', $session->id)
          ->first();

        $attendanceData[$participant->id]['sessions'][$session->id] = $attendance;
      }
    }

    return view('cai.attendance.daily', [
      'activity' => $caiActivity,
      'day' => $day,
      'date' => $sessions->first()->date,
      'sessions' => $sessions,
      'attendanceData' => $attendanceData
    ]);
  }

  // Toggle session status
  public function toggleSession(Request $request, CaiAttendanceSession $session)
  {
    if ($request->action === 'open') {
      $session->update(['status' => 'open']);
      $message = 'Sesi absensi dibuka';
    } elseif ($request->action === 'close') {
      $session->update(['status' => 'closed']);

      // Check if all sessions completed
      $session->activity->checkIfCompleted();

      $message = 'Sesi absensi ditutup';
    }

    return back()->with('success', $message);
  }

  // Form input absensi
  public function inputForm(CaiActivity $caiActivity, CaiAttendanceSession $session)
  {
    if ($session->status !== 'open') {
      return redirect()->route('cai-attendance.daily', [$caiActivity, $session->day_number])
        ->with('error', 'Sesi absensi tidak aktif');
    }

    return view('cai.attendance.input', [
      'activity' => $caiActivity,
      'session' => $session
    ]);
  }

  // Simpan absensi
  public function storeAttendance(Request $request, CaiAttendanceSession $session)
  {
    $validated = $request->validate([
      'participant_id' => 'required|exists:cai_participants,id',
      'status' => 'required|in:hadir,izin'
    ]);

    // Check if already attended
    $exists = CaiAttendance::where('cai_participant_id', $validated['participant_id'])
      ->where('cai_attendance_session_id', $session->id)
      ->exists();

    if ($exists) {
      return response()->json([
        'success' => false,
        'message' => 'Peserta sudah melakukan absensi'
      ]);
    }

    $attendance = CaiAttendance::create([
      'cai_participant_id' => $validated['participant_id'],
      'cai_attendance_session_id' => $session->id,
      'status' => $validated['status'],
      'attendance_time' => now()
    ]);

    $participant = CaiParticipant::find($validated['participant_id']);

    return response()->json([
      'success' => true,
      'message' => 'Absensi berhasil dicatat',
      'data' => [
        'participant' => $participant,
        'status' => $validated['status']
      ]
    ]);
  }
  // Method untuk update status absensi (khusus superadmin)
  // Update attendance (only for superadmin)
  public function updateAttendance(Request $request, CaiAttendance $attendance)
  {
    // Double check authorization
    if (!auth()->user()->hasRole('superadmin')) {
      return response()->json([
        'success' => false,
        'message' => 'Anda tidak memiliki akses untuk mengubah absensi'
      ], 403);
    }

    $validated = $request->validate([
      'status' => 'required|in:hadir,izin,tidak_hadir'
    ]);

    try {
      $attendance->update([
        'status' => $validated['status'],
        'attendance_time' => now() // Update waktu edit
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Status absensi berhasil diubah',
        'data' => [
          'status' => $validated['status'],
          'participant' => $attendance->participant
        ]
      ]);
    } catch (\Exception $e) {
      \Log::error('Update attendance error: ' . $e->getMessage());

      return response()->json([
        'success' => false,
        'message' => 'Gagal mengubah status absensi'
      ], 500);
    }
  }

  // Rename session
  public function renameSession(Request $request, CaiAttendanceSession $session)
  {
    $validated = $request->validate([
      'session_name' => 'required|string|max:255'
    ]);

    try {
      $session->update([
        'session_name' => $validated['session_name']
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Nama sesi berhasil diubah',
        'new_name' => $session->getDisplayName()
      ]);
    } catch (\Exception $e) {
      \Log::error('Rename session error: ' . $e->getMessage());

      return response()->json([
        'success' => false,
        'message' => 'Gagal mengubah nama sesi: ' . $e->getMessage()
      ], 500);
    }
  }

  // Export attendance
  public function exportDaily(Request $request, CaiActivity $caiActivity, $day)
  {
    $format = $request->get('format', 'pdf');

    // Get sessions for specific day
    $sessions = $caiActivity->attendanceSessions()
      ->where('day_number', $day)
      ->with(['attendances.participant'])
      ->orderBy('session_number')
      ->get();

    if ($sessions->isEmpty()) {
      return back()->with('error', 'Data tidak ditemukan untuk hari ini');
    }

    // Get all participants dengan attendance data
    $participants = $caiActivity->participants()
      ->with(['attendances' => function ($query) use ($sessions) {
        $query->whereIn('cai_attendance_session_id', $sessions->pluck('id'))
          ->orderBy('attendance_time', 'asc');
      }])
      ->get();

    // Organize attendance data
    $attendanceData = [];
    foreach ($participants as $participant) {
      // Cari waktu absen terawal untuk participant ini
      $earliestTime = null;
      $participantAttendances = [];

      foreach ($sessions as $session) {
        $attendance = $session->attendances->where('cai_participant_id', $participant->id)->first();
        $participantAttendances[$session->id] = $attendance;

        // Track waktu terawal
        if ($attendance && $attendance->attendance_time) {
          if (!$earliestTime || $attendance->attendance_time < $earliestTime) {
            $earliestTime = $attendance->attendance_time;
          }
        }
      }

      $attendanceData[$participant->id] = [
        'participant' => $participant,
        'sessions' => $participantAttendances,
        'earliest_time' => $earliestTime // Untuk sorting
      ];
    }

    // SORTING berdasarkan waktu terawal absen
    uasort($attendanceData, function ($a, $b) {
      // Jika kedua participant punya waktu absen
      if ($a['earliest_time'] && $b['earliest_time']) {
        return $a['earliest_time'] <=> $b['earliest_time'];
      }

      // Jika hanya A yang punya waktu absen, A lebih dulu
      if ($a['earliest_time'] && !$b['earliest_time']) {
        return -1;
      }

      // Jika hanya B yang punya waktu absen, B lebih dulu  
      if (!$a['earliest_time'] && $b['earliest_time']) {
        return 1;
      }

      // Jika kedua participant tidak punya waktu absen, urutkan berdasarkan nama
      return strcmp($a['participant']->name, $b['participant']->name);
    });

    $date = $sessions->first()->date;

    if ($format === 'pdf') {
      $pdf = app('dompdf.wrapper');
      $pdf->loadView('cai.attendance.export-daily-pdf', [
        'activity' => $caiActivity,
        'day' => $day,
        'date' => $date,
        'sessions' => $sessions,
        'attendanceData' => $attendanceData
      ]);
      $pdf->setPaper('A4', 'portrait');

      return $pdf->download('absensi-' . Str::slug($caiActivity->name) . '-hari-' . $day . '.pdf');
    } else {
      return Excel::download(
        new CaiDailyAttendanceExport($caiActivity, $day, $sessions, $attendanceData),
        'absensi-' . Str::slug($caiActivity->name) . '-hari-' . $day . '.xlsx'
      );
    }
  }

  public function exportAll(Request $request, CaiActivity $caiActivity)
  {
    $format = $request->get('format', 'pdf');
    $selectedDays = $request->get('days', '');

    // Parse selected days
    $daysArray = !empty($selectedDays) ? explode(',', $selectedDays) : [];

    // Build query for sessions
    $sessionsQuery = $caiActivity->attendanceSessions()
      ->with(['attendances.participant'])
      ->orderBy('day_number')
      ->orderBy('session_number');

    // Filter by selected days if specified
    if (!empty($daysArray)) {
      $sessionsQuery->whereIn('day_number', $daysArray);
    }

    $sessions = $sessionsQuery->get();

    if ($sessions->isEmpty()) {
      return back()->with('error', 'Tidak ada data absensi untuk hari yang dipilih');
    }

    // Get all participants dengan attendance data
    $participants = $caiActivity->participants()
      ->with(['attendances' => function ($query) use ($sessions) {
        $query->whereIn('cai_attendance_session_id', $sessions->pluck('id'))
          ->orderBy('attendance_time', 'asc');
      }])
      ->get();

    // Organize attendance matrix
    $attendanceMatrix = [];
    foreach ($participants as $participant) {
      // Cari waktu absen terawal untuk participant ini (dari semua hari yang dipilih)
      $earliestTime = null;
      $participantAttendances = [];

      foreach ($sessions as $session) {
        $attendance = $session->attendances->where('cai_participant_id', $participant->id)->first();
        $participantAttendances[$session->id] = $attendance;

        // Track waktu terawal
        if ($attendance && $attendance->attendance_time) {
          if (!$earliestTime || $attendance->attendance_time < $earliestTime) {
            $earliestTime = $attendance->attendance_time;
          }
        }
      }

      $attendanceMatrix[$participant->id] = [
        'participant' => $participant,
        'attendance' => $participantAttendances,
        'earliest_time' => $earliestTime // Untuk sorting
      ];
    }

    // SORTING berdasarkan waktu terawal absen
    uasort($attendanceMatrix, function ($a, $b) {
      // Jika kedua participant punya waktu absen
      if ($a['earliest_time'] && $b['earliest_time']) {
        return $a['earliest_time'] <=> $b['earliest_time'];
      }

      // Jika hanya A yang punya waktu absen, A lebih dulu
      if ($a['earliest_time'] && !$b['earliest_time']) {
        return -1;
      }

      // Jika hanya B yang punya waktu absen, B lebih dulu  
      if (!$a['earliest_time'] && $b['earliest_time']) {
        return 1;
      }

      // Jika kedua participant tidak punya waktu absen, urutkan berdasarkan nama
      return strcmp($a['participant']->name, $b['participant']->name);
    });

    // Group sessions by day
    $sessionsByDay = $sessions->groupBy('day_number');

    // Create filename suffix based on selected days
    $filenameSuffix = 'all';
    if (!empty($daysArray) && count($daysArray) < $caiActivity->attendanceConfig->total_days) {
      $filenameSuffix = 'hari-' . implode('-', $daysArray);
    }

    if ($format === 'pdf') {
      $pdf = app('dompdf.wrapper');
      $pdf->loadView('cai.attendance.export-all-pdf', [
        'activity' => $caiActivity,
        'sessionsByDay' => $sessionsByDay,
        'attendanceMatrix' => $attendanceMatrix,
        'config' => $caiActivity->attendanceConfig,
        'selectedDays' => $daysArray // Pass selected days to view
      ]);
      $pdf->setPaper('A4', 'landscape');

      return $pdf->download('absensi-' . Str::slug($caiActivity->name) . '-' . $filenameSuffix . '.pdf');
    } else {
      return Excel::download(
        new CaiAttendanceExport($caiActivity, $sessionsByDay, $attendanceMatrix),
        'absensi-' . Str::slug($caiActivity->name) . '-' . $filenameSuffix . '.xlsx'
      );
    }
  }
}
