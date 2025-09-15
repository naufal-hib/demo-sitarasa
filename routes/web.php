<?php

use App\Models\Generation;
use App\Exports\GenerusExport;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenerationController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\GeneratePdfController;
use App\Http\Controllers\SupportChatController;
use App\Http\Controllers\GenerusSedesaController;
use App\Http\Controllers\HistoryGenerusController;
use App\Http\Controllers\Cai\CaiActivityController;
use App\Http\Controllers\GenerusSedaerahController;
use App\Http\Controllers\PengajuanUpdateController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\MunaqosyahController;
use App\Http\Controllers\Superadmin\GroupController;
use App\Http\Controllers\Superadmin\TokenController;
use App\Http\Controllers\Cai\CaiAttendanceController;
use App\Http\Controllers\GenerusSekelompokController;
use App\Http\Controllers\AchievementChapterController;
use App\Http\Controllers\Cai\CaiParticipantController;
use App\Http\Controllers\Superadmin\VillageController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Attendance\KegiatanDesaController;
use App\Http\Controllers\Attendance\KegiatanDaerahController;
use App\Http\Controllers\Attendance\KegiatanKelompokController;

// WELCOME CONTROLLERS
Route::get('/', function () {
  return view('auth.login');
});

// GENERAL CONTROLLERS
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/get-groups/{village_id}', [GroupController::class, 'getGroupsByVillage'])->name('get.groups');
Route::get('/get-ket-statuses/{statusId}', [StatusController::class, 'getKetStatuses'])->name('get.ket.statuses');

// PROFILE CONTROLLERS
Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update-avatar');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('support-chat')->group(function () {
  Route::get('/chats', [SupportChatController::class, 'getChats'])->name('support-chat.get');
  Route::post('/store', [SupportChatController::class, 'store'])->name('support-chat.store');
  Route::post('/bug-report-link', [SupportChatController::class, 'generateBugReportLink'])->name('support-chat.bug-link');
});

// CAI Routes - Only for Superadmin & Admin Daerah
Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah'])->prefix('cai')->group(function () {
  // CAI Activities
  Route::get('cai-participants/search', [\App\Http\Controllers\Cai\CaiParticipantController::class, 'search'])
    ->name('cai-participants.search');
  Route::resource('cai-activities', \App\Http\Controllers\Cai\CaiActivityController::class);
  Route::get('/data-cai-online', [\App\Http\Controllers\Cai\CaiActivityController::class, 'index'])
    ->name('cai.data-cai-online');

  // CAI Participants
  Route::resource('cai-participants', \App\Http\Controllers\Cai\CaiParticipantController::class)
    ->except(['index', 'create', 'show']);
  Route::get('cai-participants/export/{activity}', [\App\Http\Controllers\Cai\CaiParticipantController::class, 'export'])
    ->name('cai-participants.export');
  Route::get('cai-participants/search', [\App\Http\Controllers\Cai\CaiParticipantController::class, 'search'])
    ->name('cai-participants.search');

  // Routes baru untuk import dan template
  Route::post('cai-participants/import', [\App\Http\Controllers\Cai\CaiParticipantController::class, 'import'])
    ->name('cai-participants.import');
  Route::get('cai-participants/template/{activity}', [\App\Http\Controllers\Cai\CaiParticipantController::class, 'downloadTemplate'])
    ->name('cai-participants.template');

  // CAI Attendance
  Route::prefix('cai-attendance')->group(function () {
    Route::get('{caiActivity}/dashboard', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'dashboard'])
      ->name('cai-attendance.dashboard');
    Route::post('{caiActivity}/setup', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'setupConfig'])
      ->name('cai-attendance.setup');
    Route::get('{caiActivity}/daily/{day}', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'dailyAttendance'])
      ->name('cai-attendance.daily');
    Route::post('sessions/{session}/toggle', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'toggleSession'])
      ->name('cai-attendance.toggle-session');
    Route::get('{caiActivity}/sessions/{session}/input', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'inputForm'])
      ->name('cai-attendance.input');
    Route::post('sessions/{session}/record', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'storeAttendance'])
      ->name('cai-attendance.record');
    Route::post('sessions/{session}/rename', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'renameSession'])
      ->name('cai-attendance.rename-session');
    Route::get('{caiActivity}/export-daily/{day}', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'exportDaily'])
      ->name('cai-attendance.export-daily');
    Route::get('{caiActivity}/export-all', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'exportAll'])
      ->name('cai-attendance.export-all');
    Route::middleware('role:superadmin')->group(function () {
      Route::put('attendance/{attendance}/update', [\App\Http\Controllers\Cai\CaiAttendanceController::class, 'updateAttendance'])
        ->name('cai-attendance.update');
    });
  });
});

