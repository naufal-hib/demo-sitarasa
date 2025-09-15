<?php

namespace App\Http\Controllers\Cai;

use App\Http\Controllers\Controller;
use App\Models\CaiActivity;
use App\Models\CaiParticipant;
use App\Models\CaiAttendanceConfig;
use App\Models\CaiAttendanceSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaiActivityController extends Controller
{
  public function index()
  {
    $activities = CaiActivity::withCount('participants')
      ->orderBy('year', 'desc')
      ->get();

    return view('cai.data-cai-online.index', compact('activities'));
  }

  public function create()
  {
    return view('cai.data-cai-online.create');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|unique:cai_activities,name',
      'year' => 'required|integer|min:2000|max:2100',
      'prefix_code' => [
        'required',
        'string',
        'size:3',
        'alpha',
        function ($attribute, $value, $fail) use ($request) {
          // Check apakah kombinasi prefix_code + year sudah ada
          $exists = CaiActivity::where('prefix_code', strtoupper($value))
            ->where('year', $request->year)
            ->exists();

          if ($exists) {
            $fail('Kombinasi kode prefix dan tahun sudah digunakan kegiatan lain.');
          }
        }
      ]
    ], [
      'prefix_code.required' => 'Kode prefix wajib diisi',
      'prefix_code.size' => 'Kode prefix harus tepat 3 karakter',
      'prefix_code.alpha' => 'Kode prefix hanya boleh berisi huruf'
    ]);

    // Uppercase prefix_code
    $validated['prefix_code'] = strtoupper($validated['prefix_code']);

    $activity = CaiActivity::create($validated);

    return redirect()->route('cai-activities.show', $activity)
      ->with('success', 'Kegiatan CAI berhasil dibuat');
  }

  public function show(CaiActivity $caiActivity)
  {
    $caiActivity->load(['attendanceConfig']);

    // Fix: Urutkan berdasarkan participant_id (ID peserta)
    $participants = $caiActivity->participants()
      ->orderBy('participant_id', 'asc')
      ->paginate(10);

    return view('cai.data-cai-online.show', [
      'activity' => $caiActivity,
      'participants' => $participants,
      'hasConfig' => $caiActivity->attendanceConfig()->exists()
    ]);
  }

  public function edit(CaiActivity $caiActivity)
  {
    return view('cai.data-cai-online.edit', ['activity' => $caiActivity]);
  }

  public function update(Request $request, CaiActivity $caiActivity)
  {
    $validated = $request->validate([
      'name' => 'required|string|unique:cai_activities,name,' . $caiActivity->id,
      'year' => 'required|integer|min:2000|max:2100',
      'prefix_code' => [
        'required',
        'string',
        'size:3',
        'alpha',
        function ($attribute, $value, $fail) use ($request, $caiActivity) {
          // Check apakah kombinasi prefix_code + year sudah ada (kecuali untuk kegiatan ini sendiri)
          $exists = CaiActivity::where('prefix_code', strtoupper($value))
            ->where('year', $request->year)
            ->where('id', '!=', $caiActivity->id)
            ->exists();

          if ($exists) {
            $fail('Kombinasi kode prefix dan tahun sudah digunakan kegiatan lain.');
          }
        }
      ]
    ], [
      'prefix_code.required' => 'Kode prefix wajib diisi',
      'prefix_code.size' => 'Kode prefix harus tepat 3 karakter',
      'prefix_code.alpha' => 'Kode prefix hanya boleh berisi huruf'
    ]);

    // Uppercase prefix_code
    $validated['prefix_code'] = strtoupper($validated['prefix_code']);

    $caiActivity->update($validated);

    return redirect()->route('cai-activities.show', $caiActivity)
      ->with('success', 'Kegiatan CAI berhasil diperbarui');
  }

  public function destroy(CaiActivity $caiActivity)
  {
    $caiActivity->delete();

    return redirect()->route('cai-activities.index')
      ->with('success', 'Kegiatan CAI berhasil dihapus');
  }
}