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
        $validator = Validator::make($request->all(), [
            'generation_id' => 'required|exists:generations,id',
            'jenis_pengajuan' => 'required|in:Edit Data Generus,Naik Kelas,Pindah Sambung',
            'nama_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|string|max:255|min:3',
            'gender_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|in:L,P',
            'tanggal_lahir_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|date',
            'whatsapp_baru' => ['nullable', 'regex:/^62[8][0-9]{9,11}$/'],
            'jenjang_baru' => 'required_if:jenis_pengajuan,Naik Kelas|exists:levels,id',
            'village_baru' => 'required_if:jenis_pengajuan,Pindah Sambung|exists:villages,id',
            'group_baru' => 'required_if:jenis_pengajuan,Pindah Sambung|exists:groups,id',
            'status_baru' => 'required_if:jenis_pengajuan,Naik Kelas|exists:statuses,status',
            'ket_status_baru' => 'required_if:jenis_pengajuan, Naik Kelas|exists:statuses,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pengajuan = new PengajuanUpdate($validator->validated());
        $pengajuan->user_id = Auth::id();
        $pengajuan->status_pengajuan = 'pending';
        $pengajuan->save();

        $generus = Generation::findOrFail($request->generation_id);
        $generus->save();

        return redirect()->route('sekelompok.index')->with('success', 'Pengajuan berhasil disubmit.');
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