// KURIKULUM ROUTES - UNTUK SEMUA ADMIN (kelompok, desa, daerah, superadmin)
Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah|admindesa|adminkelompok'])->group(function () {

  // PENCAPAIAN GENERUS - ROUTES YANG SUDAH ADA (TETAP)
  Route::get('/kurikulum/pencapaian-generus', [KurikulumController::class, 'index'])->name('kurikulum.pencapaian-generus.index');
  Route::get('/kurikulum/pencapaian-generus/{generation}', [KurikulumController::class, 'show'])->name('kurikulum.pencapaian-generus.show');
  Route::get('/kurikulum/get-class-targets', [KurikulumController::class, 'getClassTargets'])->name('kurikulum.get-class-targets');

  // TAMBAHKAN ROUTES BARU INI (JIKA BELUM ADA):
  Route::get('/kurikulum/get-sub-classes', [KurikulumController::class, 'getSubClasses'])->name('kurikulum.get-sub-classes');
  Route::post('/kurikulum/pencapaian-generus/{generation}/save-progress', [KurikulumController::class, 'saveProgress'])->name('kurikulum.save-progress');
  Route::post('/kurikulum/pencapaian-generus/{generation}/reset-class-progress', [KurikulumController::class, 'resetClassProgress'])->name('kurikulum.reset-class-progress');

  // ROUTES LAMA TETAP DIPAKAI (JANGAN HAPUS)
  Route::post('/kurikulum/pencapaian-generus/{generation}/update-progress', [KurikulumController::class, 'updateProgress'])->name('kurikulum.pencapaian-generus.update-progress');
  Route::post('/kurikulum/pencapaian-generus/{generation}/reset-progress', [KurikulumController::class, 'resetProgress'])->name('kurikulum.pencapaian-generus.reset-progress');

  Route::get('/kurikulum/target-kurikulum', [KurikulumController::class, 'targetKurikulum'])->name('kurikulum.target-kurikulum');
  Route::get('/kurikulum/target-kurikulum/{classLevel}', [KurikulumController::class, 'showTargetKurikulum'])->name('kurikulum.target-kurikulum.show');
  Route::get('/kurikulum/target-kurikulum-data/{classLevel}', [KurikulumController::class, 'getTargetKurikulumData'])->name('kurikulum.target-kurikulum.data');

  // Halaman utama munaqosyah (semua admin)
  Route::get('/kurikulum/munaqosyah', [MunaqosyahController::class, 'index'])->name('kurikulum.munaqosyah.index');
  // Check status munaqosyah untuk unlock modal (AJAX)
  Route::get('/kurikulum/munaqosyah/check-status', [MunaqosyahController::class, 'checkMunaqosyahStatus'])->name('kurikulum.munaqosyah.check-status');
  // FLOW MUNAQOSYAH - URUTAN YANG BENAR:
  // 1. Start munaqosyah generus (halaman start dengan data generus)
  Route::get('/kurikulum/munaqosyah/{generation}/start', [MunaqosyahController::class, 'startMunaqosyah'])->name('kurikulum.munaqosyah.start');
  // 2. Konfirmasi materi yang akan diujikan (YA/TIDAK)
  Route::get('/kurikulum/munaqosyah/{generation}/confirm-material', [MunaqosyahController::class, 'confirmMaterial'])->name('kurikulum.munaqosyah.confirm-material');
  // 3a. Jika pilih TIDAK -> select material
  Route::get('/kurikulum/munaqosyah/select-material/{generation}', [MunaqosyahController::class, 'selectMaterial'])->name('kurikulum.munaqosyah.select-material');
  // 3b. Proses pilihan materi (dari select material)
  Route::post('/kurikulum/munaqosyah/{generation}/process-material', [MunaqosyahController::class, 'processMaterialSelection'])->name('kurikulum.munaqosyah.process-material');
  // 4. Form assessment (dari YA langsung atau dari pilihan material)
  Route::get('/kurikulum/munaqosyah/assessment/{generation}', [MunaqosyahController::class, 'showAssessmentForm'])->name('kurikulum.munaqosyah.assessment-form');
  // 5. Simpan hasil munaqosyah
  Route::post('/kurikulum/munaqosyah/store-assessment', [MunaqosyahController::class, 'storeAssessment'])->name('kurikulum.munaqosyah.store-assessment');
  // Print hasil munaqosyah
  Route::get('/kurikulum/munaqosyah/print', [MunaqosyahController::class, 'printResults'])->name('kurikulum.munaqosyah.print');
  // AJAX utilities
  Route::get('/kurikulum/munaqosyah/get-targets', [MunaqosyahController::class, 'getClassTargets'])->name('kurikulum.munaqosyah.get-targets');
  Route::patch('/kurikulum/munaqosyah/{generation}/update-data', [MunaqosyahController::class, 'updateGenerationData'])->name('kurikulum.munaqosyah.update-data');
  Route::post('/kurikulum/munaqosyah/{generation}/validate', [MunaqosyahController::class, 'validateBeforeStart'])->name('kurikulum.munaqosyah.validate');
  Route::get('/kurikulum/munaqosyah/result-detail', [MunaqosyahController::class, 'getResultDetail'])->name('kurikulum.munaqosyah.result-detail');
});

