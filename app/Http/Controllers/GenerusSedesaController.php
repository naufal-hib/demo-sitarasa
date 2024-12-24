<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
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

        // Base query for generations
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


        return view('generation.generus-sedesa.index', [
            'title' => 'Data Generus',
            'generations' => $generations->paginate(8),
            'groups' => $groups,
            'levels' => Level::all(),
            'statuses' => Status::select('status')->distinct()->get(),
            'selectedGroup' => $groupId,
            'villageName' => $villageName,
            'chartData' => $chartData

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

        return view('generation.generus-sedesa.create', [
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

        return redirect()->route('sedesa.index')->with('success', 'Pengajuan berhasil disubmit.');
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

            return redirect()->route('sekelompok.index')->with('success', 'Pengajuan berhasil disubmit.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan pada server')->withInput();
        }
    }
}
