<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Village;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\KurikulumTarget;
use App\Models\KurikulumProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KurikulumController extends Controller
{
  /**
   * Halaman List Generus untuk Pencapaian Kurikulum
   */
  public function index(Request $request)
  {
    $user = Auth::user();

    // Base query untuk generus
    $query = Generation::with(['village', 'group', 'level', 'status']);

    $query->whereHas('status', function ($q) {
      $q->where('status', '!=', 'MT');
    });

    // Initialize filter locks and allowed IDs
    $filterLocks = [
      'village_locked' => false,
      'group_locked' => false,
      'locked_village_id' => null,
      'locked_group_id' => null
    ];

    // Filter berdasarkan role dan wilayah
    if ($user->hasRole('adminkelompok')) {
      // Admin kelompok: hanya bisa lihat generus dari kelompok mereka
      $query->where('group_id', $user->group_id);
      $allowedVillageIds = [$user->village_id];
      $allowedGroupIds = [$user->group_id];

      // Set filter locks
      $filterLocks['village_locked'] = true;
      $filterLocks['group_locked'] = true;
      $filterLocks['locked_village_id'] = $user->village_id;
      $filterLocks['locked_group_id'] = $user->group_id;
    } elseif ($user->hasRole('admindesa')) {
      // Admin desa: hanya bisa lihat generus dari desa mereka
      $query->where('village_id', $user->village_id);
      $allowedVillageIds = [$user->village_id];
      $allowedGroupIds = Group::where('village_id', $user->village_id)->pluck('id')->toArray();

      // Set filter locks
      $filterLocks['village_locked'] = true;
      $filterLocks['locked_village_id'] = $user->village_id;
    } else {
      // Superadmin dan admindaerah: bisa lihat semua
      $allowedVillageIds = Village::pluck('id')->toArray();
      $allowedGroupIds = Group::pluck('id')->toArray();
    }

    // Filter berdasarkan request (jika diizinkan berdasarkan role)
    if ($request->filled('search')) {
      $search = $request->search;
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%{$search}%")
          ->orWhere('NIG', 'like', "%{$search}%");
      });
    }

    // Filter desa (hanya jika user punya akses ke desa tersebut)
    if ($request->filled('village_id') && in_array($request->village_id, $allowedVillageIds)) {
      $query->where('village_id', $request->village_id);
    }

    // Filter kelompok (hanya jika user punya akses ke kelompok tersebut)
    if ($request->filled('group_id') && in_array($request->group_id, $allowedGroupIds)) {
      $query->where('group_id', $request->group_id);
    }

    if ($request->filled('level_id')) {
      $query->where('level_id', $request->level_id);
    }

    // PERBAIKAN: Dynamic pagination dengan validasi
    $perPage = $request->get('per_page', 10);

    // Validasi per_page agar hanya menerima nilai yang diizinkan
    $allowedPerPage = [10, 25, 50, 75, 100];
    if (!in_array($perPage, $allowedPerPage)) {
      $perPage = 10; // Default fallback
    }


    // PERBAIKAN: Pagination dengan appends otomatis
    $generations = $query->orderBy('name')->paginate($perPage);
    $generations->appends($request->query());

    // TAMBAHAN: Get active munaqosyah sessions untuk kolom status
    $currentTahunAjaran = \App\Models\MunaqosyahSession::getCurrentTahunAjaran();
    $activeMunaqosyahSessions = \App\Models\MunaqosyahSession::active()
      ->byTahunAjaran($currentTahunAjaran)
      ->orderBy('semester')
      ->get();

    // TAMBAHAN: Jika ada session aktif, ambil data hasil munaqosyah untuk generus yang ditampilkan
    $munaqosyahResults = [];
    if ($activeMunaqosyahSessions->isNotEmpty()) {
      $generationIds = $generations->pluck('id')->toArray();
      $sessionIds = $activeMunaqosyahSessions->pluck('id')->toArray();

      $results = \App\Models\MunaqosyahResult::whereIn('generation_id', $generationIds)
        ->whereIn('munaqosyah_session_id', $sessionIds)
        ->get();

      // Group results by generation_id and semester
      foreach ($results as $result) {
        $session = $activeMunaqosyahSessions->find($result->munaqosyah_session_id);
        if ($session) {
          $munaqosyahResults[$result->generation_id][$session->semester] = true;
        }
      }
    }

    // Data untuk filter dropdown (berdasarkan akses user)
    $villages = Village::whereIn('id', $allowedVillageIds)->orderBy('village')->get();
    $groups = Group::whereIn('id', $allowedGroupIds)->orderBy('group')->get();
    $levels = Level::orderBy('level')->get();

    return view('kurikulum.index', compact(
      'generations',
      'villages',
      'groups',
      'levels',
      'filterLocks',
      'activeMunaqosyahSessions',
      'munaqosyahResults',
      'currentTahunAjaran'
    ));
  }

  /**
   * Detail Pencapaian Generus
   */
  public function show(Generation $generation)
  {
    $generation->load(['village', 'group', 'level', 'status']);

    // Tentukan kelas current generus
    $currentClass = $generation->getCurrentClass();

    // Ambil semua target kurikulum yang tersedia
    $allTargets = KurikulumTarget::where('is_active', true)
      ->orderBy('class_level')
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('class_level');

    // Ambil progress yang sudah ada untuk generus ini
    $existingProgress = KurikulumProgress::where('generation_id', $generation->id)
      ->get()
      ->keyBy(function ($item) {
        return $item->class_level . '_' . $item->category . '_' . $item->item_name;
      });

    // Hitung progress per kelas
    $classProgress = $this->calculateClassProgress($generation->id, $allTargets);

    // Get class structure untuk hierarki - INI YANG DITAMBAHKAN
    $classStructure = $this->getClassStructure();

    return view('kurikulum.show', compact(
      'generation',
      'currentClass',
      'allTargets',
      'existingProgress',
      'classProgress',
      'classStructure'  // INI YANG DITAMBAHKAN
    ));
  }

  /**
   * Update Progress Pencapaian
   */
  public function updateProgress(Request $request, Generation $generation)
  {
    $request->validate([
      'class_level' => 'required|string',
      'progress' => 'required|array',
      'progress.*.category' => 'required|string',
      'progress.*.item_name' => 'required|string',
      'progress.*.assessment_type' => 'required|in:rating,pages',
      'progress.*.rating' => 'nullable|in:A,B,C,D',
      'progress.*.completed_pages' => 'nullable|integer|min:0',
      'progress.*.total_pages' => 'nullable|integer|min:1'
    ]);

    DB::beginTransaction();

    try {
      foreach ($request->progress as $progressData) {
        $this->updateSingleProgress($generation, $request->class_level, $progressData);
      }

      DB::commit();

      return response()->json([
        'success' => true,
        'message' => 'Progress berhasil disimpan'
      ]);
    } catch (\Exception $e) {
      DB::rollback();

      return response()->json([
        'success' => false,
        'message' => 'Gagal menyimpan progress: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Reset Progress untuk kelas tertentu
   */
  public function resetProgress(Request $request, Generation $generation)
  {
    $request->validate([
      'class_level' => 'required|string'
    ]);

    KurikulumProgress::where('generation_id', $generation->id)
      ->where('class_level', $request->class_level)
      ->delete();

    return response()->json([
      'success' => true,
      'message' => 'Progress berhasil direset'
    ]);
  }

  /**
   * Ambil data targets untuk kelas tertentu via AJAX
   */
  public function getClassTargets(Request $request)
  {
    try {
      $classLevel = $request->class_level;
      $generationId = $request->generation_id;

      // Validasi input
      if (!$classLevel || !$generationId) {
        return response()->json([
          'success' => false,
          'message' => 'Parameter class_level dan generation_id diperlukan'
        ], 400);
      }

      // Ambil targets untuk kelas tersebut
      $targets = KurikulumTarget::where('class_level', $classLevel)
        ->where('is_active', true)
        ->orderBy('category')
        ->orderBy('sort_order')
        ->get()
        ->groupBy('category');

      // Ambil existing progress dan format dengan benar
      $progressData = KurikulumProgress::where('generation_id', $generationId)
        ->where('class_level', $classLevel)
        ->get();

      // Format progress data untuk JavaScript (PERBAIKAN UTAMA)
      $existingProgress = [];
      foreach ($progressData as $progress) {
        $key = $progress->category . '_' . $progress->item_name;
        $existingProgress[$key] = [
          'assessment_type' => $progress->assessment_type,
          'rating' => $progress->rating,
          'percentage' => (float) $progress->percentage,
          'completed_pages' => (int) $progress->completed_pages,
          'total_pages' => (int) $progress->total_pages,
          'page_percentage' => (float) $progress->page_percentage,
        ];
      }

      return response()->json([
        'success' => true,
        'targets' => $targets,
        'existing_progress' => $existingProgress
      ]);
    } catch (\Exception $e) {
      \Log::error('Error in getClassTargets: ' . $e->getMessage(), [
        'class_level' => $request->class_level,
        'generation_id' => $request->generation_id,
        'trace' => $e->getTraceAsString()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan saat memuat data: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Halaman Data Kurikulum (migrasi dari masterdata pencapaian)
   */
  public function dataKurikulum()
  {
    $targets = KurikulumTarget::orderBy('class_level')
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy(['class_level', 'category']);

    // Statistik
    $statistics = [
      'total_targets' => KurikulumTarget::count(),
      'total_classes' => KurikulumTarget::distinct('class_level')->count(),
      'total_categories' => KurikulumTarget::distinct('category')->count(),
      'rating_type' => KurikulumTarget::where('assessment_type', 'rating')->count(),
      'pages_type' => KurikulumTarget::where('assessment_type', 'pages')->count()
    ];

    // PERBAIKAN: Update class levels dengan format yang benar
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
      'PRANIKAH1' => 'Pranikah 1 (Usia 19-20)',    // Tanpa underscore
      'PRANIKAH2' => 'Pranikah 2 (Usia 21-24)',    // Tanpa underscore
      'PRANIKAH3' => 'Pranikah 3 (Usia 25-27)',    // Tanpa underscore
      'PRANIKAH4' => 'Pranikah 4 (Usia 27-30)'     // Tanpa underscore
    ];

    // Class level order untuk sorting
    $classLevelOrder = [
      'CABERAWIT_A',
      'CABERAWIT_B',
      'CABERAWIT_C',
      'CABERAWIT_D',
      'PRAREMAJA_1',
      'PRAREMAJA_2',
      'PRAREMAJA_3',
      'REMAJA_1',
      'REMAJA_2',
      'REMAJA_3',
      'PRANIKAH1',
      'PRANIKAH2',
      'PRANIKAH3',
      'PRANIKAH4'  // Tanpa underscore
    ];

    // Category names
    $categories = [
      'bacaan_quran' => 'Bacaan Al Qur\'an',
      'hafalan_surat' => 'Hafalan Surat',
      'hafalan_doa' => 'Hafalan Doa',
      'hafalan_ayat' => 'Hafalan Ayat',
      'hafalan_dalil' => 'Hafalan Dalil',
      'makna_quran' => 'Makna Al Qur\'an',
      'makna_hadist' => 'Makna Hadist'
    ];

    return view('kurikulum.data-kurikulum', compact(
      'targets',
      'statistics',
      'classLevels',
      'classLevelOrder',
      'categories'
    ));
  }

  /**
   * Store Data Kurikulum Target
   */
  public function storeDataKurikulum(Request $request)
  {
    $request->validate([
      'class_level' => 'required|string|max:20',
      'category' => 'required|string|max:50',
      'item_name' => 'required|string|max:255',
      'assessment_type' => 'required|in:rating,pages',
      'total_pages' => 'nullable|integer|min:1',
      'description' => 'nullable|string|max:1000',
      'sort_order' => 'nullable|integer|min:0'
    ], [
      'class_level.required' => 'Kelas harus dipilih',
      'category.required' => 'Kategori harus dipilih',
      'item_name.required' => 'Nama target harus diisi',
      'assessment_type.required' => 'Jenis penilaian harus dipilih',
      'total_pages.min' => 'Total halaman minimal 1',
      'description.max' => 'Deskripsi maksimal 1000 karakter'
    ]);

    try {
      // Check duplicate
      $exists = KurikulumTarget::where('class_level', $request->class_level)
        ->where('category', $request->category)
        ->where('item_name', $request->item_name)
        ->exists();

      if ($exists) {
        return response()->json([
          'success' => false,
          'message' => 'Target dengan nama yang sama sudah ada di kelas dan kategori ini'
        ], 422);
      }

      // Auto-set sort_order jika tidak diisi
      if (!$request->sort_order) {
        $maxSort = KurikulumTarget::where('class_level', $request->class_level)
          ->where('category', $request->category)
          ->max('sort_order') ?? 0;
        $request->merge(['sort_order' => $maxSort + 1]);
      }

      if ($request->has('category_display_name') && $request->category_display_name) {
        // Save custom category for future use (optional)
        // You can store it in session or database for reuse
        $categoryDisplayName = $request->category_display_name;
      }

      // PERBAIKAN: Hapus auto-set tahun ajaran, hanya ambil data request
      $data = $request->all();
      $data['is_active'] = true;
      // HAPUS: $data['tahun_ajaran'] = KurikulumTarget::getCurrentTahunAjaran();

      KurikulumTarget::create($data);

      return response()->json([
        'success' => true,
        'message' => 'Target berhasil ditambahkan'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal menambahkan target: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update Data Kurikulum Target
   */
  public function updateDataKurikulum(Request $request, $id)
  {
    $request->validate([
      'class_level' => 'required|string|max:20',
      'category' => 'required|string|max:50',
      'item_name' => 'required|string|max:255',
      'assessment_type' => 'required|in:rating,pages',
      'total_pages' => 'nullable|integer|min:1',
      'description' => 'nullable|string|max:1000',
      'sort_order' => 'nullable|integer|min:0'
    ], [
      'class_level.required' => 'Kelas harus dipilih',
      'category.required' => 'Kategori harus dipilih',
      'item_name.required' => 'Nama target harus diisi',
      'assessment_type.required' => 'Jenis penilaian harus dipilih',
      'total_pages.min' => 'Total halaman minimal 1',
      'description.max' => 'Deskripsi maksimal 1000 karakter'
    ]);

    try {
      $target = KurikulumTarget::findOrFail($id);

      // Check duplicate (exclude current record) - INI TAMBAHAN BARU
      $exists = KurikulumTarget::where('class_level', $request->class_level)
        ->where('category', $request->category)
        ->where('item_name', $request->item_name)
        ->where('id', '!=', $id)
        ->exists();

      if ($exists) {
        return response()->json([
          'success' => false,
          'message' => 'Target dengan nama yang sama sudah ada di kelas dan kategori ini'
        ], 422);
      }

      $target->update($request->all());

      return response()->json([
        'success' => true,
        'message' => 'Target berhasil diperbarui'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui target: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete Data Kurikulum Target
   */
  public function destroyDataKurikulum($id)
  {
    try {
      $target = KurikulumTarget::findOrFail($id);

      // Check if target has progress data - INI TAMBAHAN BARU
      $hasProgress = KurikulumProgress::where('class_level', $target->class_level)
        ->where('category', $target->category)
        ->where('item_name', $target->item_name)
        ->exists();

      if ($hasProgress) {
        return response()->json([
          'success' => false,
          'message' => 'Target tidak dapat dihapus karena sudah ada data pencapaian generus. Gunakan fitur non-aktifkan jika ingin menyembunyikan.'
        ], 400);
      }

      $target->delete();

      return response()->json([
        'success' => true,
        'message' => 'Target berhasil dihapus'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal menghapus target: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Hitung progress per kelas
   */
  private function calculateClassProgress($generationId, $allTargets)
  {
    $classProgress = [];

    foreach ($allTargets as $classLevel => $targets) {
      $totalTargets = $targets->count();
      if ($totalTargets == 0) {
        $classProgress[$classLevel] = 0;
        continue;
      }

      $progressData = KurikulumProgress::where('generation_id', $generationId)
        ->where('class_level', $classLevel)
        ->get();

      $totalPercentage = 0;
      $completedTargets = 0;

      foreach ($progressData as $progress) {
        if ($progress->assessment_type == 'rating') {
          $totalPercentage += $progress->percentage ?? 0;
          if ($progress->percentage > 0) $completedTargets++;
        } else {
          $totalPercentage += $progress->page_percentage ?? 0;
          if ($progress->page_percentage > 0) $completedTargets++;
        }
      }

      $classProgress[$classLevel] = $totalTargets > 0 ? round($totalPercentage / $totalTargets, 2) : 0;
    }

    return $classProgress;
  }

  /**
   * Update single progress item
   */
  private function updateSingleProgress($generation, $classLevel, $progressData)
  {
    $progress = KurikulumProgress::updateOrCreate(
      [
        'generation_id' => $generation->id,
        'class_level' => $classLevel,
        'category' => $progressData['category'],
        'item_name' => $progressData['item_name']
      ],
      [
        'assessment_type' => $progressData['assessment_type'],
        'updated_by' => Auth::id()
      ]
    );

    if ($progressData['assessment_type'] == 'rating') {
      $rating = $progressData['rating'] ?? null;
      $percentage = $this->getRatingPercentage($rating);

      $progress->update([
        'rating' => $rating,
        'percentage' => $percentage,
        'completed_pages' => null,
        'total_pages' => null,
        'page_percentage' => null
      ]);
    } else {
      $completedPages = $progressData['completed_pages'] ?? 0;
      $totalPages = $progressData['total_pages'] ?? 1;
      $pagePercentage = $totalPages > 0 ? round(($completedPages / $totalPages) * 100, 2) : 0;

      $progress->update([
        'rating' => null,
        'percentage' => null,
        'completed_pages' => $completedPages,
        'total_pages' => $totalPages,
        'page_percentage' => $pagePercentage
      ]);
    }
  }



  /**
   * Convert rating ke percentage
   */

  public function getClassStructure()
  {
    return [
      'CABERAWIT' => [
        'name' => 'Caberawit',
        'type' => 'multiple',
        'classes' => [
          'CABERAWIT_A' => 'Kelas A (TK-PAUD)',
          'CABERAWIT_B' => 'Kelas B (SD 1-2)',
          'CABERAWIT_C' => 'Kelas C (SD 3-4)',
          'CABERAWIT_D' => 'Kelas D (SD 5-6)'
        ]
      ],
      'PRAREMAJA' => [
        'name' => 'Pra Remaja',
        'type' => 'multiple',
        'classes' => [
          'PRAREMAJA_1' => 'Kelas 1 (SMP 1)',
          'PRAREMAJA_2' => 'Kelas 2 (SMP 2)',
          'PRAREMAJA_3' => 'Kelas 3 (SMP 3)'
        ]
      ],
      'REMAJA' => [
        'name' => 'Remaja',
        'type' => 'multiple',
        'classes' => [
          'REMAJA_1' => 'Kelas 1 (SMA 1)',
          'REMAJA_2' => 'Kelas 2 (SMA 2)',
          'REMAJA_3' => 'Kelas 3 (SMA 3)'
        ]
      ],
      'PRANIKAH' => [
        'name' => 'Pranikah (Usman)',
        'type' => 'multiple',
        'classes' => [
          'PRANIKAH1' => 'Kelas 1 (Usia 19-20)',
          'PRANIKAH2' => 'Kelas 2 (Usia 21-24)',
          'PRANIKAH3' => 'Kelas 3 (Usia 25-27)',
          'PRANIKAH4' => 'Kelas 4 (Usia 27-30)'
        ]
      ]
    ];
  }

  public function getSubClasses(Request $request)
  {
    $jenjang = $request->jenjang;
    $classStructure = $this->getClassStructure();

    if (!isset($classStructure[$jenjang])) {
      return response()->json([
        'success' => false,
        'message' => 'Jenjang tidak ditemukan'
      ]);
    }

    $data = $classStructure[$jenjang];

    return response()->json([
      'success' => true,
      'type' => $data['type'],
      'classes' => $data['classes'] ?? []
    ]);
  }

  public function saveProgress(Request $request, Generation $generation)
  {
    $request->validate([
      'class_level' => 'required|string',
      'targets' => 'required|array',
      'targets.*.category' => 'required|string',
      'targets.*.item_name' => 'required|string',
      'targets.*.assessment_type' => 'required|in:rating,pages',
      'targets.*.rating' => 'nullable|in:,A,B,C,D',
      'targets.*.completed_pages' => 'nullable|integer|min:0',
      'targets.*.total_pages' => 'nullable|integer|min:1'
    ]);

    DB::beginTransaction();

    try {
      // VALIDASI TAMBAHAN untuk Pages Input
      foreach ($request->targets as $index => $targetData) {
        if ($targetData['assessment_type'] === 'pages') {
          $completedPages = intval($targetData['completed_pages'] ?? 0);
          $totalPages = intval($targetData['total_pages'] ?? 1);

          // Validasi completed_pages tidak boleh lebih dari total_pages
          if ($completedPages > $totalPages) {
            throw new \Exception("Target item: {$targetData['item_name']} - Halaman selesai ({$completedPages}) tidak boleh lebih dari total halaman ({$totalPages})");
          }
        }
      }

      foreach ($request->targets as $targetData) {
        $this->updateOrCreateProgress($generation, $request->class_level, $targetData);
      }

      DB::commit();

      // Hitung ulang progress SEMUA kelas untuk response
      $allTargets = KurikulumTarget::where('is_active', true)
        ->orderBy('class_level')
        ->orderBy('category')
        ->orderBy('sort_order')
        ->get()
        ->groupBy('class_level');

      $classProgress = $this->calculateClassProgress($generation->id, $allTargets);

      // TAMBAHAN: Kirim juga category progress untuk kelas yang disave
      $categoryProgress = $this->calculateCategoryProgress($generation->id, $request->class_level);

      return response()->json([
        'success' => true,
        'message' => 'Progress berhasil disimpan',
        'class_progress' => $classProgress,
        'category_progress' => $categoryProgress,
        'current_class' => $request->class_level
      ]);
    } catch (\Exception $e) {
      DB::rollback();

      return response()->json([
        'success' => false,
        'message' => 'Gagal menyimpan progress: ' . $e->getMessage()
      ], 500);
    }
  }

  private function calculateCategoryProgress($generationId, $classLevel)
  {
    $targets = KurikulumTarget::where('class_level', $classLevel)
      ->where('is_active', true)
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');

    $categoryProgress = [];

    foreach ($targets as $category => $categoryTargets) {
      $totalTargets = $categoryTargets->count();
      if ($totalTargets == 0) {
        $categoryProgress[$category] = 0;
        continue;
      }

      $progressData = KurikulumProgress::where('generation_id', $generationId)
        ->where('class_level', $classLevel)
        ->where('category', $category)
        ->get();

      $totalPercentage = 0;

      foreach ($progressData as $progress) {
        if ($progress->assessment_type == 'rating') {
          $totalPercentage += $progress->percentage ?? 0;
        } else {
          $totalPercentage += $progress->page_percentage ?? 0;
        }
      }

      $categoryProgress[$category] = $totalTargets > 0 ? round($totalPercentage / $totalTargets, 2) : 0;
    }

    return $categoryProgress;
  }

  public function resetClassProgress(Request $request, Generation $generation)
  {
    $request->validate([
      'class_level' => 'required|string'
    ]);

    DB::beginTransaction();

    try {
      KurikulumProgress::where('generation_id', $generation->id)
        ->where('class_level', $request->class_level)
        ->delete();

      DB::commit();

      // Hitung ulang progress SEMUA kelas untuk response
      $allTargets = KurikulumTarget::where('is_active', true)
        ->orderBy('class_level')
        ->orderBy('category')
        ->orderBy('sort_order')
        ->get()
        ->groupBy('class_level');

      $classProgress = $this->calculateClassProgress($generation->id, $allTargets);

      // TAMBAHAN: Reset category progress juga
      $categoryProgress = $this->calculateCategoryProgress($generation->id, $request->class_level);

      return response()->json([
        'success' => true,
        'message' => 'Progress kelas berhasil direset',
        'class_progress' => $classProgress,
        'category_progress' => $categoryProgress,
        'current_class' => $request->class_level
      ]);
    } catch (\Exception $e) {
      DB::rollback();

      return response()->json([
        'success' => false,
        'message' => 'Gagal reset progress: ' . $e->getMessage()
      ], 500);
    }
  }

  private function updateOrCreateProgress($generation, $classLevel, $targetData)
  {
    try {
      // Cari atau buat progress record
      $progress = KurikulumProgress::updateOrCreate(
        [
          'generation_id' => $generation->id,
          'class_level' => $classLevel,
          'category' => $targetData['category'],
          'item_name' => $targetData['item_name']
        ],
        [
          'assessment_type' => $targetData['assessment_type'],
          'updated_by' => Auth::id()
        ]
      );

      if ($targetData['assessment_type'] == 'rating') {
        // Handle rating assessment
        $rating = $targetData['rating'] ?? '';
        $percentage = $this->getRatingPercentage($rating);

        $progress->update([
          'rating' => $rating === '' ? null : $rating,
          'percentage' => $percentage,
          'completed_pages' => null,
          'total_pages' => null,
          'page_percentage' => null
        ]);
      } else {
        // Handle pages assessment
        $completedPages = intval($targetData['completed_pages'] ?? 0);
        $totalPages = intval($targetData['total_pages'] ?? 1);

        // VALIDASI: completed_pages tidak boleh lebih dari total_pages
        if ($completedPages > $totalPages) {
          throw new \Exception("Item '{$targetData['item_name']}': Halaman selesai ({$completedPages}) tidak boleh lebih dari total halaman ({$totalPages})");
        }

        $pagePercentage = $totalPages > 0 ? round(($completedPages / $totalPages) * 100, 2) : 0;

        $progress->update([
          'rating' => null,
          'percentage' => null,
          'completed_pages' => $completedPages,
          'total_pages' => $totalPages,
          'page_percentage' => $pagePercentage
        ]);
      }

      return $progress;
    } catch (\Exception $e) {
      \Log::error('Error in updateOrCreateProgress: ' . $e->getMessage(), [
        'generation_id' => $generation->id,
        'class_level' => $classLevel,
        'target_data' => $targetData
      ]);
      throw $e;
    }
  }

  private function getRatingPercentage($rating)
  {
    $ratingMap = [
      'A' => 100,
      'B' => 75,
      'C' => 50,
      'D' => 25
    ];

    return $ratingMap[$rating] ?? 0;
  }

  public function getTarget($id)
  {
    try {
      $target = KurikulumTarget::findOrFail($id);
      return response()->json([
        'success' => true,
        'target' => $target
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Target tidak ditemukan'
      ], 404);
    }
  }

  public function toggleActiveTarget($id)
  {
    try {
      $target = KurikulumTarget::findOrFail($id);
      $target->update(['is_active' => !$target->is_active]);

      $status = $target->is_active ? 'diaktifkan' : 'dinonaktifkan';

      return response()->json([
        'success' => true,
        'message' => "Target berhasil {$status}",
        'is_active' => $target->is_active
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal mengubah status: ' . $e->getMessage()
      ], 500);
    }
  }

  public function bulkDeleteTargets(Request $request)
  {
    $request->validate([
      'target_ids' => 'required|array',
      'target_ids.*' => 'integer|exists:kurikulum_targets,id'
    ]);

    try {
      $targets = KurikulumTarget::whereIn('id', $request->target_ids)->get();
      $deletedCount = 0;
      $skippedCount = 0;

      foreach ($targets as $target) {
        // Check if has progress
        $hasProgress = KurikulumProgress::where('class_level', $target->class_level)
          ->where('category', $target->category)
          ->where('item_name', $target->item_name)
          ->exists();

        if (!$hasProgress) {
          $target->delete();
          $deletedCount++;
        } else {
          $skippedCount++;
        }
      }

      $message = "Berhasil menghapus {$deletedCount} target.";
      if ($skippedCount > 0) {
        $message .= " {$skippedCount} target dilewati karena sudah ada data pencapaian.";
      }

      return response()->json([
        'success' => true,
        'message' => $message,
        'deleted_count' => $deletedCount,
        'skipped_count' => $skippedCount
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal menghapus target: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Halaman Target Kurikulum - INDEX
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function targetKurikulum(Request $request)
  {
    // PERBAIKAN: Hapus filtering tahun ajaran, target kurikulum adalah standar
    $classLevels = KurikulumTarget::where('is_active', true)
      // HAPUS: ->byTahunAjaran($currentTahunAjaran)
      ->distinct('class_level')
      ->orderByRaw("CASE 
      WHEN class_level = 'CABERAWIT_A' THEN 1
      WHEN class_level = 'CABERAWIT_B' THEN 2
      WHEN class_level = 'CABERAWIT_C' THEN 3
      WHEN class_level = 'CABERAWIT_D' THEN 4
      WHEN class_level = 'PRAREMAJA_1' THEN 5
      WHEN class_level = 'PRAREMAJA_2' THEN 6
      WHEN class_level = 'PRAREMAJA_3' THEN 7
      WHEN class_level = 'REMAJA_1' THEN 8
      WHEN class_level = 'REMAJA_2' THEN 9
      WHEN class_level = 'REMAJA_3' THEN 10
      WHEN class_level = 'PRANIKAH1' THEN 11
      WHEN class_level = 'PRANIKAH2' THEN 12
      WHEN class_level = 'PRANIKAH3' THEN 13
      WHEN class_level = 'PRANIKAH4' THEN 14
      ELSE 99
    END")
      ->pluck('class_level');

    // PERBAIKAN: Hapus variable tahun ajaran yang tidak diperlukan
    // HAPUS: $currentTahunAjaran = $request->get('tahun_ajaran', KurikulumTarget::getCurrentTahunAjaran());
    // HAPUS: $availableTahunAjaran = KurikulumTarget::getAvailableTahunAjaran();

    $classLevelNames = [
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

    // Check if user can edit (superadmin or admindaerah)
    $canEdit = auth()->user()->hasRole(['superadmin', 'admindaerah']);

    // PERBAIKAN: Hapus variable tahun ajaran dari compact
    return view('kurikulum.target-kurikulum.index', compact(
      'classLevels',
      'classLevelNames',
      'canEdit'
      // HAPUS: 'currentTahunAjaran',
      // HAPUS: 'availableTahunAjaran',
    ));
  }

  /**
   * Detail Target Kurikulum per Kelas
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function showTargetKurikulum($classLevel)
  {
    // PERBAIKAN: Hapus filtering tahun ajaran
    $targets = KurikulumTarget::where('class_level', $classLevel)
      ->where('is_active', true)
      // HAPUS: ->byTahunAjaran($currentTahunAjaran)
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');

    // Separate by semester
    $semester1Targets = [];
    $semester2Targets = [];
    $unassignedTargets = [];

    foreach ($targets as $category => $categoryTargets) {
      foreach ($categoryTargets as $target) {
        if ($target->semester == 1) {
          $semester1Targets[$category][] = $target;
        } elseif ($target->semester == 2) {
          $semester2Targets[$category][] = $target;
        } else {
          $unassignedTargets[$category][] = $target;
        }
      }
    }

    // Category names
    $categoryNames = [
      'bacaan_quran' => '📖 Bacaan Al Qur\'an',
      'hafalan_surat' => '📿 Hafalan Surat',
      'hafalan_doa' => '🤲 Hafalan Doa',
      'hafalan_ayat' => '📜 Hafalan Ayat',
      'hafalan_dalil' => '📋 Hafalan Dalil',
      'makna_quran' => '📚 Makna Al Qur\'an',
      'makna_hadist' => '📖 Makna Hadist'
    ];

    // Class level display name
    $classLevelNames = [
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

    $classLevelName = $classLevelNames[$classLevel] ?? $classLevel;

    // Check if user can edit (superadmin or admindaerah)
    $canEdit = auth()->user()->hasRole(['superadmin', 'admindaerah']);

    // PERBAIKAN: Hapus variable tahun ajaran dari compact
    return view('kurikulum.target-kurikulum.show', compact(
      'classLevel',
      'classLevelName',
      'semester1Targets',
      'semester2Targets',
      'unassignedTargets',
      'categoryNames',
      'canEdit'
      // HAPUS: 'currentTahunAjaran',
    ));
  }

  /**
   * Get Target Kurikulum Data (AJAX)
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function getTargetKurikulumData($classLevel)
  {
    $semester = request('semester');
    // HAPUS: $tahunAjaran = request('tahun_ajaran', KurikulumTarget::getCurrentTahunAjaran());

    $query = KurikulumTarget::where('class_level', $classLevel)
      ->where('is_active', true);
    // HAPUS: ->byTahunAjaran($tahunAjaran);

    if ($semester) {
      $query->bySemester($semester);
    }

    $targets = $query->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');

    $categoryNames = [
      'bacaan_quran' => '📖 Bacaan Al Qur\'an',
      'hafalan_surat' => '📿 Hafalan Surat',
      'hafalan_doa' => '🤲 Hafalan Doa',
      'hafalan_ayat' => '📜 Hafalan Ayat',
      'hafalan_dalil' => '📋 Hafalan Dalil',
      'makna_quran' => '📚 Makna Al Qur\'an',
      'makna_hadist' => '📖 Makna Hadist'
    ];

    return response()->json([
      'success' => true,
      'targets' => $targets,
      'category_names' => $categoryNames
    ]);
  }

  /**
   * Update Semester untuk Target (EDIT MODE)
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function updateTargetSemester(Request $request, $id)
  {
    $request->validate([
      'semester' => 'nullable|in:1,2'
    ]);

    try {
      $target = KurikulumTarget::findOrFail($id);
      $target->update([
        'semester' => $request->semester
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Semester berhasil diperbarui'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui semester: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Bulk Update Semester (EDIT MODE)
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function bulkUpdateSemester(Request $request)
  {
    $request->validate([
      'target_ids' => 'required|array',
      'target_ids.*' => 'exists:kurikulum_targets,id',
      'semester' => 'nullable|in:1,2'
    ]);

    try {
      KurikulumTarget::whereIn('id', $request->target_ids)
        ->update(['semester' => $request->semester]);

      return response()->json([
        'success' => true,
        'message' => 'Semester berhasil diperbarui untuk ' . count($request->target_ids) . ' target'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui semester: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update Tahun Ajaran (EDIT MODE)
   * TAMBAHAN BARU - COPY PASTE SELURUH METHOD INI
   */
  public function updateTahunAjaran(Request $request)
  {
    $request->validate([
      'tahun_ajaran_baru' => 'required|string|max:20',
      'class_level' => 'required|string'
    ]);

    try {
      // Update semua target di kelas ini ke tahun ajaran baru
      KurikulumTarget::where('class_level', $request->class_level)
        ->update(['tahun_ajaran' => $request->tahun_ajaran_baru]);

      return response()->json([
        'success' => true,
        'message' => 'Tahun ajaran berhasil diperbarui'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal memperbarui tahun ajaran: ' . $e->getMessage()
      ], 500);
    }
  }
}