// Routes for admindaerah
Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah'])->group(function () {
  // ACHIEVEMENT LAMA - TETAP ADA UNTUK BACKWARD COMPATIBILITY
  Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
  Route::get('/achievements/{generation}', [AchievementController::class, 'show'])->name('achievements.show');
  Route::patch('/achievements/{generation}', [AchievementController::class, 'update'])->name('achievements.update');

  // DATA KURIKULUM ROUTES YANG SUDAH ADA (TETAP)
  Route::get('/kurikulum/data-kurikulum', [KurikulumController::class, 'dataKurikulum'])->name('kurikulum.data-kurikulum');
  Route::post('/kurikulum/data-kurikulum', [KurikulumController::class, 'storeDataKurikulum'])->name('kurikulum.store-data-kurikulum');
  Route::put('/kurikulum/data-kurikulum/{id}', [KurikulumController::class, 'updateDataKurikulum'])->name('kurikulum.update-data-kurikulum');
  Route::delete('/kurikulum/data-kurikulum/{id}', [KurikulumController::class, 'destroyDataKurikulum'])->name('kurikulum.destroy-data-kurikulum');

  // TAMBAHKAN ROUTES BARU INI:
  Route::get('/kurikulum/data-kurikulum/{id}/get', [KurikulumController::class, 'getTarget'])->name('kurikulum.get-target');
  Route::patch('/kurikulum/data-kurikulum/{id}/toggle-active', [KurikulumController::class, 'toggleActiveTarget'])->name('kurikulum.toggle-active-target');
  Route::post('/kurikulum/data-kurikulum/bulk-delete', [KurikulumController::class, 'bulkDeleteTargets'])->name('kurikulum.bulk-delete-targets');

  Route::put('/kurikulum/target-kurikulum/{id}/update-semester', [KurikulumController::class, 'updateTargetSemester'])->name('kurikulum.target-kurikulum.update-semester');
  Route::post('/kurikulum/target-kurikulum/bulk-update-semester', [KurikulumController::class, 'bulkUpdateSemester'])->name('kurikulum.target-kurikulum.bulk-update-semester');
  Route::put('/kurikulum/target-kurikulum/update-tahun-ajaran', [KurikulumController::class, 'updateTahunAjaran'])->name('kurikulum.target-kurikulum.update-tahun-ajaran');

  // ACHIEVEMENT CHAPTERS - PINDAH KE ROUTE BARU JUGA
  Route::resource('kurikulum/achievement-chapters', AchievementChapterController::class)->except(['create', 'edit', 'show']);

  // Manajemen session munaqosyah
  Route::get('/kurikulum/munaqosyah/manage-session', [MunaqosyahController::class, 'manageSession'])->name('kurikulum.munaqosyah.manage-session');
  // Mulai session munaqosyah
  Route::post('/kurikulum/munaqosyah/start-session', [MunaqosyahController::class, 'startSession'])->name('kurikulum.munaqosyah.start-session');
  // Update session munaqosyah
  Route::patch('/kurikulum/munaqosyah/session/{session}', [MunaqosyahController::class, 'updateSession'])->name('kurikulum.munaqosyah.update-session');
  // Akhiri session munaqosyah
  Route::patch('/kurikulum/munaqosyah/session/{session}/end', [MunaqosyahController::class, 'endSession'])->name('kurikulum.munaqosyah.end-session');
  // Get session statistics (AJAX)
  Route::get('/kurikulum/munaqosyah/session-statistics', [MunaqosyahController::class, 'getSessionStatistics'])->name('kurikulum.munaqosyah.session-statistics');
  // NEW ROUTE: Reopen session munaqosyah
  Route::patch('/kurikulum/munaqosyah/session/{session}/reopen', [MunaqosyahController::class, 'reopenSession'])->name('kurikulum.munaqosyah.reopen-session');

  // ATTENDANCE KEG DAERAH
  Route::get('/attendance/kegiatan-daerah/{id}/detail', [KegiatanDaerahController::class, 'show'])->name('attendance.keg-daerah.show');
  Route::get('/attendance/kegiatan-daerah/history', [KegiatanDaerahController::class, 'history'])->name('attendance.keg-daerah.history');
  Route::delete('/attendance/kegiatan-daerah/destroy/{id}', [KegiatanDaerahController::class, 'destroySession'])->name('attendance.keg-daerah.destroySession');
  Route::resource('attendance/kegiatan-daerah', KegiatanDaerahController::class);
  Route::get('/attendance/keg-daerah/{session}/preview', [KegiatanDaerahController::class, 'previewAttendance'])->name('attendance.keg-daerah.preview');
  Route::get('/attendance/keg-daerah/{session}/download-pdf', [KegiatanDaerahController::class, 'downloadPDF'])->name('attendance.keg-daerah.pdf');

  // GENERATION CONTROLLERS SEDAERAH
  Route::get('/generations/create/pengajuan-daerah', [GenerusSedaerahController::class, 'createPengajuan'])->name('generations.create.pengajuan-daerah');
  Route::post('/generations/store/pengajuan-daerah', [GenerusSedaerahController::class, 'storePengajuan'])->name('generations.store.pengajuan-daerah');
  Route::get('/generations/{uuid}/pengajuan-daerah', [GenerusSedaerahController::class, 'create'])->name('generations.pengajuan-daerah');
  Route::resource('/generations/sedaerah', GenerusSedaerahController::class);
});

