<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VillageController extends Controller
{
    public function index()
    {
        $villages = Village::withCount(['groups', 'users', 'generations', 'activityTypes', 'pengajuans'])
            ->latest()
            ->get();

        return view('masterdata.desa.index', compact('villages'));
    }

    public function create()
    {
        return view('masterdata.desa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'village' => 'required|string|max:255|unique:villages',
            'village_code' => 'required|string|max:10|unique:villages',
        ]);

        Village::create($validated);

        return redirect()
            ->route('villages.index')
            ->with('success', 'Data desa berhasil ditambahkan');
    }

    public function edit(Village $village)
    {
        return view('masterdata.desa.edit', compact('village'));
    }

    public function update(Request $request, Village $village)
    {
        $validated = $request->validate([
            'village' => ['required', 'string', 'max:255', Rule::unique('villages')->ignore($village->id)],
            'village_code' => ['required', 'string', 'max:10', Rule::unique('villages')->ignore($village->id)],
        ]);

        $village->update($validated);

        return redirect()
            ->route('villages.index')
            ->with('success', 'Data desa berhasil diperbarui');
    }

    public function destroy(Village $village)
    {
        try {
            DB::beginTransaction();

            // Cek apakah desa memiliki data terkait
            if (
                $village->groups()->exists() ||
                $village->users()->exists() ||
                $village->generations()->exists() ||
                $village->activityTypes()->exists() ||
                $village->pengajuans()->exists()
            ) {

                return back()->with('error', 'Desa tidak dapat dihapus karena masih memiliki data terkait!');
            }

            $village->delete();
            DB::commit();

            return redirect()
                ->route('villages.index')
                ->with('success', 'Data desa berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }
}
