<?php

namespace App\Http\Controllers\Attendance;

use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\Generation;
use App\Models\ActivityType;
use Illuminate\Http\Request;
use App\Models\AttendanceSession;
use App\Http\Controllers\Controller;

class AttendanceController extends Controller
{
    public function startSession(Request $request, ActivityType $activityType)
    {
        $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        try {
            // Check if there's already an active session
            $existingSession = $activityType->currentSession;
            if ($existingSession) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi absensi sedang berlangsung. Silakan masuk ke sesi yang aktif.',
                    'redirect_url' => route('attendance.sessions.form', $existingSession->id)
                ]);
            }

            // Deactivate any previous sessions if they exist
            AttendanceSession::where('activity_type_id', $activityType->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Create new session
            $session = AttendanceSession::create([
                'activity_type_id' => $activityType->id,
                'start_time' => Carbon::parse($request->start_time),
                'end_time' => Carbon::parse($request->end_time),
                'is_active' => true,
            ]);

            // Update activity type status
            $activityType->update(['is_active' => true]);

            return response()->json([
                'success' => true,
                'message' => sprintf(
                    'Sesi absensi akan dimulai pada %s dan berakhir pada %s',
                    $session->start_time->format('d M Y H:i'),
                    $session->end_time->format('d M Y H:i')
                )
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuka sesi absensi: ' . $e->getMessage()
            ]);
        }
    }
    public function showForm(AttendanceSession $session)
    {
        if (!$session->is_active) {
            return redirect()->back()->with('error', 'Sesi absensi telah ditutup');
        }

        $attendances = Attendance::with('generation')
            ->where('session_id', $session->id)
            ->orderBy('attendance_time', 'desc')
            ->paginate(8);

        return view('attendance.form', compact('session', 'attendances'));
    }

    public function recordAttendance(Request $request, AttendanceSession $session)
    {
        // Validasi request
        $request->validate([
            'nig' => 'required',
            'status' => 'required|in:hadir,izin'  // Add status validation
        ]);

        if (!$session->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi absensi telah ditutup'
            ]);
        }

        // Cari generasi berdasarkan NIG (case insensitive)
        $generation = Generation::where('NIG', $request->nig)->first();

        if (!$generation) {
            return response()->json([
                'success' => false,
                'message' => 'NIG tidak ditemukan'
            ], 404);
        }

        // Check if already attended
        $existingAttendance = Attendance::where('session_id', $session->id)
            ->where('generation_id', $generation->id)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi untuk sesi ini'
            ]);
        }

        try {
            $attendance = Attendance::create([
                'session_id' => $session->id,
                'generation_id' => $generation->id,
                'attendance_code' => uniqid(),
                'attendance_time' => Carbon::now(),
                'status' => $request->status  // Use the status from request
            ]);

            $statusText = $request->status === 'hadir' ? 'kehadiran' : 'izin';

            return response()->json([
                'success' => true,
                'message' => "{$statusText} berhasil dicatat",
                'attendance' => [
                    'generation' => [
                        'nig' => $generation->NIG,
                        'name' => $generation->name
                    ],
                    'attendance_time' => Carbon::now()->format('H:i:s'),
                    'status' => $request->status
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mencatat absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function endSession(AttendanceSession $session)
    {
        try {
            $session->update([
                'is_active' => false,
                'end_time' => Carbon::now()
            ]);

            // Check if there are no more active sessions
            $hasActiveSession = AttendanceSession::where('activity_type_id', $session->activity_type_id)
                ->where('is_active', true)
                ->exists();

            if (!$hasActiveSession) {
                $session->activityType->update(['is_active' => false]);
            }

            return redirect()->back()->with('success', 'Sesi absensi berhasil ditutup');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menutup sesi absensi: ' . $e->getMessage());
        }
    }

    public function checkSessionStatus(AttendanceSession $session)
    {
        $now = Carbon::now();

        // Check if session should be automatically closed
        if ($session->is_active && $now->isAfter($session->end_time)) {
            $session->update(['is_active' => false]);

            // Check if there are no more active sessions
            $hasActiveSession = AttendanceSession::where('activity_type_id', $session->activity_type_id)
                ->where('is_active', true)
                ->exists();

            if (!$hasActiveSession) {
                $session->activityType->update(['is_active' => false]);
            }

            return response()->json([
                'is_active' => false,
                'message' => 'Sesi telah berakhir'
            ]);
        }

        return response()->json([
            'is_active' => $session->isCurrentlyActive(),
            'start_time' => $session->start_time,
            'end_time' => $session->end_time
        ]);
    }

    public function activeSession()
    {
        return AttendanceSession::where('is_active', true)->latest()->first();
    }
}