// Routes for admindesa
Route::middleware(['auth', 'verified', 'role:superadmin|admindesa'])->group(function () {
  // ATTENDANCE KEG DESA
  Route::get('/attendance/kegiatan-desa/{id}/detail', [KegiatanDesaController::class, 'show'])->name('attendance.keg-desa.show');
  Route::get('/attendance/kegiatan-desa/history', [KegiatanDesaController::class, 'history'])->name('attendance.keg-desa.history');
  Route::delete('/attendance/kegiatan-desa/destroy/{id}', [KegiatanDesaController::class, 'destroySession'])->name('attendance.keg-desa.destroySession');
  Route::resource('attendance/kegiatan-desa', KegiatanDesaController::class);
  Route::get('/attendance/keg-desa/{session}/preview', [KegiatanDesaController::class, 'previewAttendance'])->name('attendance.keg-desa.preview');
  Route::get('/attendance/keg-desa/{session}/download-pdf', [KegiatanDesaController::class, 'downloadPDF'])->name('attendance.keg-desa.pdf');

  // GENERATION CONTROLLERS SEDESA
  Route::get('/generations/create/pengajuan-desa', [GenerusSedesaController::class, 'createPengajuan'])->name('generations.create.pengajuan-desa');
  Route::post('/generations/store/pengajuan-desa', [GenerusSedesaController::class, 'storePengajuan'])->name('generations.store.pengajuan-desa');
  Route::get('/generations/{uuid}/pengajuan-desa', [GenerusSedesaController::class, 'create'])->name('generations.pengajuan-desa');
  Route::resource('/generations/sedesa', GenerusSedesaController::class);
});

