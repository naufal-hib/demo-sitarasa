<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statuses = Status::orderBy('status')->orderBy('ket_status')->get();
        return view('masterdata.status.index', compact('statuses'));
    }

    public function create()
    {
        $uniqueStatuses = Status::distinct()->pluck('status')->sort();
        return view('masterdata.status.create', compact('uniqueStatuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:255',
            'ket_status' => 'required|string|max:255',
        ]);

        Status::create($validated);

        return redirect()->route('status.index')
            ->with('success', 'Status berhasil ditambahkan.');
    }

    public function edit(Status $status)
    {
        $uniqueStatuses = Status::distinct()->pluck('status')->sort();
        return view('masterdata.status.edit', compact('status', 'uniqueStatuses'));
    }

    public function update(Request $request, Status $status)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:255',
            'ket_status' => 'required|string|max:255',
        ]);

        $status->update($validated);

        return redirect()->route('status.index')
            ->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy(Status $status)
    {
        // Check if status is being used
        if ($status->generations()->exists() || $status->pengajuanUpdates()->exists()) {
            return redirect()->route('status.index')
                ->with('error', 'Status tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        $status->delete();
        return redirect()->route('status.index')
            ->with('success', 'Status berhasil dihapus.');
    }

    public function getKetStatuses($status)
    {
        $ketStatuses = Status::where('status', $status)->pluck('ket_status', 'id');
        return response()->json($ketStatuses);
    }
}
