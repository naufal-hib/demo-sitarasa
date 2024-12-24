<?php

use App\Models\Generation;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenerationController;
use App\Http\Controllers\GeneratePdfController;
use App\Http\Controllers\GenerusSedesaController;
use App\Http\Controllers\GenerusSedaerahController;
use App\Http\Controllers\PengajuanUpdateController;
use App\Http\Controllers\Superadmin\GroupController;
use App\Http\Controllers\Superadmin\TokenController;
use App\Http\Controllers\GenerusSekelompokController;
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
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes for admindaerah
Route::middleware(['auth', 'verified', 'role:superadmin|admindaerah'])->group(function () {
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
    Route::post('/attendance/sessions/{session}/record',  [AttendanceController::class, 'recordAttendance'])->name('attendance.sessions.record');
    Route::put('/attendance/sessions/{session}/end', [AttendanceController::class, 'endSession'])->name('attendance.sessions.end');
    Route::get('/attendance/check-session-status/{session}', [AttendanceController::class, 'checkSessionStatus'])->name('attendance.sessions.check-status');

    // ROUTE DEBUGGING SEARCH BARCODE
    Route::get('/generations/debug-search', [GenerationController::class, 'debugSearch'])->name('generations.debug-search');

    // ROUTE SEARCH ABSENSI BARCODE
    Route::get('/api/generations/search', [GenerationController::class, 'searchGenerations'])->name('generations.search');

    // ROUTE PENGAJUAN SAYA
    Route::get('/pengajuan/data-ajuan', [PengajuanUpdateController::class, 'index'])->name('pengajuan.data-ajuan');
    Route::delete('/pengajuan/bulk-destroy', [PengajuanUpdateController::class, 'bulkDestroy'])->name('pengajuan.bulk-destroy');
    Route::delete('/pengajuan/{id}', [PengajuanUpdateController::class, 'destroy'])->name('pengajuan.destroy');
    Route::delete('/pengajuan/batal/{id}', [PengajuanUpdateController::class, 'batal'])->name('pengajuan.batal');
});

// Routes only for superadmin
Route::middleware(['auth', 'verified', 'role:superadmin'])->group(function () {
    // GENERATION CONTROLLERS CETAK GENERUS
    Route::get('/generations/cetak-generus', [GeneratePdfController::class, 'index'])->name('generations.cetak-generus');
    Route::get('/generations/generate-pdf', [GeneratePdfController::class, 'generatePDF'])->name('generations.pdf');

    // ROUTE PENGAJUAN UPDATE APPROVE REJECT
    Route::post('/pengajuan/{id}/approve', [GenerationController::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan/{id}/reject', [GenerationController::class, 'reject'])->name('pengajuan.reject');
    Route::get('/generations/ajuan', [GenerationController::class, 'ajuan'])->name('generations.ajuan');
    Route::get('/pengajuan/{id}/detail', [GenerationController::class, 'detail'])->name('pengajuan.detail');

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
});

require __DIR__ . '/auth.php';
