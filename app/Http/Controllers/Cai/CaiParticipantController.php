<?php

namespace App\Http\Controllers\Cai;

use App\Http\Controllers\Controller;
use App\Models\CaiActivity;
use App\Models\CaiParticipant;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CaiParticipantsExport;
use App\Imports\CaiParticipantsImport;
use Illuminate\Support\Facades\DB;

class CaiParticipantController extends Controller
{
  public function store(Request $request)
  {
    $validated = $request->validate([
      'cai_activity_id' => 'required|exists:cai_activities,id',
      'name' => 'required|string|max:255',
      'origin' => 'required|string|max:255',
      'other_info' => 'nullable|string|max:255'  // Ganti dari shirt_size
    ]);

    $activity = CaiActivity::findOrFail($validated['cai_activity_id']);

    // Cek apakah prefix_code sudah diset
    if (!$activity->hasPrefixCode()) {
      return back()->with('error', 'Kode prefix untuk kegiatan ini belum diset. Silakan edit kegiatan dan set kode prefix terlebih dahulu.');
    }

    // Check duplikasi nama
    $exists = CaiParticipant::where('cai_activity_id', $activity->id)
      ->where('name', $validated['name'])
      ->exists();

    if ($exists) {
      return back()->with('error', 'Peserta dengan nama tersebut sudah terdaftar');
    }

    // Generate participant ID
    try {
      $validated['participant_id'] = $activity->generateParticipantId();
    } catch (\Exception $e) {
      return back()->with('error', $e->getMessage());
    }

    CaiParticipant::create($validated);

    return back()->with('success', 'Peserta berhasil ditambahkan');
  }

  public function edit(CaiParticipant $caiParticipant)
  {
    return response()->json($caiParticipant);
  }

  public function update(Request $request, CaiParticipant $caiParticipant)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'origin' => 'required|string|max:255',
      'other_info' => 'nullable|string|max:255'  // Ganti dari shirt_size
    ]);

    // Check duplikasi nama
    $exists = CaiParticipant::where('cai_activity_id', $caiParticipant->cai_activity_id)
      ->where('name', $validated['name'])
      ->where('id', '!=', $caiParticipant->id)
      ->exists();

    if ($exists) {
      return back()->with('error', 'Peserta dengan nama tersebut sudah terdaftar');
    }

    $caiParticipant->update($validated);

    return back()->with('success', 'Data peserta berhasil diperbarui');
  }

  public function destroy(CaiParticipant $caiParticipant)
  {
    $caiParticipant->delete();

    return back()->with('success', 'Peserta berhasil dihapus');
  }

  public function export($activityId)
  {
    $activity = CaiActivity::findOrFail($activityId);

    return Excel::download(
      new CaiParticipantsExport($activity),
      'peserta-' . $activity->name . '.xlsx'
    );
  }

  // Method baru: Import Excel
  public function import(Request $request)
  {
    $request->validate([
      'cai_activity_id' => 'required|exists:cai_activities,id',
      'file' => 'required|mimes:xlsx,xls,csv|max:2048'
    ], [
      'file.required' => 'File Excel wajib dipilih',
      'file.mimes' => 'Format file harus xlsx, xls, atau csv',
      'file.max' => 'Ukuran file maksimal 2MB'
    ]);

    $activity = CaiActivity::findOrFail($request->cai_activity_id);

    // Cek apakah prefix_code sudah diset
    if (!$activity->hasPrefixCode()) {
      return response()->json([
        'success' => false,
        'message' => 'Kode prefix untuk kegiatan ini belum diset. Silakan edit kegiatan dan set kode prefix terlebih dahulu.'
      ], 422);
    }

    try {
      $import = new CaiParticipantsImport($activity);
      Excel::import($import, $request->file('file'));

      // Cek apakah ada error atau duplikasi
      if ($import->hasIssues()) {
        $errors = $import->getErrors();
        $duplicates = $import->getDuplicates();

        $allIssues = [];

        // Format pesan error
        if (!empty($errors)) {
          $allIssues[] = '<strong class="text-red-600">Kesalahan Data:</strong>';
          foreach ($errors as $error) {
            $allIssues[] = $error;
          }
        }

        // Format pesan duplikasi
        if (!empty($duplicates)) {
          if (!empty($errors)) {
            $allIssues[] = '<hr class="my-3">';
          }
          $allIssues[] = '<strong class="text-yellow-600">Data Duplikat:</strong>';
          foreach ($duplicates as $duplicate) {
            $allIssues[] = $duplicate;
          }
        }

        $messageText = count($errors) > 0 ?
          'Import gagal karena ada kesalahan data. Harap perbaiki file Anda dan coba lagi.' :
          'Import gagal karena ada data yang sudah ada dalam database. Harap periksa data duplikat.';

        return response()->json([
          'success' => false,
          'message' => $messageText,
          'errors' => $allIssues
        ], 422);
      }

      // Jika tidak ada issue, hitung data yang berhasil diimpor
      $importedCount = $import->getImportedCount();

      return response()->json([
        'success' => true,
        'message' => $importedCount . ' peserta berhasil diimpor'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error saat import: ' . $e->getMessage()
      ], 422);
    }
  }

  // Method baru: Download template Excel
  public function downloadTemplate($activityId)
  {
    $activity = CaiActivity::findOrFail($activityId);

    $headers = ['nama', 'kiriman_dapukan', 'lainnya'];
    $data = [
      ['John Doe', 'Jakarta', 'Ukuran L'],
      ['Jane Smith', 'Bandung', 'Alergi Makanan Laut']
    ];

    return Excel::download(
      new \App\Exports\CaiParticipantTemplateExport($headers, $data),
      'template-peserta-' . $activity->name . '.xlsx'
    );
  }

  // API untuk search peserta
  public function search(Request $request)
  {
    $query = CaiParticipant::query();

    // Filter by activity_id (required)
    if ($request->has('activity_id')) {
      $query->where('cai_activity_id', $request->activity_id);
    }

    // Search by term (ID or name)
    if ($request->filled('term')) {
      $term = $request->term;
      $query->where(function ($q) use ($term) {
        $q->where('participant_id', 'LIKE', "%{$term}%")
          ->orWhere('name', 'LIKE', "%{$term}%");
      });
    }

    // Filter by origin
    if ($request->filled('origin') && $request->origin !== '') {
      $query->where('origin', $request->origin);
    }

    $participants = $query->orderBy('participant_id')->limit(20)->get();

    return response()->json($participants);
  }
}