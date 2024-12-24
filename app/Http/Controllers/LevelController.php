<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::withCount(['generations', 'pengajuans'])->get();
        return view('masterdata.jenjang.index', compact('levels'));
    }


    public function create()
    {
        return view('masterdata.jenjang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'level' => 'required|string|max:255|unique:levels'
        ]);

        Level::create($validated);

        return redirect()->route('levels.index')
            ->with('success', 'Level berhasil ditambahkan');
    }

    public function edit(Level $level)
    {
        return view('masterdata.jenjang.edit', compact('level'));
    }

    public function update(Request $request, Level $level)
    {
        $validated = $request->validate([
            'level' => 'required|string|max:255|unique:levels,level,' . $level->id
        ]);

        $level->update($validated);

        return redirect()->route('levels.index')
            ->with('success', 'Level berhasil diperbarui');
    }

    public function destroy(Level $level)
    {
        try {
            DB::beginTransaction();

            // Cek apakah level memiliki data terkait
            if ($level->generations()->exists() || $level->pengajuans()->exists()) {
                return back()->with('error', 'Level tidak dapat dihapus karena masih memiliki data terkait');
            }

            $level->delete();
            DB::commit();

            return redirect()->route('levels.index')
                ->with('success', 'Level berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }
}
