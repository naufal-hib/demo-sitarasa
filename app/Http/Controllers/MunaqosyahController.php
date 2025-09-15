<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\MunaqosyahSession;
use App\Models\MunaqosyahResult;
use App\Models\KurikulumTarget;
use App\Models\KurikulumProgress;
use App\Models\Village;
use App\Models\Group;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MunaqosyahController extends Controller
{
  /**
   * Halaman utama munaqosyah - menampilkan list hasil munaqosyah
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();

    // ENHANCEMENT: Handle historical data dengan session_id parameter
    $requestedSessionId = $request->get('session_id');

    if ($requestedSessionId) {
      // Jika ada session_id, ambil session tersebut (bisa historical)
      $currentSession = MunaqosyahSession::find($requestedSessionId);

      if (!$currentSession) {
        return redirect()->route('kurikulum.munaqosyah.index')
          ->with('error', 'Session tidak ditemukan');
      }

      $selectedSemester = $currentSession->semester;
      $selectedTahunAjaran = $currentSession->tahun_ajaran;
      $isHistorical = ($currentSession->status === 'ended' && $selectedTahunAjaran !== $currentTahunAjaran);
    } else {
      // EXISTING: Ambil active sessions untuk current tahun ajaran
      $activeSessions = MunaqosyahSession::active()
        ->byTahunAjaran($currentTahunAjaran)
        ->orderBy('semester')
        ->get();

      // Default semester (ambil yang pertama aktif atau 1)
      $selectedSemester = $request->get('semester', $activeSessions->first()?->semester ?? '1');

      // Get current session untuk semester yang dipilih
      $currentSession = MunaqosyahSession::getActiveSession($selectedSemester, $currentTahunAjaran);
      $selectedTahunAjaran = $currentTahunAjaran;
      $isHistorical = false;
    }

    // ENHANCEMENT: Ambil semua available sessions untuk dropdown
    $availableSessions = MunaqosyahSession::with(['results' => function ($query) {
      $query->select('munaqosyah_session_id', DB::raw('count(*) as participant_count'))
        ->groupBy('munaqosyah_session_id');
    }])
      ->orderBy('tahun_ajaran', 'desc')
      ->orderBy('semester')
      ->get()
      ->map(function ($session) {
        $participantCount = MunaqosyahResult::where('munaqosyah_session_id', $session->id)->count();
        return [
          'id' => $session->id,
          'semester' => $session->semester,
          'tahun_ajaran' => $session->tahun_ajaran,
          'status' => $session->status,
          'start_date' => $session->start_date,
          'end_date' => $session->end_date,
          'participant_count' => $participantCount,
          'display_name' => "Semester {$session->semester} - {$session->tahun_ajaran} ({$session->status}) - {$participantCount} peserta"
        ];
      });

    // Base query untuk results
    $query = MunaqosyahResult::with(['generation.village', 'generation.group', 'generation.level'])
      ->completed();

    // Filter berdasarkan session
    if ($currentSession) {
      $query->bySession($currentSession->id);
    } else {
      // Jika tidak ada session aktif, kosongkan hasil
      $query->where('id', -1);
    }

    // Filter berdasarkan role user (EXISTING - TETAP ADA)
    $allowedVillageIds = [];
    $allowedGroupIds = [];
    $filterLocks = [
      'locked_village_id' => null,
      'locked_group_id' => null
    ];

    if ($user->hasRole('adminkelompok')) {
      $allowedGroupIds = [$user->group_id];
      $allowedVillageIds = [$user->village_id];
      $query->byGroup($user->group_id);
      $filterLocks['locked_village_id'] = $user->village_id;
      $filterLocks['locked_group_id'] = $user->group_id;
    } elseif ($user->hasRole('admindesa')) {
      $allowedVillageIds = [$user->village_id];
      $allowedGroupIds = Group::where('village_id', $user->village_id)->pluck('id')->toArray();
      $query->byVillage($user->village_id);
      $filterLocks['locked_village_id'] = $user->village_id;
    } elseif ($user->hasRole('admindaerah')) {
      $allowedVillageIds = Village::pluck('id')->toArray();
      $allowedGroupIds = Group::pluck('id')->toArray();
    } elseif ($user->hasRole('superadmin')) {
      $allowedVillageIds = Village::pluck('id')->toArray();
      $allowedGroupIds = Group::pluck('id')->toArray();
    }

    // Apply search filter (EXISTING - TETAP ADA)
    if ($request->filled('search')) {
      $query->search($request->search);
    }

    // Apply other filters (EXISTING - TETAP ADA)
    if ($request->filled('village_id')) {
      $query->byVillage($request->village_id);
    }

    if ($request->filled('group_id')) {
      $query->byGroup($request->group_id);
    }

    if ($request->filled('level_id')) {
      $query->byLevel($request->level_id);
    }

    $results = $query->orderBy('average_score', 'desc')->get();

    // Data untuk filter dropdown (EXISTING - TETAP ADA)
    $villages = Village::whereIn('id', $allowedVillageIds)->orderBy('village')->get();
    $groups = Group::whereIn('id', $allowedGroupIds)->orderBy('group')->get();
    $levels = Level::orderBy('level')->get();

    // Check permission untuk manage session
    $canManage = $user->hasRole(['superadmin', 'admindaerah']);

    return view('kurikulum.munaqosyah.index', compact(
      'results',
      'currentSession',
      'selectedSemester',
      'selectedTahunAjaran',  // ENHANCEMENT: Tambah variable ini
      'availableSessions',    // ENHANCEMENT: Tambah variable ini  
      'isHistorical',         // ENHANCEMENT: Tambah variable ini
      'villages',
      'groups',
      'levels',
      'canManage',
      'filterLocks'
    ));
  }

  /**
   * Halaman manajemen session (hanya untuk superadmin/admin daerah)
   */
  public function manageSession(Request $request)
  {
    $user = Auth::user();

    if (!$user->hasRole(['superadmin', 'admindaerah'])) {
      abort(403, 'Akses ditolak');
    }

    $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();

    // ENHANCEMENT: Ambil semua session dan group by tahun ajaran
    $allSessions = MunaqosyahSession::orderBy('tahun_ajaran', 'desc')
      ->orderBy('semester')
      ->get()
      ->groupBy('tahun_ajaran');

    // ENHANCEMENT: Struktur data untuk tampilan dengan kategori
    $sessionsGrouped = $allSessions->map(function ($sessions, $tahunAjaran) use ($currentTahunAjaran) {
      $currentYear = Carbon::now()->year;
      $tahunAjaranYear = (int) substr($tahunAjaran, 0, 4);

      // Tentukan kategori berdasarkan tahun ajaran
      $category = 'historical';
      if ($tahunAjaran === $currentTahunAjaran) {
        $category = 'current';
      } elseif ($tahunAjaranYear >= ($currentYear - 1)) {
        $category = 'previous';
      }

      // Hitung total peserta per tahun ajaran
      $totalParticipants = 0;
      foreach ($sessions as $session) {
        $totalParticipants += MunaqosyahResult::where('munaqosyah_session_id', $session->id)->count();
      }

      return [
        'tahun_ajaran' => $tahunAjaran,
        'category' => $category,
        'sessions' => $sessions->keyBy('semester'), // Key by semester untuk akses mudah
        'total_participants' => $totalParticipants,
        'is_current' => $tahunAjaran === $currentTahunAjaran
      ];
    });

    // ENHANCEMENT: Pisahkan berdasarkan kategori untuk tampilan
    $currentYearSessions = $sessionsGrouped->where('category', 'current')->first();
    $previousYearSessions = $sessionsGrouped->where('category', 'previous')->values();
    $historicalYearSessions = $sessionsGrouped->where('category', 'historical')->values();

    return view('kurikulum.munaqosyah.manage-session', compact(
      'currentTahunAjaran',
      'currentYearSessions',
      'previousYearSessions',
      'historicalYearSessions'
    ));
  }

  /**
   * Mulai session munaqosyah
   */
  public function startSession(Request $request)
  {
    $request->validate([
      'semester' => 'required|in:1,2',
      'tahun_ajaran' => 'required|string',
      'end_date' => 'required|date|after:now',
      'description' => 'nullable|string|max:500'
    ]);

    try {
      // Check apakah sudah ada session aktif untuk semester ini
      $existingSession = MunaqosyahSession::where('semester', $request->semester)
        ->where('tahun_ajaran', $request->tahun_ajaran)
        ->whereIn('status', ['active', 'draft'])
        ->first();

      if ($existingSession) {
        return response()->json([
          'success' => false,
          'message' => "Session untuk Semester {$request->semester} tahun ajaran {$request->tahun_ajaran} sudah ada"
        ], 422);
      }

      $session = MunaqosyahSession::create([
        'semester' => $request->semester,
        'tahun_ajaran' => $request->tahun_ajaran,
        'start_date' => now(),
        'end_date' => Carbon::parse($request->end_date),
        'status' => 'active',
        'created_by' => Auth::id(),
        'description' => $request->description
      ]);

      return response()->json([
        'success' => true,
        'message' => "Session Munaqosyah Semester {$request->semester} berhasil dimulai",
        'session' => $session
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memulai session: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update batas waktu session
   */
  public function updateSession(Request $request, MunaqosyahSession $session)
  {
    $request->validate([
      'end_date' => 'required|date|after:now',
      'description' => 'nullable|string|max:500'
    ]);

    try {
      $session->update([
        'end_date' => Carbon::parse($request->end_date),
        'description' => $request->description
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Batas waktu munaqosyah berhasil diperbarui'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Akhiri session munaqosyah
   */
  public function endSession(MunaqosyahSession $session)
  {
    try {
      $session->update(['status' => 'ended']);

      return response()->json([
        'success' => true,
        'message' => 'Session munaqosyah berhasil diakhiri'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal mengakhiri session: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Halaman konfirmasi mulai munaqosyah
   */
  public function startMunaqosyah(Request $request, Generation $generation)
  {
    $semester = $request->get('semester');
    $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();

    // Check apakah ada session aktif untuk semester ini
    $activeSession = MunaqosyahSession::getActiveSession($semester, $currentTahunAjaran);

    if (!$activeSession) {
      return redirect()->back()->with('error', 'Session munaqosyah untuk semester ini belum dimulai');
    }

    // Check apakah generus sudah pernah dinilai di session ini
    $existingResult = MunaqosyahResult::where('munaqosyah_session_id', $activeSession->id)
      ->where('generation_id', $generation->id)
      ->first();

    if ($existingResult) {
      return redirect()->back()->with('error', 'Generus ini sudah pernah dinilai pada session munaqosyah ini');
    }

    $generation->load(['village', 'group', 'level', 'status']);
    $status = $generation->status->status ?? '';
    $ketStatus = $generation->status->ket_status ?? '';

    // Validasi 1: Status "Mondok" - TIDAK BISA MUNAQOSYAH
    if ($status === 'Mondok') {
      $mondokType = $ketStatus;
      return redirect()->back()->with(
        'error',
        "Generus ini sedang Mondok ({$mondokType}), tidak dapat dilakukan munaqosyah. " .
          "Jika status mondok sudah selesai, silakan minta pengajuan edit data generus terlebih dahulu."
      );
    }

    // Validasi 2: Status "SLB" - TIDAK BISA MUNAQOSYAH
    if ($ketStatus === 'SLB') {
      return redirect()->back()->with(
        'error',
        'Generus yang bersekolah di SLB tidak perlu di munaqosyah.'
      );
    }

    // Validasi 3: Status "Pendidikan" (Akmil, Akpol) - TIDAK BISA MUNAQOSYAH
    if ($status === 'Pendidikan' && in_array($ketStatus, ['Akmil', 'Akpol'])) {
      return redirect()->back()->with(
        'error',
        "Generus ini sedang melaksanakan Pendidikan ({$ketStatus}), tidak dapat dilakukan munaqosyah. " .
          "Jika pendidikan sudah selesai, silakan minta pengajuan edit data generus terlebih dahulu."
      );
    }

    // EXISTING CODE - TIDAK BERUBAH
    $currentClass = $generation->getCurrentClass();

    return view('kurikulum.munaqosyah.start', compact(
      'generation',
      'activeSession',
      'currentClass',
      'semester'
    ));
  }

  /**
   * Halaman konfirmasi materi yang akan diujikan
   */
  public function confirmMaterial(Request $request, Generation $generation)
  {
    $sessionId = $request->get('session_id');

    if (!$sessionId) {
      return redirect()->back()->with('error', 'Session ID diperlukan');
    }

    $session = MunaqosyahSession::findOrFail($sessionId);
    $generation->load(['village', 'group', 'level', 'status']);

    $status = $generation->status->status ?? '';
    $ketStatus = $generation->status->ket_status ?? '';

    // Re-validasi status yang tidak bisa munaqosyah
    if ($status === 'Mondok') {
      return redirect()->route('kurikulum.munaqosyah.start', $generation)
        ->with('error', "Generus ini sedang Mondok ({$ketStatus}), tidak dapat dilakukan munaqosyah.");
    }

    if ($ketStatus === 'SLB') {
      return redirect()->route('kurikulum.munaqosyah.start', $generation)
        ->with('error', 'Generus yang bersekolah di SLB tidak perlu di munaqosyah.');
    }

    if ($status === 'Pendidikan' && in_array($ketStatus, ['Akmil', 'Akpol'])) {
      return redirect()->route('kurikulum.munaqosyah.start', $generation)
        ->with('error', "Generus ini sedang melaksanakan Pendidikan ({$ketStatus}), tidak dapat dilakukan munaqosyah.");
    }

    // Get expected class untuk generus ini
    $expectedClass = $generation->getExpectedClass();

    // ========================================
    // PERBAIKAN: ERROR MESSAGE YANG LEBIH SPESIFIK
    // ========================================

    // Pastikan generus sudah punya data yang lengkap untuk menentukan materi
    if (!$expectedClass) {
      // Cek alasan spesifik kenapa expectedClass null
      if ($generation->needsCurrentClass() && !$generation->current_class) {
        return redirect()
          ->route('kurikulum.munaqosyah.start', $generation)
          ->with('error', 'Data kelas current generus belum lengkap. Silakan isi current class terlebih dahulu.');
      } else {
        return redirect()
          ->route('kurikulum.munaqosyah.start', $generation)
          ->with('error', 'Data generus belum lengkap untuk menentukan materi yang seharusnya. Silakan lengkapi data terlebih dahulu.');
      }
    }

    // EXISTING CODE - TIDAK BERUBAH
    return view('kurikulum.munaqosyah.confirm-material', compact(
      'generation',
      'session',
      'expectedClass'
    ));
  }

  /**
   * PERBAIKAN: Method selectMaterial() - Handle pilihan TIDAK dari confirm-material
   */
  public function selectMaterial(Request $request, Generation $generation)
  {
    $sessionId = $request->get('session_id');

    if (!$sessionId) {
      return redirect()->back()->with('error', 'Session ID diperlukan');
    }

    $session = MunaqosyahSession::findOrFail($sessionId);
    $generation->load(['village', 'group', 'level', 'status']);

    $expectedClass = $generation->getExpectedClass();

    // PERBAIKAN: Update array class levels dengan format yang benar
    $classLevels = [
      'CABERAWIT_A' => 'Caberawit A (PAUD & TK)',
      'CABERAWIT_B' => 'Caberawit B (1 SD - 2 SD)',
      'CABERAWIT_C' => 'Caberawit C (3 SD - 4 SD)',
      'CABERAWIT_D' => 'Caberawit D (5 SD - 6 SD)',
      'PRAREMAJA_1' => 'Pra Remaja Kelas 1 SMP',
      'PRAREMAJA_2' => 'Pra Remaja Kelas 2 SMP',
      'PRAREMAJA_3' => 'Pra Remaja Kelas 3 SMP',
      'REMAJA_1' => 'Remaja Kelas 1 SMA',
      'REMAJA_2' => 'Remaja Kelas 2 SMA',
      'REMAJA_3' => 'Remaja Kelas 3 SMA',
      'PRANIKAH1' => 'Pra Nikah 1 (Umur 19-20)',    // Tanpa underscore
      'PRANIKAH2' => 'Pra Nikah 2 (Umur 21-24)',    // Tanpa underscore  
      'PRANIKAH3' => 'Pra Nikah 3 (Umur 25-27)',    // Tanpa underscore
      'PRANIKAH4' => 'Pra Nikah 4 (Umur 28-30)'     // Tanpa underscore
    ];

    return view('kurikulum.munaqosyah.select-material', compact(
      'generation',
      'session',
      'expectedClass',
      'classLevels'
    ));
  }

  /**
   * Proses pilihan materi yang akan diujikan
   */
  public function processMaterialSelection(Request $request, Generation $generation)
  {
    $request->validate([
      'session_id' => 'required|exists:munaqosyah_sessions,id',
      'class_level_tested' => 'required|string'
    ]);

    $session = MunaqosyahSession::findOrFail($request->session_id);
    $classToTest = $request->class_level_tested;
    $expectedClass = $generation->getExpectedClass();

    // Tentukan status adjustment
    $isAdjusted = $classToTest !== $expectedClass;
    $adjustmentStatus = 'sesuai';

    if ($isAdjusted) {
      // PERBAIKAN: Update mapping urutan kelas dengan format yang benar
      $classOrder = [
        'CABERAWIT_A' => 1,
        'CABERAWIT_B' => 2,
        'CABERAWIT_C' => 3,
        'CABERAWIT_D' => 4,
        'PRAREMAJA_1' => 5,
        'PRAREMAJA_2' => 6,
        'PRAREMAJA_3' => 7,
        'REMAJA_1' => 8,
        'REMAJA_2' => 9,
        'REMAJA_3' => 10,
        'PRANIKAH1' => 11,    // Tanpa underscore
        'PRANIKAH2' => 12,    // Tanpa underscore
        'PRANIKAH3' => 13,    // Tanpa underscore
        'PRANIKAH4' => 14     // Tanpa underscore
      ];

      $expectedOrder = $classOrder[$expectedClass] ?? 0;
      $testedOrder = $classOrder[$classToTest] ?? 0;

      if ($testedOrder < $expectedOrder) {
        $adjustmentStatus = 'diturunkan';
      } elseif ($testedOrder > $expectedOrder) {
        $adjustmentStatus = 'dinaikkan';
      }
    }

    // Redirect ke assessment form dengan parameter lengkap
    return $this->showAssessmentForm($generation, $session, $classToTest, $isAdjusted, $adjustmentStatus);
  }

  /**
   * Tampilkan form penilaian munaqosyah
   */
  public function showAssessmentForm(Request $request, Generation $generation = null, MunaqosyahSession $session = null, $classToTest = null, $isAdjusted = false, $adjustmentStatus = 'sesuai')
  {
    // Jika dipanggil dari route dengan parameter GET
    if (!$generation) {
      $generation = Generation::findOrFail($request->route('generation'));
    }

    if (!$session) {
      $sessionId = $request->get('session_id');
      $session = MunaqosyahSession::findOrFail($sessionId);
    }

    if (!$classToTest) {
      $classToTest = $request->get('class_level_tested');
      $useCurrentClass = $request->get('use_current_class') === 'true';

      if ($useCurrentClass) {
        $classToTest = $generation->getExpectedClass();
        $isAdjusted = false;
        $adjustmentStatus = 'sesuai';
      }
    }

    $generation->load(['village', 'group', 'level', 'status']);

    // PERBAIKAN: Ambil targets HANYA untuk semester yang dipilih
    $targets = KurikulumTarget::where('class_level', $classToTest)
      ->where('is_active', true)
      ->where('semester', $session->semester)  // HANYA semester yang dipilih
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');

    // PERBAIKAN: Jika tidak ada targets, log saja, tetap lanjut ke view
    if ($targets->isEmpty()) {
      \Log::info("No targets found for assessment form", [
        'class_level' => $classToTest,
        'semester' => $session->semester,
        'generation_id' => $generation->id,
        'session_id' => $session->id
      ]);
      // TIDAK REDIRECT, TETAP LANJUT KE VIEW
    }

    // Ambil existing progress untuk membantu pengisian (jika ada)
    $existingProgress = KurikulumProgress::where('generation_id', $generation->id)
      ->where('class_level', $classToTest)
      ->get()
      ->keyBy(function ($item) {
        return $item->category . '_' . $item->item_name;
      });

    // Get category names untuk display
    $categoryNames = [
      'bacaan_quran' => '📖 Bacaan Al Qur\'an',
      'hafalan_surat' => '📿 Hafalan Surat',
      'hafalan_doa' => '🤲 Hafalan Doa',
      'hafalan_ayat' => '📜 Hafalan Ayat',
      'hafalan_dalil' => '📋 Hafalan Dalil',
      'makna_quran' => '📚 Makna Al Qur\'an',
      'makna_hadist' => '📖 Makna Hadist'
    ];

    return view('kurikulum.munaqosyah.assessment-form', compact(
      'generation',
      'session',
      'classToTest',
      'targets',
      'existingProgress',
      'isAdjusted',
      'adjustmentStatus',
      'categoryNames'
    ));
  }

  /**
   * Simpan hasil munaqosyah
   */
  public function storeAssessment(Request $request)
  {
    $request->validate([
      'session_id' => 'required|exists:munaqosyah_sessions,id',
      'generation_id' => 'required|exists:generations,id',
      'class_level_tested' => 'required|string',
      'is_class_adjusted' => 'required|boolean',
      'assessment_data' => 'required|array',
      'notes' => 'nullable|string|max:1000'
    ]);

    DB::beginTransaction();

    try {
      $session = MunaqosyahSession::findOrFail($request->session_id);
      $generation = Generation::findOrFail($request->generation_id);

      // Check duplikasi
      $existingResult = MunaqosyahResult::where('munaqosyah_session_id', $session->id)
        ->where('generation_id', $generation->id)
        ->first();

      if ($existingResult) {
        throw new \Exception('Generus ini sudah pernah dinilai pada session munaqosyah ini');
      }

      // Process assessment data dan update kurikulum progress
      $scoreDetails = [];
      $categoryAverages = [];
      $totalScore = 0;
      $totalItems = 0;

      foreach ($request->assessment_data as $categoryData) {
        $category = $categoryData['category'];
        $scoreDetails[$category] = [];
        $categoryScore = 0;
        $categoryItemCount = 0;

        foreach ($categoryData['items'] as $itemData) {
          $itemName = $itemData['item_name'];
          $assessmentType = $itemData['assessment_type'];

          // Calculate percentage based on assessment type
          $percentage = 0;
          if ($assessmentType === 'rating') {
            if (!empty($itemData['rating'])) {
              $ratingMap = ['A' => 100, 'B' => 75, 'C' => 50, 'D' => 25];
              $percentage = $ratingMap[$itemData['rating']] ?? 0;
            }
            // PERBAIKAN: Support rating kosong = 0%
          } elseif ($assessmentType === 'pages') {
            if (!empty($itemData['completed_pages']) && !empty($itemData['total_pages'])) {
              $completedPages = intval($itemData['completed_pages']);
              $totalPages = intval($itemData['total_pages']);

              // PERBAIKAN: Validasi backend - completed tidak boleh > total
              $completedPages = min($completedPages, $totalPages);
              $percentage = ($completedPages / $totalPages) * 100;
            }
          }

          $scoreDetails[$category][] = [
            'item_name' => $itemName,
            'assessment_type' => $assessmentType,
            'rating' => $itemData['rating'] ?? null,
            'completed_pages' => $itemData['completed_pages'] ?? null,
            'total_pages' => $itemData['total_pages'] ?? null,
            'percentage' => round($percentage, 2)
          ];

          // PERBAIKAN: Hitung per kategori dulu
          $categoryScore += $percentage;
          $categoryItemCount++;

          // Update kurikulum progress untuk generus ini
          KurikulumProgress::updateOrCreate(
            [
              'generation_id' => $generation->id,
              'class_level' => $request->class_level_tested,
              'category' => $category,
              'item_name' => $itemName
            ],
            [
              'assessment_type' => $assessmentType,
              'rating' => $assessmentType === 'rating' ? ($itemData['rating'] ?: null) : null,
              'percentage' => $assessmentType === 'rating' ? round($percentage, 2) : null,
              'completed_pages' => $assessmentType === 'pages' ? ($itemData['completed_pages'] ?? null) : null,
              'total_pages' => $assessmentType === 'pages' ? ($itemData['total_pages'] ?? null) : null,
              'page_percentage' => $assessmentType === 'pages' ? round($percentage, 2) : null,
              'updated_by' => Auth::id()
            ]
          );
        }

        // PERBAIKAN: Hitung rata-rata per kategori
        if ($categoryItemCount > 0) {
          $categoryAverage = $categoryScore / $categoryItemCount;
          $categoryAverages[] = $categoryAverage;
        }
      }

      // PERBAIKAN: Average Score = rata-rata dari rata-rata kategori (SAMA DENGAN FRONTEND)
      $averageScore = count($categoryAverages) > 0 ?
        round(array_sum($categoryAverages) / count($categoryAverages), 2) : 0;

      // Simpan hasil munaqosyah
      $munaqosyahResult = MunaqosyahResult::create([
        'munaqosyah_session_id' => $session->id,
        'generation_id' => $generation->id,
        'class_level_tested' => $request->class_level_tested,
        'is_class_adjusted' => $request->is_class_adjusted,
        'adjustment_reason' => $request->is_class_adjusted ? 'Materi disesuaikan dengan kemampuan generus' : null,
        'average_score' => $averageScore, // MENGGUNAKAN KALKULASI BARU
        'score_details' => $scoreDetails,
        'status' => 'completed',
        'assessed_by' => Auth::id(),
        'notes' => $request->notes
      ]);

      DB::commit();

      return response()->json([
        'success' => true,
        'message' => 'Hasil munaqosyah berhasil disimpan',
        'redirect_url' => route('kurikulum.munaqosyah.index', ['semester' => $session->semester])
      ]);
    } catch (\Exception $e) {
      DB::rollback();

      return response()->json([
        'success' => false,
        'message' => 'Gagal menyimpan hasil munaqosyah: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Check status munaqosyah untuk unlock modal
   */
  public function checkMunaqosyahStatus(Request $request)
  {
    try {
      $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();
      $status = MunaqosyahSession::getMunaqosyahStatus($currentTahunAjaran);

      // Format response untuk JavaScript
      $response = [
        'semester_1' => [
          'active' => $status['semester_1']['active'],
          'session_id' => $status['semester_1']['session']?->id,
          'end_date' => $status['semester_1']['session']?->end_date?->format('Y-m-d H:i:s')
        ],
        'semester_2' => [
          'active' => $status['semester_2']['active'],
          'session_id' => $status['semester_2']['session']?->id,
          'end_date' => $status['semester_2']['session']?->end_date?->format('Y-m-d H:i:s')
        ]
      ];

      return response()->json([
        'success' => true,
        'sessions' => $response
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => $e->getMessage()
      ], 500);
    }
  }

  /**
   * Print hasil munaqosyah
   */
  public function printResults(Request $request)
  {
    $user = Auth::user();
    $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();
    $selectedSemester = $request->get('semester', '1');

    // Get current session
    $currentSession = MunaqosyahSession::getActiveSession($selectedSemester, $currentTahunAjaran);

    if (!$currentSession) {
      abort(404, 'Session tidak ditemukan');
    }

    // Base query untuk results
    $query = MunaqosyahResult::with(['generation.village', 'generation.group', 'generation.level'])
      ->bySession($currentSession->id)
      ->completed();

    // Filter berdasarkan role
    if ($user->hasRole('adminkelompok')) {
      $query->byGroup($user->group_id);
    } elseif ($user->hasRole('admindesa')) {
      $query->byVillage($user->village_id);
    }

    // Apply filters from request
    if ($request->filled('search')) {
      $query->search($request->search);
    }

    if ($request->filled('village_id')) {
      $query->byVillage($request->village_id);
    }

    if ($request->filled('group_id')) {
      $query->byGroup($request->group_id);
    }

    if ($request->filled('level_id')) {
      $query->byLevel($request->level_id);
    }

    $results = $query->orderBy('average_score', 'desc')->get();

    // Generate summary statistics
    $summary = [
      'total_participants' => $results->count(),
      'average_score' => $results->avg('average_score') ?? 0,
      'highest_score' => $results->max('average_score') ?? 0,
      'lowest_score' => $results->min('average_score') ?? 0,
      'total_adjusted' => $results->where('is_class_adjusted', true)->count(),
      'total_passed' => $results->where('average_score', '>=', 60)->count()
    ];

    return view('kurikulum.munaqosyah.print', compact(
      'results',
      'currentSession',
      'selectedSemester',
      'currentTahunAjaran',
      'summary',
      'user'
    ));
  }

  /**
   * Get target untuk semester tertentu (helper method)
   */
  private function getTargetsForSemester($classLevel, $semester)
  {
    return KurikulumTarget::where('class_level', $classLevel)
      ->where('semester', $semester)
      ->where('is_active', true)
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');
  }

  /**
   * Get target untuk kelas tertentu (untuk assessment form)
   */
  public function getClassTargets(Request $request)
  {
    try {
      $classLevel = $request->get('class_level');
      $semester = $request->get('semester');
      $generationId = $request->get('generation_id');

      if (!$classLevel || !$semester) {
        return response()->json([
          'success' => false,
          'message' => 'Class level dan semester diperlukan'
        ], 400);
      }

      // PERBAIKAN: Ambil targets HANYA untuk kelas dan semester tersebut (konsisten dengan showAssessmentForm)
      $targets = KurikulumTarget::where('class_level', $classLevel)
        ->where('semester', $semester)  // HANYA semester yang diminta, tanpa fallback
        ->where('is_active', true)
        ->orderBy('category')
        ->orderBy('sort_order')
        ->get()
        ->groupBy('category');

      // Ambil existing progress jika ada generation_id
      $existingProgress = [];
      if ($generationId) {
        $progress = KurikulumProgress::where('generation_id', $generationId)
          ->where('class_level', $classLevel)
          ->get();

        foreach ($progress as $item) {
          $key = $item->category . '_' . $item->item_name;
          $existingProgress[$key] = [
            'assessment_type' => $item->assessment_type,
            'rating' => $item->rating,
            'percentage' => (float) $item->percentage,
            'completed_pages' => (int) $item->completed_pages,
            'total_pages' => (int) $item->total_pages,
            'page_percentage' => (float) $item->page_percentage,
          ];
        }
      }

      return response()->json([
        'success' => true,
        'targets' => $targets,
        'existing_progress' => $existingProgress
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Method untuk mendapatkan statistik session (AJAX)
   */
  public function getSessionStatistics(Request $request)
  {
    try {
      $sessionId = $request->get('session_id');

      if (!$sessionId) {
        return response()->json([
          'success' => false,
          'message' => 'Session ID diperlukan'
        ], 400);
      }

      $session = MunaqosyahSession::findOrFail($sessionId);
      $statistics = $session->getStatistics();
      $summary = $session->getSummary();

      return response()->json([
        'success' => true,
        'statistics' => $statistics,
        'summary' => $summary,
        'session' => [
          'id' => $session->id,
          'semester' => $session->semester,
          'tahun_ajaran' => $session->tahun_ajaran,
          'status' => $session->status,
          'remaining_time' => $session->remaining_time
        ]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Method untuk export hasil munaqosyah ke Excel (opsional)
   */
  public function exportResults(Request $request)
  {
    try {
      $selectedSemester = $request->get('semester', '1');
      $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();

      $currentSession = MunaqosyahSession::getActiveSession($selectedSemester, $currentTahunAjaran);

      if (!$currentSession) {
        return response()->json([
          'success' => false,
          'message' => 'Session tidak ditemukan'
        ], 404);
      }

      // Generate report data
      $reportData = MunaqosyahResult::generateSessionReport($currentSession->id);

      // Bisa dikembangkan dengan Laravel Excel untuk export ke Excel
      // Untuk saat ini return JSON data

      return response()->json([
        'success' => true,
        'message' => 'Export berhasil',
        'data' => $reportData
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal export: ' . $e->getMessage()
      ], 500);
    }
  }
  /**
   * Method untuk mendapatkan detail hasil munaqosyah (AJAX)
   */
  public function getResultDetail(Request $request)
  {
    try {
      $resultId = $request->get('result_id');

      if (!$resultId) {
        return response()->json([
          'success' => false,
          'message' => 'Result ID diperlukan'
        ], 400);
      }

      $result = MunaqosyahResult::with([
        'generation.village',
        'generation.group',
        'generation.level',
        'session',
        'assessor'
      ])
        ->findOrFail($resultId);

      // Format detail untuk response
      $detail = [
        'id' => $result->id,
        'generation' => [
          'name' => $result->generation->name,
          'nig' => $result->generation->NIG,
          'village' => $result->generation->village->village ?? '-',
          'group' => $result->generation->group->group ?? '-',
          'level' => $result->generation->level->level ?? '-'
        ],
        'session' => [
          'semester' => $result->session->semester,
          'tahun_ajaran' => $result->session->tahun_ajaran
        ],
        'assessment' => [
          'class_level_tested' => $result->class_level_tested,
          'class_level_display' => $result->class_level_display,
          'is_class_adjusted' => $result->is_class_adjusted,
          'adjustment_reason' => $result->adjustment_reason,
          'average_score' => $result->average_score,
          'grade' => $result->grade,
          'is_passed' => $result->is_passed,
          'assessment_date' => $result->assessment_date,
          'notes' => $result->notes
        ],
        'statistics' => [
          'total_items' => $result->total_items,
          'completed_items' => $result->completed_items,
          'completion_percentage' => $result->completion_percentage,
          'best_category' => $result->best_category,
          'weakest_category' => $result->weakest_category
        ],
        'score_details' => $result->score_details,
        'assessor' => [
          'name' => $result->assessor->name ?? 'System',
          'role' => $result->assessor?->getRoleDisplayName() ?? '-'
        ]
      ];

      return response()->json([
        'success' => true,
        'detail' => $detail
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Method untuk validasi sebelum munaqosyah dimulai
   */
  public function validateBeforeStart(Request $request, Generation $generation)
  {
    try {
      $semester = $request->get('semester');
      $currentTahunAjaran = MunaqosyahSession::getCurrentTahunAjaran();

      // Check session aktif
      $activeSession = MunaqosyahSession::getActiveSession($semester, $currentTahunAjaran);
      if (!$activeSession) {
        return response()->json([
          'success' => false,
          'message' => 'Session munaqosyah untuk semester ini belum dimulai',
          'redirect' => route('kurikulum.munaqosyah.manage-session')
        ]);
      }

      // Check duplikasi
      $existingResult = MunaqosyahResult::where('munaqosyah_session_id', $activeSession->id)
        ->where('generation_id', $generation->id)
        ->first();

      if ($existingResult) {
        return response()->json([
          'success' => false,
          'message' => 'Generus ini sudah pernah dinilai pada session munaqosyah ini',
          'existing_result' => [
            'id' => $existingResult->id,
            'average_score' => $existingResult->average_score,
            'assessment_date' => $existingResult->assessment_date
          ]
        ]);
      }

      // Check current class
      $currentClass = $generation->getCurrentClass();
      if (!$currentClass) {
        return response()->json([
          'success' => false,
          'message' => 'Data kelas current generus belum lengkap',
          'need_edit' => true
        ]);
      }

      return response()->json([
        'success' => true,
        'message' => 'Validasi berhasil',
        'data' => [
          'session_id' => $activeSession->id,
          'current_class' => $currentClass,
          'generation_id' => $generation->id
        ]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Get statistics untuk dashboard (opsional untuk future development)
   */
  public function getStatistics(Request $request)
  {
    $tahunAjaran = $request->get('tahun_ajaran', MunaqosyahSession::getCurrentTahunAjaran());

    $sessions = MunaqosyahSession::byTahunAjaran($tahunAjaran)->get();

    $statistics = [
      'total_sessions' => $sessions->count(),
      'active_sessions' => $sessions->where('status', 'active')->count(),
      'total_participants' => MunaqosyahResult::whereHas('session', function ($q) use ($tahunAjaran) {
        $q->where('tahun_ajaran', $tahunAjaran);
      })->count(),
      'average_score' => MunaqosyahResult::whereHas('session', function ($q) use ($tahunAjaran) {
        $q->where('tahun_ajaran', $tahunAjaran);
      })->avg('average_score')
    ];

    return response()->json([
      'success' => true,
      'statistics' => $statistics
    ]);
  }

  /**
   * Update data generation untuk keperluan munaqosyah
   */
  public function updateGenerationData(Request $request, Generation $generation)
  {
    // Validasi yang lebih fleksibel
    $request->validate([
      'status_id' => 'required|exists:statuses,id',
      'current_class' => 'nullable|string|in:1,2,3,4,5,6'
    ]);

    try {
      // Get status info untuk validasi
      $status = \App\Models\Status::find($request->status_id);
      $ketStatus = $status->ket_status ?? '';
      $currentClass = $request->current_class;

      // Validasi current_class berdasarkan jenjang
      if (in_array($ketStatus, ['SD', 'SMP', 'SMA/SMK'])) {
        if (!$currentClass) {
          return response()->json([
            'success' => false,
            'message' => 'Current class harus diisi untuk jenjang ' . $ketStatus
          ], 422);
        }

        // Validasi range kelas sesuai jenjang
        if ($ketStatus === 'SD' && !in_array($currentClass, ['1', '2', '3', '4', '5', '6'])) {
          return response()->json([
            'success' => false,
            'message' => 'Kelas SD harus antara 1-6'
          ], 422);
        }

        if ($ketStatus === 'SMP' && !in_array($currentClass, ['1', '2', '3'])) {
          return response()->json([
            'success' => false,
            'message' => 'Kelas SMP harus antara 1-3'
          ], 422);
        }

        if ($ketStatus === 'SMA/SMK' && !in_array($currentClass, ['1', '2', '3'])) {
          return response()->json([
            'success' => false,
            'message' => 'Kelas SMA/SMK harus antara 1-3'
          ], 422);
        }
      } else {
        // Untuk jenjang yang tidak butuh current_class, set null
        $currentClass = null;
      }

      // Update generation data
      $generation->update([
        'status_id' => $request->status_id,
        'current_class' => $currentClass
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Data generus berhasil diperbarui',
        'data' => [
          'status' => [
            'id' => $status->id,
            'status' => $status->status,
            'ket_status' => $status->ket_status
          ],
          'current_class' => $generation->fresh()->current_class,
          'expected_class' => $generation->fresh()->getExpectedClass(),
          'is_ready_for_munaqosyah' => $generation->fresh()->isReadyForMunaqosyah()
        ]
      ]);
    } catch (\Exception $e) {
      \Log::error('Error updating generation data', [
        'generation_id' => $generation->id,
        'request_data' => $request->all(),
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui data: ' . $e->getMessage()
      ], 500);
    }
  }

  public function reopenSession(MunaqosyahSession $session)
  {
    try {
      // Validasi 1: Session harus berstatus 'ended'
      if ($session->status !== 'ended') {
        return response()->json([
          'success' => false,
          'message' => 'Hanya session dengan status "ended" yang dapat dibuka kembali'
        ], 422);
      }

      // Validasi 2: Tidak boleh ada session active di semester yang sama dan tahun ajaran yang sama
      $existingActiveSession = MunaqosyahSession::where('semester', $session->semester)
        ->where('tahun_ajaran', $session->tahun_ajaran)
        ->where('status', 'active')
        ->where('id', '!=', $session->id)
        ->first();

      if ($existingActiveSession) {
        return response()->json([
          'success' => false,
          'message' => "Tidak dapat membuka kembali session ini karena masih ada session aktif untuk Semester {$session->semester} tahun ajaran {$session->tahun_ajaran}"
        ], 422);
      }

      // Validasi 3: Cek apakah ada session active di semester lain di tahun yang sama
      $otherActiveSession = MunaqosyahSession::where('tahun_ajaran', $session->tahun_ajaran)
        ->where('status', 'active')
        ->where('id', '!=', $session->id)
        ->first();

      if ($otherActiveSession) {
        return response()->json([
          'success' => false,
          'message' => "Tidak dapat membuka kembali session ini karena masih ada session aktif untuk Semester {$otherActiveSession->semester} di tahun ajaran yang sama"
        ], 422);
      }

      // Update session: ended -> active dengan extend waktu
      $session->update([
        'status' => 'active',
        'end_date' => Carbon::now()->addDays(7) // Extend 7 hari dari sekarang
      ]);

      return response()->json([
        'success' => true,
        'message' => "Session Munaqosyah Semester {$session->semester} tahun ajaran {$session->tahun_ajaran} berhasil dibuka kembali hingga " . $session->fresh()->end_date->format('d M Y H:i'),
        'session' => $session->fresh()
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal membuka kembali session: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Helper method untuk mendapatkan display name kelas
   */
  private function getClassDisplayName($classLevel)
  {
    $classLevels = [
      'CABERAWIT_A' => 'Caberawit A (TK-PAUD)',
      'CABERAWIT_B' => 'Caberawit B (SD 1-2)',
      'CABERAWIT_C' => 'Caberawit C (SD 3-4)',
      'CABERAWIT_D' => 'Caberawit D (SD 5-6)',
      'PRAREMAJA_1' => 'Pra Remaja 1 (SMP 1)',
      'PRAREMAJA_2' => 'Pra Remaja 2 (SMP 2)',
      'PRAREMAJA_3' => 'Pra Remaja 3 (SMP 3)',
      'REMAJA_1' => 'Remaja 1 (SMA 1)',
      'REMAJA_2' => 'Remaja 2 (SMA 2)',
      'REMAJA_3' => 'Remaja 3 (SMA 3)',
      'PRANIKAH1' => 'Pranikah 1 (Usia 19-20)',
      'PRANIKAH2' => 'Pranikah 2 (Usia 21-24)',
      'PRANIKAH3' => 'Pranikah 3 (Usia 25-27)',
      'PRANIKAH4' => 'Pranikah 4 (Usia 27-30)'
    ];

    return $classLevels[$classLevel] ?? $classLevel;
  }
}
