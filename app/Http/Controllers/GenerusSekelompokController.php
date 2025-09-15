<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class GenerusSekelompokController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $villageId = $user->village_id;
    $groupId = $user->group_id; // Mengambil group_id dari user yang login
    $villageName = $user->village->village ?? 'Desa Tidak Ditemukan';
    $search = $request->input('search');
    $levelId = $request->input('level'); // Mengubah filter berdasarkan level

    // Base query untuk generations
    $generations = Generation::with(['group', 'village', 'level', 'status'])
      ->whereHas('village', function ($query) use ($villageId) {
        $query->where('id', $villageId);
      })
      ->where('group_id', $groupId) // Menambahkan filter berdasarkan group_id user
      ->when($search, function ($query) use ($search) {
        $query->where(function ($q) use ($search) {
          $q->where('name', 'like', "%{$search}%")
            ->orWhere('NIG', 'like', "%{$search}%");
        });
      })
      ->when($levelId, function ($query) use ($levelId) {
        $query->where('level_id', $levelId);
      });

    // Mengambil data level untuk dropdown filter
    $levels = Level::all();

    // Get generation counts by level untuk chart
    $generationCounts = Generation::select('level_id')
      ->where('group_id', $groupId)
      ->with(['level:id,level'])
      ->get()
      ->groupBy('level_id');

    $chartData = [];
    $group = Group::find($groupId);

    if ($group) {
      $chartData[] = [
        'name' => $group->group,
        'Caberawit' => $generationCounts->flatten()->filter(function ($item) {
          return $item->level->level === 'Caberawit';
        })->count(),
        'Pra_Remaja' => $generationCounts->flatten()->filter(function ($item) {
          return $item->level->level === 'Pra Remaja';
        })->count(),
        'Remaja' => $generationCounts->flatten()->filter(function ($item) {
          return $item->level->level === 'Remaja';
        })->count(),
        'Usman' => $generationCounts->flatten()->filter(function ($item) {
          return $item->level->level === 'Usman';
        })->count(),
        'MT' => $generationCounts->flatten()->filter(function ($item) {
          return $item->level->level === 'MT';
        })->count(),
      ];
    }

    return view('generation.generus-sekelompok.index', [
      'title' => 'Data Generus Kelompok',
      'generations' => $generations->paginate(8),
      'levels' => $levels,
      'statuses' => Status::select('status')->distinct()->get(),
      'selectedLevel' => $levelId,
      'villageName' => $villageName,
      'groupName' => $group->group ?? 'Kelompok Tidak Ditemukan',
      'chartData' => $chartData,
      'groups' => Group::where('id', $groupId)->get(),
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

    return view('generation.generus-sekelompok.create', [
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
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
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
      \Log::info('Pengajuan hapus generus (SEKELOMPOK)', [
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

      // Custom success message based on jenis pengajuan
      $successMessages = [
        'Edit Data Generus' => 'Pengajuan edit data generus berhasil disubmit.',
        'Naik Kelas' => 'Pengajuan naik kelas berhasil disubmit.',
        'Pindah Sambung' => 'Pengajuan pindah sambung berhasil disubmit.',
        'Hapus Generus' => 'Pengajuan penghapusan generus berhasil disubmit dan akan ditinjau oleh Superadmin.',
      ];

      $successMessage = $successMessages[$request->jenis_pengajuan] ?? 'Pengajuan berhasil disubmit.';

      return redirect()->route('sekelompok.index')->with('success', $successMessage);
    } catch (\Exception $e) {
      \Log::error('Error in GenerusSekelompokController store: ' . $e->getMessage(), [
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
      return redirect()->route('generations.sekelompok.index')->with('error', 'Data generasi tidak ditemukan.');
    }

    $generation->gender = $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan';

    return view('generation.generus-sekelompok.show', [
      'title' => 'Detail Data Generus',
      'generation' => $generation,
    ]);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit()  // Ubah parameter menjadi $uuid saja
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update()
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

  // Controller
  public function createPengajuan()
  {
    $user = Auth::user();
    return view('generation.generus-sekelompok.create-pengajuan', [
      'user_village' => $user->village,
      'user_group' => $user->group, // Pastikan relasi group sudah ada di model User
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

      return redirect()->route('sekelompok.index')->with('success', 'Pengajuan berhasil disubmit.');
    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Terjadi kesalahan pada server')->withInput();
    }
  }
}
