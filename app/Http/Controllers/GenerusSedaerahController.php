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

class GenerusSedaerahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search'); // Ambil input search
        $village = $request->input('village');
        $group = $request->input('group');
        // Query pencarian berdasarkan nama atau NIG
        $generations = Generation::with(['group', 'village', 'level', 'status'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('NIG', 'like', "%{$search}%");
            })
            ->when($village, function ($query) use ($village) {
                $query->whereHas('village', function ($q) use ($village) {
                    $q->where('id', $village);
                });
            })
            ->when($group, function ($query) use ($group) {
                $query->whereHas('group', function ($q) use ($group) {
                    $q->where('id', $group);
                });
            })
            ->paginate(8); // Pagination

        // Ambil groups berdasarkan village yang dipilih (jika ada)
        $groups = $village
            ? Group::where('village_id', $village)->get()
            : Group::all();

        return view('generation.generus-sedaerah.index', [
            'title' => 'Data Generus',
            'generations' => $generations,
            'villages' => Village::all(),
            'groups' => $groups, // Tambahkan groups
            'levels' => Level::all(),
            'statuses' => Status::select('status')->distinct()->get(),
            'selectedVillage' => $village, // Tambahkan untuk mempertahankan pilihan
            'selectedGroup' => $group, // Tambahkan untuk mempertahankan pilihan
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

        return view('generation.generus-sedaerah.create', [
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
            'generation_id' => 'nullable|exists:generations,id',
            'jenis_pengajuan' => 'required|in:Edit Data Generus,Naik Kelas,Pindah Sambung',
            'nama_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|string|max:255|min:3',
            'gender_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|in:L,P',
            'whatsapp_baru' => ['nullable', 'regex:/^62[8][0-9]{9,11}$/'],
            'tanggal_lahir_baru' => 'required_if:jenis_pengajuan,Edit Data Generus|date',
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

        // Hanya cari data Generation jika generation_id diberikan
        if ($request->filled('generation_id')) {
            $generus = Generation::findOrFail($request->generation_id);
            $generus->save();
        }

        return redirect()->route('sedaerah.index')->with('success', 'Pengajuan berhasil disubmit.');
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
            return redirect()->route('generations.sedaerah.index')->with('error', 'Data generasi tidak ditemukan.');
        }

        $generation->gender = $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan';

        return view('generation.generus-sedaerah.show', [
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
        return view('generation.generus-sedaerah.create-pengajuan', [
            'villages' => Village::all(),
            'levels' => Level::all(),
            'groups' => Group::all(),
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

            return redirect()->route('sedaerah.index')->with('success', 'Pengajuan berhasil disubmit.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan pada server')->withInput();
        }
    }
}