// Routes for adminkelompok
Route::middleware(['auth', 'verified', 'role:superadmin|adminkelompok'])->group(function () {
  // ATTENDANCE KEG KELOMPOK
  Route::delete('/attendance/kegiatan-kelompok/destroy/{id}', [KegiatanKelompokController::class, 'destroySession'])->name('attendance.keg-kelompok.destroySession');
  Route::get('/attendance/kegiatan-kelompok/{id}/detail', [KegiatanKelompokController::class, 'show'])->name('attendance.keg-kelompok.show');
  Route::get('/attendance/kegiatan-kelompok/history', [KegiatanKelompokController::class, 'history'])->name('attendance.keg-kelompok.history');
  Route::resource('attendance/kegiatan-kelompok', KegiatanKelompokController::class);
  Route::get('/attendance/keg-kelompok/{session}/download-pdf', [KegiatanKelompokController::class, 'downloadPDF'])->name('attendance.keg-kelompok.pdf');

  // GENERATION CONTROLLERS SEKELOMPOK
  Route::get('/generations/create/pengajuan-klp', [GenerusSekelompokController::class, 'createPengajuan'])->name('generations.create.pengajuan-kelompok');
  Route::post('/generations/store/pengajuan-klp', [GenerusSekelompokController::class, 'storePengajuan'])->name('generations.store.pengajuan-kelompok');
  Route::get('/generations/{uuid}/pengajuan-klp', [GenerusSekelompokController::class, 'create'])->name('generations.pengajuan-kelompok');
  Route::resource('/generations/sekelompok', GenerusSekelompokController::class);
});

// Shared routes for admindaerah, admindesa, and adminkelompok
Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah|admindesa|adminkelompok'])->group(function () {
  // Attendance Sessions Routes
  Route::post('/attendance/sessions/{activityType}/start', [AttendanceController::class, 'startSession'])->name('attendance.sessions.start');
  Route::get('/attendance/sessions/{session}/form', [AttendanceController::class, 'showForm'])->name('attendance.sessions.form');
  Route::post('/attendance/sessions/{session}/record', [AttendanceController::class, 'recordAttendance'])->name('attendance.sessions.record');
  Route::put('/attendance/sessions/{session}/end', [AttendanceController::class, 'endSession'])->name('attendance.sessions.end');
  Route::get('/attendance/check-session-status/{session}', [AttendanceController::class, 'checkSessionStatus'])->name('attendance.sessions.check-status');

  // ROUTE DEBUGGING SEARCH BARCODE
  Route::get('/generations/debug-search', [GenerationController::class, 'debugSearch'])->name('generations.debug-search');

  // ROUTE SEARCH ABSENSI BARCODE
  Route::get('/api/generations/search', [GenerationController::class, 'searchGenerations'])->name('generations.search');

  // NEW: Routes untuk fullscreen attendance support
  Route::get('/attendance/sessions/{session}/data', [AttendanceController::class, 'getAttendanceData'])
    ->name('attendance.sessions.data');
  Route::get('/attendance/sessions/{session}/statistics', [AttendanceController::class, 'getAttendanceStatistics'])
    ->name('attendance.sessions.statistics');

  // ROUTE PENGAJUAN SAYA
  Route::get('/pengajuan/data-ajuan', [PengajuanUpdateController::class, 'index'])->name('pengajuan.data-ajuan');
  Route::get('/pengajuan/{id}/detail', [GenerationController::class, 'detail'])->name('pengajuan.detail');
  Route::delete('/pengajuan/bulk-destroy', [PengajuanUpdateController::class, 'bulkDestroy'])->name('pengajuan.bulk-destroy');
  Route::delete('/pengajuan/{id}', [PengajuanUpdateController::class, 'destroy'])->name('pengajuan.destroy');
  Route::delete('/pengajuan/batal/{id}', [PengajuanUpdateController::class, 'batal'])->name('pengajuan.batal');
});

Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah|admindesa'])->group(function () {
  // GENERATION CONTROLLERS CETAK GENERUS
  Route::get('/generations/cetak-generus', [GeneratePdfController::class, 'index'])->name('generations.cetak-generus');
  Route::get('/generations/generate-pdf', [GeneratePdfController::class, 'generatePDF'])->name('generations.pdf');
  Route::get('/generations/generate-excel', [GeneratePdfController::class, 'generateExcel'])->name('generations.excel');
});

