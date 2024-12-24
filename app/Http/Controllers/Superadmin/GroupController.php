<?php

namespace App\Http\Controllers\Superadmin;

use App\Models\Group;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $villages = Village::all();
        $groups = Group::with('village')->get();

        return view('masterdata.kelompok.index', compact('groups', 'villages'));
    }

    public function create()
    {
        $villages = Village::all();
        return view('masterdata.kelompok.create', compact('villages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group' => 'required|string|max:255',
            'group_code' => ['required', 'string', 'max:10', Rule::unique('groups')],
            'village_id' => 'required|exists:villages,id',
        ]);

        Group::create($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Kelompok berhasil ditambahkan');
    }

    public function edit(Group $group)
    {
        $villages = Village::all();
        return view('masterdata.kelompok.edit', compact('group', 'villages'));
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'group' => 'required|string|max:255',
            'group_code' => ['required', 'string', 'max:10', Rule::unique('groups')->ignore($group->id)],
            'village_id' => 'required|exists:villages,id',
        ]);

        $group->update($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Kelompok berhasil diperbarui');
    }

    public function destroy(Group $group)
    {
        // Check if group has related data
        if (
            $group->users()->exists() ||
            $group->generations()->exists() ||
            $group->activityTypes()->exists() ||
            $group->pengajuans()->exists()
        ) {
            return redirect()->route('groups.index')
                ->with('error', 'Kelompok tidak dapat dihapus karena masih memiliki data terkait');
        }

        $group->delete();
        return redirect()->route('groups.index')
            ->with('success', 'Kelompok berhasil dihapus');
    }

    public function getGroupsByVillage($village_id)
    {
        $groups = Group::where('village_id', $village_id)
            ->select('id', 'group')
            ->get();

        return response()->json($groups);
    }
}
