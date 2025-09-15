<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class GenerusSedesaController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $villageId = $user->village_id;
    $villageName = $user->village->village ?? 'Desa Tidak Ditemukan';
    $search = $request->input('search');
    $groupId = $request->input('group');
    $levelId = $request->input('level');

    $generations = Generation::with(['group', 'village', 'level', 'status'])
      ->whereHas('village', function ($query) use ($villageId) {
        $query->where('id', $villageId);
      })
      ->when($search, function ($query) use ($search) {
        $query->where(function ($q) use ($search) {
          $q->where('name', 'like', "%{$search}%")
            ->orWhere('NIG', 'like', "%{$search}%");
        });
      })
      ->when($groupId, function ($query) use ($groupId) {
        $query->where('group_id', $groupId);
      })
      ->when($levelId, function ($query) use ($levelId) {
        $query->where('level_id', $levelId);
      });

    // Get groups for the village
    $groups = Group::where('village_id', $villageId)->get();

    // Get all generations with their levels in a single query
    $generationCounts = Generation::select('group_id', 'level_id')
      ->whereIn('group_id', $groups->pluck('id'))
      ->with([
        'level:id,level', // Changed from 'name' to 'level'
        'group:id,group'  // Changed from 'name' to 'group'
      ])
      ->get()
      ->groupBy('group_id');

    $chartData = [];

    foreach ($groups as $group) {
      $groupGenerations = $generationCounts->get($group->id, collect([]));

      $chartData[] = [
        'name' => $group->group, // Changed from 'name' to 'group'
        'Caberawit' => $groupGenerations->whereIn('level.level', ['Caberawit'])->count(),
        'Pra_Remaja' => $groupGenerations->whereIn('level.level', ['Pra Remaja'])->count(),
        'Remaja' => $groupGenerations->whereIn('level.level', ['Remaja'])->count(),
        'Usman' => $groupGenerations->whereIn('level.level', ['Usman'])->count(),
        'MT' => $groupGenerations->whereIn('level.level', ['MT'])->count(),
      ];
    }

    // Hitung total per jenjang dan gender
    $levelTotals = Generation::selectRaw('
            levels.level as jenjang,
            SUM(CASE WHEN generations.gender = "L" THEN 1 ELSE 0 END) as L,
            SUM(CASE WHEN generations.gender = "P" THEN 1 ELSE 0 END) as P,
            COUNT(*) as total
        ')
      ->join('levels', 'generations.level_id', '=', 'levels.id')
      ->where('generations.village_id', $villageId)
      ->groupBy('levels.level')
      ->get();

    $totalGenerus = $levelTotals->sum('total');

    return view('generation.generus-sedesa.index', [
      'title' => 'Data Generus',
      'generations' => $generations->paginate(8),
      'groups' => $groups,
      'levels' => Level::all(),
      'statuses' => Status::select('status')->distinct()->get(),
      'selectedGroup' => $groupId,
      'villageName' => $villageName,
      'chartData' => $chartData,
      'levelTotals' => $levelTotals,
      'totalGenerus' => $totalGenerus,
      'groupCount' => $groups->count(),
      'activeTab' => $request->input('tab', 'summary')
    ]);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create($uuid)
  {
    $generation = Generation::where('uuid', $uuid)
      ->with(['group', 'village', 'level', 'status'])
      ->firstOrFail();

    $selectedStatus = Status::find($generation->status_id);

    // Simpan query parameters untuk dikembalikan nanti
    $queryParams = request()->only(['tab', 'search', 'group', 'level', 'page']);

    return view('generation.generus-sedesa.create', [
      'title' => 'Edit Data Generus',
      'villages' => Village::all(),
      'levels' => Level::all(),
      'groups' => Group::where('village_id', $generation->village_id)->get(),
      'statuses' => Status::select('status')->distinct()->get(),
      'generation' => $generation,
      'selectedStatus' => $selectedStatus ? $selectedStatus->status : null,
      'queryParams' => $queryParams, // Pass query params ke view
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request, $uuid = null)  // Accept UUID parameter
  {
    // Dynamic validation rules berdasarkan jenis pengajuan
    $rules = [
      'generation_id' => 'required|exists:generations,id',
      'jenis_pengajuan' => 'required|in:Edit Data Generus,Naik Kelas,Pindah Sambung,Hapus Generus',
    ];

    $messages = [
      'generation_id.required' => 'Data generus harus dipilih.',
      'generation_id.exists' => 'Data generus tidak ditemukan.',
      'jenis_pengajuan.required' => 'Jenis pengajuan harus dipilih.',
      'jenis_pengajuan.in' => 'Jenis pengajuan tidak valid.',
    ];

    // Add conditional rules based on jenis_pengajuan
    switch ($request->jenis_pengajuan) {
      case 'Edit Data Generus':
        $rules = array_merge($rules, [
          'nama_baru' => 'required|string|max:255|min:3',
          'gender_baru' => 'required|in:L,P',
          'tanggal_lahir_baru' => 'required|date',
          'whatsapp_baru' => ['nullable', 'regex:/^62[8][0-9]{9,11}$/'],
        ]);
        $messages = array_merge($messages, [
          'nama_baru.required' => 'Nama harus diisi.',
          'nama_baru.min' => 'Nama minimal 3 karakter.',
          'nama_baru.max' => 'Nama maksimal 255 karakter.',
          'gender_baru.required' => 'Jenis kelamin harus diisi.',
          'gender_baru.in' => 'Jenis kelamin harus L atau P.',
          'tanggal_lahir_baru.required' => 'Tanggal lahir harus diisi.',
          'tanggal_lahir_baru.date' => 'Format tanggal lahir tidak valid.',
          'whatsapp_baru.regex' => 'Format nomor WhatsApp tidak valid (harus diawali 62 dan 8).',
        ]);
        break;

      case 'Naik Kelas':
        $rules = array_merge($rules, [
          'jenjang_baru' => 'required|exists:levels,id',
          'status_baru' => 'required|exists:statuses,status',
          'ket_status_baru' => 'required|exists:statuses,id',
        ]);
        $messages = array_merge($messages, [
          'jenjang_baru.required' => 'Jenjang baru harus dipilih.',
          'jenjang_baru.exists' => 'Jenjang yang dipilih tidak valid.',
          'status_baru.required' => 'Status baru harus dipilih.',
          'status_baru.exists' => 'Status yang dipilih tidak valid.',
          'ket_status_baru.required' => 'Keterangan status baru harus dipilih.',
          'ket_status_baru.exists' => 'Keterangan status yang dipilih tidak valid.',
        ]);
        break;

      case 'Pindah Sambung':
        $rules = array_merge($rules, [
          'village_baru' => 'required|exists:villages,id',
          'group_baru' => 'required|exists:groups,id',
        ]);
        $messages = array_merge($messages, [
          'village_baru.required' => 'Desa baru harus dipilih.',
          'village_baru.exists' => 'Desa yang dipilih tidak valid.',
          'group_baru.required' => 'Kelompok baru harus dipilih.',
          'group_baru.exists' => 'Kelompok yang dipilih tidak valid.',
        ]);
        break;

      case 'Hapus Generus':
        $rules = array_merge($rules, [
          'alasan_hapus' => 'required|in:menikah,pindah_daerah_lain,lainnya',
          'alasan_hapus_detail' => 'nullable|required_if:alasan_hapus,lainnya|string|max:500',
        ]);
        $messages = array_merge($messages, [
          'alasan_hapus.required' => 'Alasan penghapusan harus dipilih.',
          'alasan_hapus.in' => 'Alasan penghapusan tidak valid.',
          'alasan_hapus_detail.required_if' => 'Detail alasan penghapusan harus diisi.',
          'alasan_hapus_detail.string' => 'Detail alasan penghapusan harus berupa text.',
          'alasan_hapus_detail.max' => 'Detail alasan penghapusan maksimal 500 karakter.',
        ]);
        break;
    }

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
      return redirect()->back()
        ->withErrors($validator)
        ->withInput();
    }

    // BARU: Validasi tambahan untuk hapus generus
    if ($request->jenis_pengajuan === 'Hapus Generus') {
      // Cek apakah sudah ada pengajuan hapus pending untuk generus ini
      $existingHapusPending = PengajuanUpdate::where('generation_id', $request->generation_id)
        ->where('jenis_pengajuan', 'Hapus Generus')
        ->where('status_pengajuan', 'pending')
        ->exists();

      if ($existingHapusPending) {
        return redirect()->back()
          ->withErrors(['jenis_pengajuan' => 'Sudah ada pengajuan penghapusan yang sedang menunggu persetujuan untuk generus ini.'])
          ->withInput();
      }

      // Log untuk tracking pengajuan hapus
      $generus = Generation::findOrFail($request->generation_id);
      \Log::info('Pengajuan hapus generus (SEDESA)', [
        'generation_id' => $generus->id,
        'generation_name' => $generus->name,
        'generation_NIG' => $generus->NIG,
        'user_id' => Auth::id(),
        'alasan_hapus' => $request->alasan_hapus,
        'alasan_hapus_detail' => $request->alasan_hapus_detail
      ]);
    }

    try {
      $pengajuan = new PengajuanUpdate();

      // Fill only the relevant fields based on jenis_pengajuan
      $pengajuan->fill($request->only([
        'generation_id',
        'jenis_pengajuan',
        'nama_baru',
        'gender_baru',
        'tanggal_lahir_baru',
        'whatsapp_baru',
        'jenjang_baru',
        'village_baru',
        'group_baru',
        'status_baru',
        'ket_status_baru',
        'alasan_hapus',
        'alasan_hapus_detail'
      ]));

      $pengajuan->user_id = Auth::id();
      $pengajuan->status_pengajuan = 'pending';
      $pengajuan->save();

      $generus = Generation::findOrFail($request->generation_id);
      $generus->touch(); // Update timestamps

      // Clear cache untuk update notifikasi
      Cache::forget('pengajuan_pending_count');

      // Redirect dengan query parameters yang disimpan
      $queryParams = $request->only(['return_tab', 'return_search', 'return_group', 'return_level', 'return_page']);
      $redirectParams = [
        'tab' => $queryParams['return_tab'] ?? 'database',
        'search' => $queryParams['return_search'] ?? '',
        'group' => $queryParams['return_group'] ?? '',
        'level' => $queryParams['return_level'] ?? '',
        'page' => $queryParams['return_page'] ?? ''
      ];

      // Filter out empty values
      $redirectParams = array_filter($redirectParams, function ($value) {
        return $value !== '';
      });

      // Custom success message based on jenis pengajuan
      $successMessages = [
        'Edit Data Generus' => 'Pengajuan edit data generus berhasil disubmit.',
        'Naik Kelas' => 'Pengajuan naik kelas berhasil disubmit.',
        'Pindah Sambung' => 'Pengajuan pindah sambung berhasil disubmit.',
        'Hapus Generus' => 'Pengajuan penghapusan generus berhasil disubmit dan akan ditinjau oleh Superadmin.',
      ];

      $successMessage = $successMessages[$request->jenis_pengajuan] ?? 'Pengajuan berhasil disubmit.';

      return redirect()->route('sedesa.index', $redirectParams)
        ->with('success', $successMessage);
    } catch (\Exception $e) {
      \Log::error('Error in GenerusSedesaController store: ' . $e->getMessage(), [
        'request_data' => $request->all(),
        'user_id' => Auth::id(),
        'line' => $e->getLine(),
        'file' => $e->getFile(),
        'trace' => $e->getTraceAsString()
      ]);

      return redirect()->back()
        ->with('error', 'Terjadi kesalahan pada server: ' . $e->getMessage())
        ->withInput();
    }
  }

  /**
   * Display the specified resource.
   */
  public function show($uuid)
  {
    $generation = Generation::with(['group', 'village', 'level', 'status'])
      ->where('uuid', $uuid)
      ->first();

    if (!$generation) {
      // Jika data generasi tidak ditemukan, Anda dapat menampilkan pesan error atau redirect ke halaman lain
      return redirect()->route('generations.sedesa.index')->with('error', 'Data generasi tidak ditemukan.');
    }

    $generation->gender = $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan';

    return view('generation.generus-sedesa.show', [
      'title' => 'Detail Data Generus',
      'generation' => $generation,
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
  public function destroy(string $id)
  {
    //
  }

  public function createPengajuan()
  {
    $user_village = Auth::user()->village; // Mengambil village dari user yang login

    return view('generation.generus-sedesa.create-pengajuan', [
      'user_village' => $user_village, // Mengirim data village user
      'groups' => Group::where('village_id', $user_village->id)->get(), // Mengambil group berdasarkan village_id user
      'levels' => Level::all(),
      'statuses' => Status::select('status')->distinct()->get(),
      'title' => 'Tambah Generus',
    ]);
  }

  public function storePengajuan(Request $request)
  {
    $request->validate([
      'nama_baru' => 'required|string|min:3|max:255',
      'gender_baru' => 'required|in:L,P',
      'tanggal_lahir_baru' => 'required|date',
      'whatsapp_baru' => ['nullable', 'regex:/^62[8][0-9]{9,11}$/'],
      'village_baru' => 'required|exists:villages,id',
      'group_baru' => 'required|exists:groups,id',
      'jenjang_baru' => 'required|exists:levels,id',
      'status_baru' => 'required|exists:statuses,status',
      'ket_status_baru' => 'required|exists:statuses,id'
    ]);

    try {
      $pengajuan = new PengajuanUpdate($request->all());
      $pengajuan->user_id = Auth::id();
      $pengajuan->jenis_pengajuan = 'Tambah Generus';
      $pengajuan->status_pengajuan = 'pending';
      $pengajuan->save();

      return redirect()->route('sedesa.index')->with('success', 'Pengajuan berhasil disubmit.');
    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Terjadi kesalahan pada server')->withInput();
    }
  }
}