// Routes only for superadmin
Route::middleware(['auth', 'verified', 'role:superadmin'])->group(function () {
  Route::post('users/bulk-destroy', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
  Route::get('users/export', [UserController::class, 'export'])->name('users.export');
  Route::post('users/import', [UserController::class, 'import'])->name('users.import');
  Route::get('users/template', [UserController::class, 'downloadTemplate'])->name('users.template');

  Route::middleware(['auth', 'role:superadmin'])->prefix('support-chat')->group(function () {
    Route::get('/manage', [SupportChatController::class, 'index'])->name('support-chat.index');
    Route::post('/{supportChat}/answer', [SupportChatController::class, 'answer'])->name('support-chat.answer');
    Route::delete('/{supportChat}', [SupportChatController::class, 'destroy'])->name('support-chat.destroy');
    Route::post('/{supportChat}/toggle-visibility', [SupportChatController::class, 'toggleVisibility'])->name('support-chat.toggle');
    Route::get('/{supportChat}', [SupportChatController::class, 'show'])->name('support-chat.show');
  });

  // ROUTE PENGAJUAN UPDATE APPROVE REJECT
  Route::post('/pengajuan/{id}/approve', [GenerationController::class, 'approve'])->name('pengajuan.approve');
  Route::post('/pengajuan/{id}/reject', [GenerationController::class, 'reject'])->name('pengajuan.reject');
  Route::get('/generations/ajuan', [GenerationController::class, 'ajuan'])->name('generations.ajuan');

  // ROUTE IMPORT GENERATION
  Route::get('/generations/download-template', [GenerationController::class, 'downloadTemplate'])->name('generations.download-template');
  Route::post('/generations/import', [GenerationController::class, 'import'])->name('generations.import');
  Route::resource('/generations', GenerationController::class);

  // TOKEN CONTROLLERS
  Route::get('/token/edit', [TokenController::class, 'edit'])->name('token.edit');
  Route::put('/token/update', [TokenController::class, 'update'])->name('token.update');

  // MASTER DATA CONTROLLERS
  Route::resource('/villages', VillageController::class);
  Route::resource('/groups', GroupController::class);
  Route::resource('/levels', LevelController::class);
  Route::resource('/status', StatusController::class);

  // USER CONTROLLERS
  Route::resource('users', UserController::class)->middleware('permission:users-read');
  Route::get('users/{user}/roles', [UserController::class, 'editRoles'])
    ->name('users.roles.edit')
    ->middleware('permission:users-update');
  Route::put('users/{user}/roles', [UserController::class, 'updateRoles'])
    ->name('users.roles.update')
    ->middleware('permission:users-update');

  // GENERUS DELETION HISTORY ROUTES (SUPERADMIN ONLY)
  Route::get('/generus/deleted-history', [HistoryGenerusController::class, 'index'])
    ->name('generus.deleted-history');
  Route::post('/generus/{id}/restore', [HistoryGenerusController::class, 'restore'])
    ->name('generus.restore');
  Route::delete('/generus/{id}/force-delete', [HistoryGenerusController::class, 'forceDelete'])
    ->name('generus.force-delete');
  Route::post('/generus/bulk-restore', [HistoryGenerusController::class, 'bulkRestore'])
    ->name('generus.bulk-restore');
  Route::get('/generus/{id}/deletion-details', [HistoryGenerusController::class, 'getDeletionDetails'])
    ->name('generus.deletion-details');
});

require __DIR__ . '/auth.php';
