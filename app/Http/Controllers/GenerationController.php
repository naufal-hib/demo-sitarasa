<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use App\Imports\GenerationsImport;
use App\Models\GenerusDeletionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Cache;
use App\Exports\GenerationTemplateExport;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class GenerationController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $search = $request->input('search');
    $villageId = $request->input('village_id');
    $groupId = $request->input('group_id');
    $levelId = $request->input('level_id');
    $statusFilter = $request->input('status');
    $ketStatusId = $request->input('ket_status_id');

    // Query dasar
    $query = Generation::with(['group', 'village', 'level', 'status']);

    // Filter pencarian berdasarkan nama atau NIG
    if ($search) {
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%{$search}%")
          ->orWhere('NIG', 'like', "%{$search}%");
      });
    }

    // Filter berdasarkan desa
    if ($villageId) {
      $query->where('village_id', $villageId);
    }

    // Filter berdasarkan kelompok
    if ($groupId) {
      $query->where('group_id', $groupId);
    }

    // Filter berdasarkan jenjang/level
    if ($levelId) {
      $query->where('level_id', $levelId);
    }

    // Filter berdasarkan status
    if ($statusFilter) {
      $query->whereHas('status', function ($q) use ($statusFilter) {
        $q->where('status', $statusFilter);
      });
    }

    // Filter berdasarkan keterangan status
    if ($ketStatusId) {
      $query->where('status_id', $ketStatusId);
    }

    // Hitung total data sebelum pagination
    $totalGenerus = $query->count();

    // Ambil data dengan pagination
    $generations = $query->paginate(8);

    // Load data untuk filter
    $villages = Village::all();
    $levels = Level::all();
    $statuses = Status::select('status')->distinct()->get();

    // Ambil kelompok berdasarkan desa yang dipilih (jika ada)
    $groups = $villageId ?
      Group::where('village_id', $villageId)->get() :
      collect([]);

    // Ambil keterangan status berdasarkan status yang dipilih (jika ada)
    $ketStatuses = $statusFilter ?
      Status::where('status', $statusFilter)->get() :
      collect([]);

    $filterInfo = $this->generateFilterInfo($request, $villages, $groups, $levels, $statuses, $ketStatuses);

    return view('generation.semua-generus.index', [
      'title' => 'Data Generus',
      'generations' => $generations,
      'villages' => $villages,
      'groups' => $groups,
      'levels' => $levels,
      'statuses' => $statuses,
      'ketStatuses' => $ketStatuses,
      'totalGenerus' => $totalGenerus,
      'filterInfo' => $filterInfo,
      'filters' => [
        'search' => $search,
        'village_id' => $villageId,
        'group_id' => $groupId,
        'level_id' => $levelId,
        'status' => $statusFilter,
        'ket_status_id' => $ketStatusId
      ]
    ]);
  }

  private function generateFilterInfo($request, $villages, $groups, $levels, $statuses, $ketStatuses)
  {
    $filterParts = [];

    // Village filter info
    if ($request->input('village_id')) {
      $village = $villages->where('id', $request->input('village_id'))->first();
      if ($village) {
        $filterParts[] = "Desa: {$village->village}";
      }
    }

    // Group filter info
    if ($request->input('group_id')) {
      $group = $groups->where('id', $request->input('group_id'))->first();
      if ($group) {
        $filterParts[] = "Kelompok: {$group->group}";
      }
    }

    // Level filter info
    if ($request->input('level_id')) {
      $level = $levels->where('id', $request->input('level_id'))->first();
      if ($level) {
        $filterParts[] = "Jenjang: {$level->level}";
      }
    }

    // Status filter info
    if ($request->input('status')) {
      $filterParts[] = "Status: {$request->input('status')}";
    }

    // Ket Status filter info
    if ($request->input('ket_status_id')) {
      $ketStatus = $ketStatuses->where('id', $request->input('ket_status_id'))->first();
      if ($ketStatus) {
        $filterParts[] = "Keterangan Status: {$ketStatus->ket_status}";
      }
    }

    if (!empty($filterParts)) {
      return "Filter: " . implode(', ', $filterParts);
    }

    return "";
  }

  public function ajuan(Request $request)
  {
    // TANPA CACHE - Data realtime
    $query = PengajuanUpdate::with([
      'generation' => function ($q) {
        $q->select('id', 'name', 'level_id', 'village_id', 'group_id', 'status_id')
          ->with([
            'level:id,level',
            'village:id,village',
            'group:id,group',
            'status:id,status,ket_status'
          ]);
      },
      'user:id,name',
      'jenjang:id,level',
      'village:id,village',
      'group:id,group',
      'ketstatus:id,status,ket_status'
    ]);

    // Search
    if ($request->has('search')) {
      $search = $request->input('search');
      $query->where(function ($q) use ($search) {
        $q->whereHas('generation', function ($q) use ($search) {
          $q->where('name', 'like', "%{$search}%");
        })->orWhere('jenis_pengajuan', 'like', "%{$search}%");
      });
    }

    // Filter by status
    if ($request->has('status') && $request->status != '') {
      $query->where('status_pengajuan', $request->input('status'));
    }

    // Filter by jenis pengajuan
    if ($request->has('jenis_pengajuan') && $request->jenis_pengajuan != '') {
      $query->where('jenis_pengajuan', $request->input('jenis_pengajuan'));
    }

    // TAMBAHAN: Handle per_page
    $perPage = $request->get('per_page', 8);
    $allowedPerPage = [5, 8, 10, 15, 20, 25, 50];

    if (!in_array($perPage, $allowedPerPage)) {
      $perPage = 8;
    }

    $pengajuans = $query->latest()->paginate($perPage)->appends($request->query());

    // Realtime count - tanpa cache
    $pendingCount = PengajuanUpdate::where('status_pengajuan', 'pending')->count();

    $statusCounts = [
      'pending' => PengajuanUpdate::where('status_pengajuan', 'pending')->count(),
      'approved' => PengajuanUpdate::where('status_pengajuan', 'approved')->count(),
      'rejected' => PengajuanUpdate::where('status_pengajuan', 'rejected')->count(),
    ];

    $jenisPengajuan = PengajuanUpdate::distinct()->pluck('jenis_pengajuan');

    return view('generation.semua-generus.ajuan', compact('pengajuans', 'pendingCount', 'jenisPengajuan', 'statusCounts'));
  }

  public function detail($id)
  {
    $pengajuan = PengajuanUpdate::with([
      'generation',
      'generation.level',
      'generation.village',
      'generation.group',
      'jenjang',
      'village',
      'group',
      'ketstatus'
    ])->findOrFail($id);

    return response()->json($pengajuan);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('generation.semua-generus.create', [
      'title' => 'Buat Data Generus',
      'villages' => Village::all(),
      'levels' => Level::all(),
      'statuses' => Status::select('status')->distinct()->get(),
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $validatedData = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'born_date' => 'required|date',
      'gender' => 'required|in:L,P',
      'village_id' => 'required|exists:villages,id',
      'group_id' => 'required|exists:groups,id',
      'level_id' => 'required|exists:levels,id',
      'status_id' => 'required|exists:statuses,id',
      'whatsapp' => [
        'nullable',
        'regex:/^62[8][0-9]{9,11}$/'
      ],
    ]);

    $generation = Generation::create($validatedData);

    if ($generation) {
      return response()->json(['success' => true]);
    } else {
      return response()->json(['success' => false, 'message' => 'Gagal menyimpan data']);
    }
  }

  // Di GenerationController import method
  public function import(Request $request)
  {
    // Validasi file (support xlsx, csv, dan txt)
    $request->validate([
      'file' => 'required|file|mimes:xlsx,csv,txt|max:5120' // Batasi ukuran file hingga 5MB
    ], [
      'file.required' => 'File tidak boleh kosong',
      'file.file' => 'Upload harus berupa file',
      'file.mimes' => 'Format file harus xlsx, csv, atau txt',
      'file.max' => 'Ukuran file maksimal 5MB'
    ]);

    try {
      $file = $request->file('file');
      $import = new GenerationsImport();

      // Impor file menggunakan Laravel Excel dengan penanganan error khusus
      try {
        Excel::import($import, $file);
      } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
        // Tangani error validasi Laravel Excel
        $failures = $e->failures();
        $errors = [];

        foreach ($failures as $failure) {
          $rowNumber = $failure->row() + 1; // Laravel Excel menghitung dari 0, tambahkan 1 untuk user-friendly
          $errors[] = "Baris {$rowNumber}: " . implode(', ', $failure->errors());
        }

        return response()->json([
          'success' => false,
          'message' => 'Terdapat kesalahan dalam file yang diupload',
          'errors' => $errors
        ], 422);
      } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
        // Tangani error PhpSpreadsheet
        Log::error('PhpSpreadsheet error: ' . $e->getMessage());
        return response()->json([
          'success' => false,
          'message' => 'Format file tidak valid atau rusak',
          'errors' => ['Pastikan file Excel Anda tidak rusak dan menggunakan format yang benar']
        ], 422);
      }

      // Cek apakah ada error atau duplikasi
      if ($import->hasIssues()) {
        $errors = $import->getErrors();
        $duplicates = $import->getDuplicates();

        $allIssues = [];

        // Format pesan error
        if (!empty($errors)) {
          $allIssues[] = '<strong class="text-red-600 dark:text-red-400">Kesalahan Format atau Referensi:</strong>';
          foreach ($errors as $error) {
            $allIssues[] = $error;
          }
        }

        // Format pesan duplikasi
        if (!empty($duplicates)) {
          if (!empty($errors)) {
            $allIssues[] = '<hr class="my-3">';
          }
          $allIssues[] = '<strong class="text-yellow-600 dark:text-yellow-400">Data Duplikat:</strong>';
          foreach ($duplicates as $duplicate) {
            $allIssues[] = $duplicate;
          }
        }

        $messageText = count($errors) > 0 ?
          'Import gagal karena ada kesalahan data. Harap perbaiki file Anda dan coba lagi.' :
          'Import gagal karena ada data yang sudah ada dalam database. Harap periksa data duplikat.';

        return response()->json([
          'success' => false,
          'message' => $messageText,
          'errors' => $allIssues
        ], 422);
      }

      // Jika data kosong (tidak ada baris valid)
      if (empty($import->getData())) {
        return response()->json([
          'success' => false,
          'message' => 'Tidak ada data valid yang dapat diimpor',
          'errors' => ['File tidak berisi data yang valid atau semua baris kosong/tidak sesuai format']
        ], 422);
      }

      // Jika tidak ada issue, lanjut menyimpan data
      $data = $import->getData();

      // Simpan data dalam transaksi database
      DB::beginTransaction();
      try {
        foreach ($data as $item) {
          $generation = new Generation();
          foreach ($item as $key => $value) {
            if ($key !== 'rowNumber') {
              $generation->$key = $value;
            }
          }
          $generation->save();
        }
        DB::commit();

        return response()->json([
          'success' => true,
          'message' => count($data) . ' data generus berhasil diimpor'
        ]);
      } catch (\Exception $e) {
        DB::rollback();
        Log::error('Error saat menyimpan data import: ' . $e->getMessage());
        return response()->json([
          'success' => false,
          'message' => 'Gagal menyimpan data ke database',
          'errors' => ['Detail error: ' . $e->getMessage()]
        ], 500);
      }
    } catch (\Exception $e) {
      Log::error('Error saat import data: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Gagal memproses file',
        'errors' => ['Detail error: ' . $e->getMessage()]
      ], 500);
    }
  }

  // Metode helper untuk konversi tanggal
  private function convertDate($date)
  {
    // Konversi format tanggal dari DD/MM/YYYY ke YYYY-MM-DD
    $parts = explode('/', $date);
    return count($parts) == 3 ?
      $parts[2] . '-' . $parts[1] . '-' . $parts[0] :
      $date;
  }

  /**
   * Display the specified resource.
   */
  public function show(Generation $generation)
  {
    $generation->gender = $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan';
    return view('generation.semua-generus.show', [
      'title' => 'Detail Data Generus',
      'generation' => $generation,
    ]);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Generation $generation)
  {
    $selectedStatus = Status::find($generation->status_id);
    return view('generation.semua-generus.edit', [
      'title' => 'Edit Data Generus',
      'villages' => Village::all(),
      'levels' => Level::all(),
      'groups' => Group::where('village_id', $generation->village_id)->get(),
      'statuses' => Status::select('status')->distinct()->get(),
      'generation' => $generation,
      'selectedStatus' => $selectedStatus ? $selectedStatus->status : null,
    ]);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Generation $generation)
  {
    $validatedData = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'born_date' => 'required|date',
      'gender' => 'required|in:L,P',
      'whatsapp' => [
        'nullable',
        'regex:/^62[8][0-9]{9,11}$/'
      ],
      'village_id' => 'required|exists:villages,id',
      'group_id' => 'required|exists:groups,id',
      'level_id' => 'required|exists:levels,id',
      'status_id' => 'required|exists:statuses,id',
    ]);

    $generation->update($validatedData);
    return redirect()->route('generations.index')->with('success', 'Data generus berhasil diperbarui.');
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Request $request, $uuid)
  {
    try {
      // Cari model berdasarkan UUID
      $generation = Generation::where('uuid', $uuid)->firstOrFail();

      // Simpan parameter filter saat ini
      $filterParams = $request->only(['search', 'village_id', 'group_id', 'level_id', 'status', 'ket_status_id']);

      // Hapus data
      $generation->delete();

      // Redirect dengan menambahkan parameter filter
      return redirect()->route('generations.index', $filterParams)
        ->with('success', 'Data generasi berhasil dihapus.');
    } catch (\Exception $e) {
      return redirect()->back()
        ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
    }
  }

  public function approve(Request $request, $id)
  {
    DB::beginTransaction();
    try {
      $pengajuan = PengajuanUpdate::findOrFail($id);

      // BARU: Handle Hapus Generus
      if ($pengajuan->jenis_pengajuan === 'Hapus Generus') {
        // Validasi data pengajuan hapus
        if (!$pengajuan->generation_id) {
          throw new \Exception('ID Generus tidak ditemukan dalam pengajuan');
        }

        if (!$pengajuan->alasan_hapus) {
          throw new \Exception('Alasan penghapusan tidak ditemukan dalam pengajuan');
        }

        $generus = Generation::findOrFail($pengajuan->generation_id);

        // Validasi apakah generus masih aktif (belum soft deleted)
        if ($generus->trashed()) {
          throw new \Exception('Generus sudah terhapus sebelumnya');
        }

        // Prepare deletion reason
        $deletionReason = match ($pengajuan->alasan_hapus) {
          'menikah' => 'Generus Sudah Menikah',
          'pindah_daerah_lain' => 'Generus Pindah Sambung Ke Daerah Lain',
          'lainnya' => 'Alasan Lainnya',
          default => $pengajuan->alasan_hapus
        };

        $deletionReasonDetail = null;
        if ($pengajuan->alasan_hapus === 'lainnya' && $pengajuan->alasan_hapus_detail) {
          $deletionReasonDetail = $pengajuan->alasan_hapus_detail;
        }

        // Log deletion BEFORE deleting (untuk tracking)
        $deletionLog = GenerusDeletionLog::create([
          'generation_id' => $generus->id,
          'pengajuan_id' => $pengajuan->id,
          'action' => 'deleted',
          'reason' => $deletionReason,
          'reason_detail' => $deletionReasonDetail,
          'performed_by' => Auth::id(),
          'additional_notes' => "Dihapus melalui pengajuan dari user {$pengajuan->user->name} dengan alasan: {$deletionReason}"
        ]);

        // Perform soft delete
        $generus->delete();

        // Log the successful deletion
        \Log::info('Generus berhasil dihapus via pengajuan', [
          'generation_id' => $generus->id,
          'generation_name' => $generus->name,
          'generation_NIG' => $generus->NIG,
          'pengajuan_id' => $pengajuan->id,
          'approved_by' => Auth::id(),
          'deletion_log_id' => $deletionLog->id,
          'reason' => $deletionReason
        ]);

        // Update status pengajuan
        $pengajuan->status_pengajuan = 'approved';
        $pengajuan->save();

        DB::commit();

        // Clear ALL related caches
        $this->clearPengajuanCaches();

        // Pertahankan query parameters
        $queryParams = $request->only(['search', 'status', 'jenis_pengajuan', 'per_page', 'page']);

        return redirect()->route('generations.ajuan', $queryParams)
          ->with('success', "Pengajuan penghapusan berhasil disetujui. Generus {$generus->name} ({$generus->NIG}) telah dihapus dari sistem.");
      }

      // EXISTING: Handle other types of pengajuan (Tambah Generus, Edit Data, etc.)
      if ($pengajuan->jenis_pengajuan === 'Tambah Generus') {
        $validator = Validator::make([
          'name' => $pengajuan->nama_baru,
          'gender' => $pengajuan->gender_baru,
          'born_date' => $pengajuan->tanggal_lahir_baru,
          'whatsapp' => $pengajuan->whatsapp_baru,
          'village_id' => $pengajuan->village_baru,
          'group_id' => $pengajuan->group_baru,
          'level_id' => $pengajuan->jenjang_baru,
          'status_id' => $pengajuan->ket_status_baru,
        ], [
          'name' => 'required|string|min:3|max:255',
          'born_date' => 'required|date',
          'gender' => 'required|in:L,P',
          'village_id' => 'required|exists:villages,id',
          'group_id' => 'required|exists:groups,id',
          'level_id' => 'required|exists:levels,id',
          'status_id' => 'required|exists:statuses,id',
          'whatsapp' => [
            'nullable',
            'regex:/^62[8][0-9]{9,11}$/'
          ]
        ], [
          'name.required' => 'Nama harus diisi',
          'name.min' => 'Nama minimal 3 karakter',
          'name.max' => 'Nama maksimal 255 karakter',
          'born_date.required' => 'Tanggal lahir harus diisi',
          'born_date.date' => 'Format tanggal lahir tidak valid',
          'gender.required' => 'Jenis kelamin harus diisi',
          'gender.in' => 'Jenis kelamin harus L atau P',
          'village_id.required' => 'Desa harus diisi',
          'village_id.exists' => 'Desa tidak ditemukan',
          'group_id.required' => 'Grup harus diisi',
          'group_id.exists' => 'Grup tidak ditemukan',
          'level_id.required' => 'Level harus diisi',
          'level_id.exists' => 'Level tidak ditemukan',
          'status_id.required' => 'Status harus diisi',
          'status_id.exists' => 'Status tidak ditemukan',
          'whatsapp.regex' => 'Format nomor WhatsApp tidak valid (harus diawali 62 dan 8, panjang 11-13 digit)'
        ]);

        if ($validator->fails()) {
          throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
        }

        // Create new generation
        $generation = new Generation($validator->validated());
        if (!$generation->save()) {
          throw new \Exception('Gagal menambahkan data Generus baru');
        }
      } else {
        // Handle existing logic for Edit Data, Naik Kelas, Pindah Sambung
        if (!$pengajuan->generation_id) {
          throw new \Exception('ID Generus tidak ditemukan');
        }

        $generus = Generation::findOrFail($pengajuan->generation_id);

        switch ($pengajuan->jenis_pengajuan) {
          case 'Edit Data Generus':
            $validator = Validator::make([
              'name' => $pengajuan->nama_baru,
              'gender' => $pengajuan->gender_baru,
              'born_date' => $pengajuan->tanggal_lahir_baru,
              'whatsapp' => $pengajuan->whatsapp_baru,
            ], [
              'name' => 'required|string|min:3|max:255',
              'born_date' => 'required|date',
              'gender' => 'required|in:L,P',
              'whatsapp' => [
                'nullable',
                'regex:/^62[8][0-9]{9,11}$/'
              ]
            ]);

            if ($validator->fails()) {
              throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
            }

            $generus->name = $pengajuan->nama_baru;
            $generus->gender = $pengajuan->gender_baru;
            $generus->born_date = $pengajuan->tanggal_lahir_baru;
            $generus->whatsapp = $pengajuan->whatsapp_baru;
            break;

          case 'Naik Kelas':
            $validator = Validator::make([
              'level_id' => $pengajuan->jenjang_baru,
              'status_id' => $pengajuan->ket_status_baru,
            ], [
              'level_id' => 'required|exists:levels,id',
              'status_id' => 'required|exists:statuses,id',
            ]);

            if ($validator->fails()) {
              throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
            }

            $generus->level_id = $pengajuan->jenjang_baru;
            $generus->status_id = $pengajuan->ket_status_baru;
            break;

          case 'Pindah Sambung':
            $validator = Validator::make([
              'village_id' => $pengajuan->village_baru,
              'group_id' => $pengajuan->group_baru,
            ], [
              'village_id' => 'required|exists:villages,id',
              'group_id' => 'required|exists:groups,id',
            ]);

            if ($validator->fails()) {
              throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
            }

            $generus->village_id = $pengajuan->village_baru;
            $generus->group_id = $pengajuan->group_baru;
            break;
        }

        if (!$generus->save()) {
          throw new \Exception('Gagal mengupdate data Generus');
        }
      }

      // Update status pengajuan (for non-delete cases)
      if ($pengajuan->jenis_pengajuan !== 'Hapus Generus') {
        $pengajuan->status_pengajuan = 'approved';
        $pengajuan->save();
      }

      DB::commit();

      // Clear ALL related caches
      $this->clearPengajuanCaches();

      // Pertahankan query parameters
      $queryParams = $request->only(['search', 'status', 'jenis_pengajuan', 'per_page', 'page']);

      return redirect()->route('generations.ajuan', $queryParams)
        ->with('success', 'Pengajuan berhasil disetujui dan data telah diperbarui.');
    } catch (\Exception $e) {
      DB::rollBack();
      Log::error('Error in approve method: ' . $e->getMessage());

      // Pertahankan query parameters bahkan saat error
      $queryParams = $request->only(['search', 'status', 'jenis_pengajuan', 'per_page', 'page']);

      return redirect()->route('generations.ajuan', $queryParams)
        ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
  }

  public function reject(Request $request, $id)
  {
    $pengajuan = PengajuanUpdate::findOrFail($id);
    $pengajuan->status_pengajuan = 'rejected';
    $pengajuan->save();

    // Clear ALL related caches
    $this->clearPengajuanCaches();

    // TAMBAHAN: Pertahankan query parameters
    $queryParams = $request->only(['search', 'status', 'jenis_pengajuan', 'per_page', 'page']);

    return redirect()->route('generations.ajuan', $queryParams)->with('success', 'Pengajuan ditolak.');
  }

  private function clearPengajuanCaches()
  {
    // Clear specific cache keys
    Cache::forget('pengajuan_pending_count');
    Cache::forget('pengajuan_status_counts');
    Cache::forget('jenis_pengajuan_list');

    // Clear paginated results - clear first 10 pages
    for ($i = 1; $i <= 10; $i++) {
      $patterns = [
        'pengajuans_*_page_' . $i,
      ];

      foreach ($patterns as $pattern) {
        // Since we can't use wildcard, we'll clear common combinations
        Cache::forget('pengajuans_' . md5(serialize([]) . '_page_' . $i));
        Cache::forget('pengajuans_' . md5(serialize(['status' => 'pending']) . '_page_' . $i));
        Cache::forget('pengajuans_' . md5(serialize(['status' => 'approved']) . '_page_' . $i));
        Cache::forget('pengajuans_' . md5(serialize(['status' => 'rejected']) . '_page_' . $i));
      }
    }
  }

  public function debugSearch(Request $request)
  {
    Log::info('Search Debug Request', [
      'term' => $request->query('term'),
      'url' => $request->fullUrl(),
      'method' => $request->method()
    ]);

    return response()->json([
      'success' => true,
      'message' => 'Debug route works!',
      'request' => [
        'term' => $request->query('term'),
        'url' => $request->fullUrl(),
        'method' => $request->method()
      ]
    ]);
  }

  public function searchGenerations(Request $request)
  {
    try {
      $term = $request->query('term');
      $villageId = $request->query('village_id'); // Tambahkan parameter village_id

      if (empty($term)) {
        return response()->json([
          'success' => false,
          'message' => 'Search term is required',
          'data' => []
        ]);
      }

      $query = Generation::where(function ($query) use ($term) {
        $query->where('name', 'LIKE', "%{$term}%")
          ->orWhere('NIG', 'LIKE', "%{$term}%");
      })
        ->with(['group', 'village']);

      // Tambahkan filter village jika ada
      if ($villageId) {
        $query->where('village_id', $villageId);
      }

      $generations = $query->paginate(7)
        ->through(function ($generation) {
          return [
            'id' => $generation->id,
            'NIG' => $generation->NIG,
            'name' => $generation->name,
            'group' => [
              'name' => optional($generation->group)->group ?? '-'
            ],
            'village' => [
              'name' => optional($generation->village)->village ?? '-'
            ]
          ];
        });

      return response()->json([
        'success' => true,
        'data' => $generations->items(),
        'pagination' => [
          'current_page' => $generations->currentPage(),
          'last_page' => $generations->lastPage(),
          'per_page' => $generations->perPage(),
          'total' => $generations->total()
        ]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mencari data',
      ], 500);
    }
  }

  public function downloadTemplate()
  {
    // Gunakan export class dari Laravel Excel
    return Excel::download(new GenerationTemplateExport, 'Template_Import_Generus.xlsx');
  }
}
