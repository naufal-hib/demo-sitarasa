<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use Illuminate\Support\Facades\Auth;

class PengajuanUpdateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Mulai query dengan menambahkan where clause untuk user_id
        $query = PengajuanUpdate::with('generation', 'user')
            ->where('user_id', $userId); // Tambahkan filter berdasarkan user_id

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('generation', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('jenis_pengajuan', 'like', "%{$search}%");
            });
        }

        if ($request->has('status')) {
            $query->where('status_pengajuan', $request->input('status'));
        }

        $pengajuans = $query->latest()->paginate(8);

        return view('generation.ajuansaya', compact('pengajuans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PengajuanUpdate $pengajuanUpdate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PengajuanUpdate $pengajuanUpdate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PengajuanUpdate $pengajuanUpdate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $pengajuan = PengajuanUpdate::findOrFail($id);

            // Cek apakah status pengajuan bukan pending
            if ($pengajuan->status_pengajuan == 'pending') {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus pengajuan dengan status pending');
            }

            // Hapus pengajuan
            $pengajuan->delete();

            return redirect()->back()
                ->with('success', 'Pengajuan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus pengajuan');
        }
    }

    public function batal($id)
    {
        try {
            $pengajuan = PengajuanUpdate::findOrFail($id);

            // Cek apakah status pengajuan adalah pending
            if ($pengajuan->status_pengajuan != 'pending') {
                return redirect()->back()
                    ->with('error', 'Hanya pengajuan dengan status pending yang dapat dihapus');
            }

            // Hapus pengajuan jika statusnya pending
            $pengajuan->delete();

            return redirect()->back()
                ->with('success', 'Pengajuan Dibatalkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan');
        }
    }


    public function bulkDestroy(Request $request)
    {
        $ids = explode(',', $request->ids);
        // Hanya hapus pengajuan yang status bukan pending
        PengajuanUpdate::whereIn('id', $ids)
            ->where('status_pengajuan', '!=', 'pending')
            ->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
