<?php

namespace App\Http\Controllers\Attendance;

use App\Models\Group;
use App\Models\Village;
use App\Models\Attendance;
use Illuminate\Support\Str;
use App\Models\ActivityType;
use Illuminate\Http\Request;
use App\Models\AttendanceSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class KegiatanKelompokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentGroupId = Auth::user()->group_id;
        $groupName = Group::where('id', $currentGroupId)->value('group');

        $kegiatanKelompok = ActivityType::where('level', 'kelompok')->where('group_id', $currentGroupId)->get();
        return view('attendance.kegiatan-kelompok.index', [
            'kegiatanKelompok' => $kegiatanKelompok,
            'groupName' => $groupName,
            'title' => 'Kelompok',
        ]);
    }

    public function history()
    {
        $currentVillageId = Auth::user()->village_id;
        $currentGroupId = Auth::user()->group_id;  // Mengambil group_id user yang login
        $groupName = Group::where('id', $currentGroupId)->value('group');

        $sessions = AttendanceSession::with(['activityType' => function ($query) use ($currentVillageId, $currentGroupId) {
            $query->where('village_id', $currentVillageId)
                ->where('group_id', $currentGroupId);  // Mengubah whereNull menjadi where sesuai group_id user
        }])
            ->whereHas('activityType', function ($query) use ($currentVillageId, $currentGroupId) {
                $query->where('village_id', $currentVillageId)
                    ->where('group_id', $currentGroupId);  // Mengubah whereNull menjadi where sesuai group_id user
            })
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('attendance.kegiatan-kelompok.history', compact('sessions', 'groupName'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('attendance.kegiatan-kelompok.create', [
            'title' => 'Keg Desa',
            'villages' => Village::all(),
            'groups' => Group::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:kelompok',
            'village_id' => 'required|exists:villages,id',
            'group_id' => 'required|exists:groups,id',
        ]);
        $activity = ActivityType::create($validatedData);

        if ($activity) {
            return redirect()->route('kegiatan-kelompok.index')->with('success', 'Data kegiatan kelompok berhasil ditambahkan.');
        } else {
            return redirect()->route('kegiatan-kelompok.index')->with('error', 'Data kegiatan kelompok gagal ditambahkan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Dapatkan session dengan eager loading untuk activityType
        $session = AttendanceSession::with('activityType')->findOrFail($id);

        // Dapatkan data kehadiran dengan eager loading untuk generation dan relasinya
        $attendanceData = Attendance::with(['generation' => function ($query) {
            $query->with(['group']); // Eager load group data
        }])
            ->where('session_id', $id)
            ->get();

        // Hitung statistik kehadiran
        $statistics = [
            'hadir' => $attendanceData->where('status', 'hadir')->count(),
            'izin' => $attendanceData->where('status', 'izin')->count(),
            'alfa' => $attendanceData->where('status', 'alfa')->count(),
            'total' => $attendanceData->count()
        ];

        // Kelompokkan data berdasarkan group (jika diperlukan)
        $groupedAttendances = $attendanceData->groupBy('generation.group.name');

        return view('attendance.kegiatan-kelompok.show', [
            'session' => $session,
            'attendances' => $attendanceData,
            'groupedAttendances' => $groupedAttendances,
            'statistics' => $statistics,
            'title' => 'Detail Kehadiran ' . $session->activityType->name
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
    public function destroy($id)
    {
        // Find the activity type
        $activityType = ActivityType::findOrFail($id);

        // Start a database transaction
        DB::beginTransaction();

        try {
            // Delete all associated attendance sessions and their details
            AttendanceSession::where('activity_type_id', $id)->delete();

            // Delete the activity type
            $activityType->delete();

            // Commit the transaction
            DB::commit();

            // Redirect back with success message
            return redirect('/attendance/kegiatan-kelompok')
                ->with('success', 'Kegiatan berhasil dihapus beserta seluruh riwayat absensi.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Redirect back with error message
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus kegiatan: ' . $e->getMessage());
        }
    }

    public function destroySession($id): JsonResponse
    {
        try {
            $session = AttendanceSession::findOrFail($id);

            // Dynamically detect the correct column name
            $sessionColumnName = $this->detectSessionColumnName('attendances');

            // Use a database transaction for safety
            DB::transaction(function () use ($session, $sessionColumnName) {
                // Delete all related attendances first
                DB::table('attendances')->where($sessionColumnName, $session->id)->delete();

                // Then delete the session
                $session->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Kegiatan berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kegiatan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function detectSessionColumnName(string $table): string
    {
        $possibleColumnNames = [
            'attendance_session_id',
            'session_id',
            'activity_session_id',
            'kegiatan_session_id'
        ];

        foreach ($possibleColumnNames as $columnName) {
            if (Schema::hasColumn($table, $columnName)) {
                return $columnName;
            }
        }

        throw new \Exception("No suitable session column found in {$table} table");
    }

    public function downloadPDF($sessionId)
    {
        // Ambil data session kegiatan kelompok
        $session = AttendanceSession::with(['activityType.group', 'activityType.village'])
            ->findOrFail($sessionId);

        // Ambil data generus yang hadir
        $presentGenerus = Attendance::where('session_id', $sessionId)
            ->where('status', 'hadir')
            ->with(['generation' => function ($query) {
                $query->select('id', 'name', 'gender');
            }])
            ->get();

        // Ambil data generus yang izin
        $permittedGenerus = Attendance::where('session_id', $sessionId)
            ->where('status', 'izin')
            ->with(['generation' => function ($query) {
                $query->select('id', 'name', 'gender');
            }])
            ->get();

        // Siapkan data untuk view PDF
        $data = [
            'activityName' => $session->activityType->name,
            'groupName' => $session->activityType->group->group,
            'sessionDate' => $session->start_time->format('d F Y'),
            'presentGenerus' => $presentGenerus,
            'permittedGenerus' => $permittedGenerus,
            'printedAt' => now()->format('d F Y H:i:s')
        ];

        // Generate PDF 
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('attendance.kegiatan-kelompok.attendance-report', $data);

        // Set paper size (opsional)
        $pdf->setPaper('A4', 'portrait');

        // Nama file PDF
        $fileName = 'Absensi_' . Str::slug($session->activityType->name) . '_' .
            $session->start_time->format('Ymd') . '.pdf';

        // Download PDF
        return $pdf->download($fileName);
    }
}
