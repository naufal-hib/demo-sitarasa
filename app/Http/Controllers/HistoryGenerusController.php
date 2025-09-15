<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\GenerusDeletionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HistoryGenerusController extends Controller
{
  /**
   * Display history of deleted generus (Superadmin only)
   */
  public function index(Request $request)
  {
    // Ensure only superadmin can access
    if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
      abort(403, 'Akses ditolak. Hanya Superadmin yang dapat mengakses halaman ini.');
    }

    $query = Generation::onlyTrashed()
      ->with(['group', 'village', 'level', 'status'])
      ->orderBy('deleted_at', 'desc');

    // Search functionality
    if ($request->has('search') && $request->search != '') {
      $search = $request->search;
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%{$search}%")
          ->orWhere('NIG', 'like', "%{$search}%");
      });
    }

    // Filter by village
    if ($request->has('village') && $request->village != '') {
      $query->where('village_id', $request->village);
    }

    // Filter by deletion date range
    if ($request->has('date_from') && $request->date_from != '') {
      $query->whereDate('deleted_at', '>=', $request->date_from);
    }

    if ($request->has('date_to') && $request->date_to != '') {
      $query->whereDate('deleted_at', '<=', $request->date_to);
    }

    $deletedGenerus = $query->paginate(10)->appends($request->query());

    // Get deletion logs for display
    $deletionLogs = GenerusDeletionLog::with(['performedBy'])
      ->whereIn('generation_id', $deletedGenerus->pluck('id'))
      ->where('action', 'deleted')
      ->get()
      ->keyBy('generation_id');

    // Get villages for filter
    $villages = \App\Models\Village::orderBy('village')->get();

    // Statistics
    $stats = [
      'total_deleted' => Generation::onlyTrashed()->count(),
      'deleted_this_month' => Generation::onlyTrashed()
        ->whereMonth('deleted_at', now()->month)
        ->whereYear('deleted_at', now()->year)
        ->count(),
      'deleted_today' => Generation::onlyTrashed()
        ->whereDate('deleted_at', now()->toDateString())
        ->count(),
    ];

    return view('superadmin.generus.deleted-history', compact(
      'deletedGenerus',
      'deletionLogs',
      'villages',
      'stats'
    ));
  }

  /**
   * Restore a deleted generus
   */
  public function restore($id)
  {
    // Ensure only superadmin can access
    if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
      abort(403, 'Akses ditolak. Hanya Superadmin yang dapat melakukan restore.');
    }

    DB::beginTransaction();
    try {
      $generation = Generation::onlyTrashed()->findOrFail($id);

      // Check for potential conflicts (NIG uniqueness, etc.)
      $existingGeneration = Generation::where('NIG', $generation->NIG)->first();
      if ($existingGeneration) {
        throw new \Exception('Tidak dapat restore. NIG sudah digunakan oleh generus lain.');
      }

      // Restore the generation
      $generation->restore();

      // Log the restoration
      GenerusDeletionLog::create([
        'generation_id' => $generation->id,
        'action' => 'restored',
        'reason' => 'Dipulihkan oleh Superadmin',
        'performed_by' => Auth::id(),
        'additional_notes' => 'Generus berhasil dipulihkan dari soft delete'
      ]);

      DB::commit();
      return redirect()->back()->with(
        'success',
        "Generus {$generation->name} ({$generation->NIG}) berhasil dipulihkan."
      );
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with(
        'error',
        'Gagal memulihkan generus: ' . $e->getMessage()
      );
    }
  }

  /**
   * Force delete a generus permanently
   */
  public function forceDelete($id)
  {
    // Ensure only superadmin can access
    if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
      abort(403, 'Akses ditolak. Hanya Superadmin yang dapat melakukan force delete.');
    }

    DB::beginTransaction();
    try {
      $generation = Generation::onlyTrashed()->findOrFail($id);

      // Validate if can be force deleted
      $canDelete = $this->validateForceDelete($generation);
      if (!$canDelete['can_delete']) {
        throw new \Exception('Tidak dapat hapus permanen: ' . implode(', ', $canDelete['blocking_reasons']));
      }

      $generationName = $generation->name;
      $generationNIG = $generation->NIG;

      // Log before force delete (since generation will be gone)
      GenerusDeletionLog::create([
        'generation_id' => $generation->id,
        'action' => 'force_deleted',
        'reason' => 'Dihapus permanen oleh Superadmin',
        'performed_by' => Auth::id(),
        'additional_notes' => "Generus {$generationName} ({$generationNIG}) dihapus permanen"
      ]);

      // Force delete the generation
      $generation->forceDelete();

      DB::commit();
      return redirect()->back()->with(
        'success',
        "Generus {$generationName} ({$generationNIG}) berhasil dihapus permanen."
      );
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with(
        'error',
        'Gagal menghapus permanen: ' . $e->getMessage()
      );
    }
  }

  /**
   * Get deletion details for a specific generus
   */
  public function getDeletionDetails($id)
  {
    $generation = Generation::onlyTrashed()->with(['group', 'village', 'level', 'status'])->findOrFail($id);

    $deletionLogs = GenerusDeletionLog::with(['performedBy', 'pengajuan'])
      ->where('generation_id', $id)
      ->orderBy('performed_at', 'desc')
      ->get();

    return response()->json([
      'generation' => $generation,
      'deletion_logs' => $deletionLogs
    ]);
  }

  /**
   * Validate if generation can be force deleted
   */
  private function validateForceDelete($generation)
  {
    $blockingRelations = [];

    $attendanceCount = $generation->attendances()->count();
    if ($attendanceCount > 0) {
      $blockingRelations[] = "Memiliki {$attendanceCount} record absensi aktif";
    }

    $achievementCount = $generation->achievements()->count();
    if ($achievementCount > 0) {
      $blockingRelations[] = "Memiliki {$achievementCount} pencapaian";
    }

    return [
      'can_delete' => empty($blockingRelations),
      'blocking_reasons' => $blockingRelations
    ];
  }

  /**
   * Bulk restore multiple generus
   */
  public function bulkRestore(Request $request)
  {
    // Ensure only superadmin can access
    if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
      abort(403);
    }

    $request->validate([
      'ids' => 'required|array',
      'ids.*' => 'exists:generations,id'
    ]);

    DB::beginTransaction();
    try {
      $restoredCount = 0;
      $errors = [];

      foreach ($request->ids as $id) {
        try {
          $generation = Generation::onlyTrashed()->findOrFail($id);

          // Check for conflicts
          $existingGeneration = Generation::where('NIG', $generation->NIG)->first();
          if ($existingGeneration) {
            $errors[] = "NIG {$generation->NIG} sudah digunakan";
            continue;
          }

          $generation->restore();

          GenerusDeletionLog::create([
            'generation_id' => $generation->id,
            'action' => 'restored',
            'reason' => 'Bulk restore oleh Superadmin',
            'performed_by' => Auth::id()
          ]);

          $restoredCount++;
        } catch (\Exception $e) {
          $errors[] = "ID {$id}: " . $e->getMessage();
        }
      }

      DB::commit();

      $message = "Berhasil memulihkan {$restoredCount} generus.";
      if (!empty($errors)) {
        $message .= " Errors: " . implode(', ', $errors);
      }

      return redirect()->back()->with('success', $message);
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with('error', 'Gagal melakukan bulk restore: ' . $e->getMessage());
    }
  }
}
