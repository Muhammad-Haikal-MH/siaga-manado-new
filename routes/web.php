<?php

use App\Http\Controllers\AdminSiagamanadoController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\BpbdAdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserPortalController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// ROLE 1: MASYARAKAT (USER)
// =========================================================================
Route::get('/', [UserPortalController::class, 'home'])->name('home');
Route::get('/berita', [UserPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [UserPortalController::class, 'newsShow'])->name('news.show');
Route::get('/mitigasi', [UserPortalController::class, 'mitigationIndex'])->name('mitigation.index');
Route::get('/mitigasi/{slug}', [UserPortalController::class, 'mitigationShow'])->name('mitigation.show');

Route::middleware(['auth', 'role:masyarakat'])->group(function () {
    Route::get('/riwayat-laporan', [UserPortalController::class, 'reportHistory'])->name('reports.history');
    Route::get('/profil', [UserPortalController::class, 'profile'])->name('profile');
    Route::post('/lapor-bencana', [UserPortalController::class, 'storeReport'])->name('reports.store');
    Route::post('/feedback', [UserPortalController::class, 'storeFeedback'])->name('feedback.store');
    Route::post('/profil', [UserPortalController::class, 'updateProfile'])->name('profile.update');
});

Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRoute()))
    ->middleware('auth')
    ->name('dashboard');

// Role Petugas Admin Siaga Manado Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin_siagamanado'])->group(function () {
    Route::get('/', [AdminSiagamanadoController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminSiagamanadoController::class, 'dashboard'])->name('dashboard.index');

    // Data Pelaporan & Verifikasi (Frame 41, Frame 64, Html -> Body-1)
    Route::get('/laporan', [AdminSiagamanadoController::class, 'laporanIndex'])->name('laporan.index');
    Route::post('/laporan/{id}/verifikasi', [AdminSiagamanadoController::class, 'verifikasiLaporan'])->name('laporan.verifikasi');
    Route::post('/laporan/{id}/tolak', [AdminSiagamanadoController::class, 'tolakLaporan'])->name('laporan.tolak');

    // Berita: Statistik & Draft Berita (Frame 42, Frame 44, Frame 45)
    Route::get('/berita', [AdminContentController::class, 'newsIndex'])->name('berita.index');
    Route::get('/berita/draft', [AdminContentController::class, 'newsIndex'])->defaults('status', 'draft')->name('berita.draft');
    Route::get('/berita/baru', [AdminContentController::class, 'newsCreate'])->name('berita.create');
    Route::post('/berita', [AdminContentController::class, 'newsStore'])->name('berita.store');
    Route::get('/berita/{id}/edit', [AdminContentController::class, 'newsEdit'])->name('berita.edit');
    Route::post('/berita/{id}/update', [AdminContentController::class, 'newsUpdate'])->name('berita.update');
    Route::post('/berita/{id}/publish', [AdminContentController::class, 'newsPublish'])->name('berita.publish');
    Route::delete('/berita/{id}', [AdminContentController::class, 'newsDelete'])->name('berita.delete');

    // Feedback (Frame 39)
    Route::get('/feedback', [AdminSiagamanadoController::class, 'feedbackIndex'])->name('feedback.index');

    // Mitigasi (Frame 46)
    Route::get('/mitigasi', [AdminContentController::class, 'mitigationIndex'])->name('mitigasi.index');
    Route::get('/mitigasi/baru', [AdminContentController::class, 'mitigationCreate'])->name('mitigasi.create');
    Route::post('/mitigasi', [AdminContentController::class, 'mitigationStore'])->name('mitigasi.store');
    Route::get('/mitigasi/{id}/edit', [AdminContentController::class, 'mitigationEdit'])->name('mitigasi.edit');
    Route::post('/mitigasi/{id}/update', [AdminContentController::class, 'mitigationUpdate'])->name('mitigasi.update');
    Route::post('/mitigasi/{id}/publish', [AdminContentController::class, 'mitigationPublish'])->name('mitigasi.publish');
    Route::delete('/mitigasi/{id}', [AdminContentController::class, 'mitigationDelete'])->name('mitigasi.delete');
});

// =========================================================================
// ROLE 2: PETUGAS BPBD (TIM REAKSI CEPAT / TRC)
// =========================================================================
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas_bpbd'])->group(function () {
    Route::get('/', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::post('/check-in-radio', [PetugasController::class, 'checkInRadio'])->name('radio.checkin');

    Route::get('/penugasan', [PetugasController::class, 'assignments'])->name('assignments');
    Route::get('/penugasan/{id}', [PetugasController::class, 'assignmentDetail'])->name('assignments.show');
    Route::post('/penugasan/{id}/terima', [PetugasController::class, 'acceptAssignment'])->name('assignments.accept');

    Route::get('/pengajuan-izin', [PetugasController::class, 'leaveCreate'])->name('leave');
    Route::post('/pengajuan-izin', [PetugasController::class, 'leaveStore'])->name('leave.store');

    Route::get('/notifikasi', [PetugasController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi/baca-semua', [PetugasController::class, 'markAllNotificationsRead'])->name('notifications.readAll');
    Route::post('/notifikasi/{id}/baca', [PetugasController::class, 'markNotificationRead'])->name('notifications.read');
});

// =========================================================================
// ROLE 3: ADMIN BPBD PANEL (PUSDALOPS)
// =========================================================================
Route::redirect('/petugas-bpbd', '/bpbd');
Route::prefix('bpbd')->name('bpbd.')->middleware(['auth', 'role:admin_bpbd'])->group(function () {
    Route::get('/', [BpbdAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [BpbdAdminController::class, 'reports'])->name('reports');
    Route::post('/laporan/{id}/status', [BpbdAdminController::class, 'updateReportStatus'])->name('reports.status');

    Route::get('/plotting', [BpbdAdminController::class, 'plotting'])->name('plotting');
    Route::post('/plotting', [BpbdAdminController::class, 'storePlotting'])->name('plotting.store');

    Route::get('/izin', [BpbdAdminController::class, 'leaves'])->name('leaves');
    Route::post('/izin/{id}/status', [BpbdAdminController::class, 'updateLeaveStatus'])->name('leaves.status');

    Route::get('/petugas', [BpbdAdminController::class, 'officers'])->name('officers');
    Route::get('/petugas/{slug}', [BpbdAdminController::class, 'officerDetail'])->name('officers.show');
    Route::post('/petugas/{slug}', [BpbdAdminController::class, 'updateOfficer'])->name('officers.update');
});

require __DIR__.'/auth.php';
