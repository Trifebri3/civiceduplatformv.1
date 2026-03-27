<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
// Import Controller sesuai foldernya
use App\Http\Controllers\Admin\PertanyaanAdminController;
use App\Http\Controllers\User\ScreeningController;


Route::get('/', function () {
    return view('welcome');
});

// Grup untuk User Biasa (Role 4) dengan proteksi Screening
Route::middleware(['auth', 'verified', 'screening'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route untuk proses menjawab (Hanya User)
    Route::get('/screening', [ScreeningController::class, 'index'])->name('screening.index');
    Route::post('/screening', [ScreeningController::class, 'store'])->name('screening.store');
    });

use App\Http\Controllers\User\Fase2UserController;
use App\Http\Controllers\User\UserTorController;
use App\Http\Controllers\User\UserFinanceController;
use App\Http\Controllers\User\UsrProgramController;
use App\Http\Controllers\User\UserReportController;
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
 





    // --- GRUP PROGRAM (Learning & My Programs) ---
    Route::prefix('program')->name('program.')->group(function () {
        Route::get('/', [UsrProgramController::class, 'index'])->name('index'); 
        Route::get('/my-list', [UsrProgramController::class, 'myPrograms'])->name('my'); 
        Route::get('/view/{slug}', [UsrProgramController::class, 'show'])->name('show');
        Route::post('/{id}/register', [UsrProgramController::class, 'register'])->name('register');
    });

    // --- GRUP FASE 2 (Dashboard & Invitation) ---
    // Route ini akan menghasilkan nama: user.fase2.dashboard
    Route::prefix('fase2')->name('fase2.')->group(function () {
        Route::get('/dashboard', [Fase2UserController::class, 'index'])->name('dashboard');
        Route::post('/accept/{id}', [Fase2UserController::class, 'acceptInvitation'])->name('accept');

        

        // --- SUB-GRUP TOR ---
        Route::prefix('tor')->name('tor.')->group(function () {
            Route::get('/', [UserTorController::class, 'index'])->name('index');
            Route::get('/{id}', [UserTorController::class, 'show'])->name('show');
            Route::post('/{id}/submit', [UserTorController::class, 'store'])->name('store');
            Route::get('/{id}/pdf', [UserTorController::class, 'downloadPdf'])->name('pdf');
        });

        // --- SUB-GRUP FINANCE ---
        Route::prefix('finance')->name('finance.')->group(function () {
            Route::get('/program/{torId}', [UserFinanceController::class, 'index'])->name('index');
            Route::get('/term/{termId}/apply', [UserFinanceController::class, 'create'])->name('create');
            Route::post('/term/{termId}/store', [UserFinanceController::class, 'store'])->name('store');
            Route::get('/submission/{id}', [UserFinanceController::class, 'show'])->name('show');
        });


        Route::get('/report/create/{finance_id}', [UserReportController::class, 'create'])->name('report.create');
        Route::post('/report/store', [UserReportController::class, 'store'])->name('report.store');

    });












});

















// --- ADMIN PROGRAM (MANAGEMENT PERTANYAAN & HASIL) ---
use App\Http\Controllers\Admin\AdmFase2Controller;
Route::middleware(['auth', 'admin:1,2,3'])->prefix('admin')->name('admin.')->group(function () {
    
    // Manajemen Undangan (Halaman Kiri-Kanan)
    Route::prefix('program/{programId}/fase2-invitation')->name('fase2.invitation.')->group(function () {
        Route::get('/', [AdmFase2Controller::class, 'index'])->name('index');
        Route::post('/process', [AdmFase2Controller::class, 'sendInvitation'])->name('process');
    });

    // Aksi Individual
    Route::post('/fase2/unlock/{id}', [AdmFase2Controller::class, 'unlockAccess'])->name('fase2.unlock');
    Route::delete('/fase2/revoke/{id}', [AdmFase2Controller::class, 'revokeInvitation'])->name('fase2.revoke');
});




use App\Http\Controllers\Admin\AdminFase2MonitoringController;

Route::prefix('admin/fase2-monitoring')->name('admin.fase2.')->group(function() {
    // Jalur Keuangan
    Route::get('/finance', [AdminFase2MonitoringController::class, 'financeIndex'])->name('finance.index');
    Route::get('/finance/{id}', [AdminFase2MonitoringController::class, 'financeShow'])->name('finance.show');
    Route::post('/finance/{id}/update', [AdminFase2MonitoringController::class, 'financeUpdate'])->name('finance.update');

    // Jalur Laporan
    Route::get('/report', [AdminFase2MonitoringController::class, 'reportIndex'])->name('report.index');
    Route::get('/report/{id}', [AdminFase2MonitoringController::class, 'reportShow'])->name('report.show');
    Route::post('/report/{id}/update', [AdminFase2MonitoringController::class, 'reportUpdate'])->name('report.update');


// Jalur Utama Report Index
    Route::get('/report', [AdminFase2MonitoringController::class, 'reportIndex'])->name('report.index');

    // Route untuk Tombol "Update Cepat" (Saklar di Card)
    Route::post('/report/template/{id}/update-config', [AdminFase2MonitoringController::class, 'updateConfig'])
        ->name('report.update-config');

    // Route untuk Tombol "+ Template Baru"
    Route::get('/report/template/create', [AdminFase2MonitoringController::class, 'templateCreate'])
        ->name('report.template.create');

    // Route untuk Tombol "Edit" (Icon Pensil di Card)
    Route::get('/report/template/{id}/edit', [AdminFase2MonitoringController::class, 'templateEdit'])
        ->name('report.template.edit');

    // Route untuk Verifikasi/Review Laporan (Modal Review & ACC)
    Route::post('/report/{id}/verify', [AdminFase2MonitoringController::class, 'reportVerify'])
        ->name('report.verify');
    });

use App\Http\Controllers\Admin\AdmProgramController;
use App\Http\Controllers\Admin\AdmIdentitasFaseDuaController;
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // CRUD Pertanyaan (index, create, store, edit, update, destroy)
    Route::resource('pertanyaan', PertanyaanAdminController::class);

    // Monitoring Jawaban Peserta
    Route::get('/hasil-screening', [PertanyaanAdminController::class, 'listJawaban'])->name('pertanyaan.list_peserta');
    Route::get('/hasil-screening/{id}', [PertanyaanAdminController::class, 'detailJawaban'])->name('pertanyaan.detail_user');
    
    // Download Laporan PDF
    Route::get('/download-screening/{user_id}', [PertanyaanAdminController::class, 'downloadPDF'])->name('pertanyaan.download_pdf');


// Route CRUD Program
    Route::resource('program', AdmProgramController::class);
    // Route Pendaftar
    Route::get('program/{id}/pendaftar', [AdmProgramController::class, 'pendaftar'])
         ->name('program.pendaftar');
// Route Khusus PDF (Harus didefinisikan agar nama 'admin.program.pdf' tersedia)
    Route::get('program/{id}/export-pdf', [AdmProgramController::class, 'exportPdf'])
         ->name('program.pdf');



Route::prefix('fase2-manage')->name('fase2.')->group(function () {
        Route::get('/', [AdmIdentitasFaseDuaController::class, 'index'])->name('index'); // route('admin.fase2.index')
        Route::get('/create', [AdmIdentitasFaseDuaController::class, 'create'])->name('create');
        Route::post('/store', [AdmIdentitasFaseDuaController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdmIdentitasFaseDuaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdmIdentitasFaseDuaController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdmIdentitasFaseDuaController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/toggle', [AdmIdentitasFaseDuaController::class, 'toggleStatus'])->name('toggle');
    });

    });



use App\Http\Controllers\Admin\AdmTorTemplateController;
use App\Http\Controllers\Admin\AdmTorSectionController;
// routes/web.php

// routes/web.php

Route::middleware(['auth', 'admin:1,2,3'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::prefix('fase2/tor-builder')->name('fase2.tor.')->group(function () {
    
Route::delete('/section/force-delete/{id}', [AdmTorSectionController::class, 'destroy'])->name('sections.destroy');
        Route::delete('/delete-template/{id}', [AdmTorTemplateController::class, 'destroy'])->name('destroy');
        // --- CRUD TEMPLATE (Induk) ---
        Route::get('/', [AdmTorTemplateController::class, 'index'])->name('index');
        Route::get('/create', [AdmTorTemplateController::class, 'create'])->name('create');
        Route::post('/store', [AdmTorTemplateController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdmTorTemplateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdmTorTemplateController::class, 'update'])->name('update');
        // Pastikan ini menggunakan AdmTorTemplateController
        Route::delete('/{id}/delete-template', [AdmTorTemplateController::class, 'destroy'])->name('destroy');

        // --- CRUD SECTIONS (Komponen di dalam Template) ---
        Route::prefix('{templateId}/sections')->name('sections.')->group(function () {
            Route::get('/', [AdmTorSectionController::class, 'index'])->name('index');
            Route::post('/', [AdmTorSectionController::class, 'store'])->name('store');

        });
        // PINDAHKAN DELETE SECTION KE LUAR PREFIX AGAR PARAMETERNYA TIDAK DOUBLE
       
    });

});

use App\Http\Controllers\Admin\AdmTorMonitoringController;
Route::prefix('admin/fase2/monitoring')->name('admin.fase2.monitoring.')->group(function () {
    // Daftar Peserta per Template
    Route::get('/{templateId}', [AdmTorMonitoringController::class, 'index'])->name('index');
    
    // Detail Jawaban per User
    Route::get('/{templateId}/user/{userId}', [AdmTorMonitoringController::class, 'show'])->name('show');
    
    // Aksi Approval & Reset
    Route::post('/{templateId}/user/{userId}/status', [AdmTorMonitoringController::class, 'updateStatus'])->name('status');
    Route::post('/{templateId}/user/{userId}/reset', [AdmTorMonitoringController::class, 'resetAttempt'])->name('reset');
// PERBAIKAN DI SINI: Cukup tulis 'pdf' saja karena prefix name sudah ada di group
    Route::get('/{templateId}/user/{userId}/pdf', [AdmTorMonitoringController::class, 'generatePDF'])
        ->name('pdf');


    
    });


use App\Http\Controllers\Admin\AdmTorSettingsController;
Route::prefix('fase2/tor-settings')->name('admin.fase2.tor.settings.')->group(function () {
    // Route khusus untuk update timeline/periode
    Route::put('/{id}/timeline', [AdmTorSettingsController::class, 'updateTimeline'])->name('update_timeline');
    
    // Route shortcut status
    Route::patch('/{id}/toggle', [AdmTorSettingsController::class, 'toggleStatus'])->name('toggle');
});
use App\Http\Controllers\Admin\AdmFinanceTermController;

// Group Admin
Route::middleware(['auth', 'admin:1,2,3'])->prefix('admin')->name('admin.')->group(function () {

    // Group Khusus Manajemen Keuangan Fase 2
    Route::prefix('fase2/finance')->name('fase2.finance.')->group(function () {
        
        // Resource untuk Termin (Berdasarkan TOR Template ID)
        // Contoh: admin/fase2/finance/term/1 (Menampilkan semua termin untuk TOR id 1)
        Route::get('/term/{torId}', [AdmFinanceTermController::class, 'index'])->name('term.index');
        Route::get('/term/{torId}/create', [AdmFinanceTermController::class, 'create'])->name('term.create');
        Route::post('/term/{torId}/store', [AdmFinanceTermController::class, 'store'])->name('term.store');
        
        // Edit & Update Per Item Termin
        Route::get('/term/{id}/edit', [AdmFinanceTermController::class, 'edit'])->name('term.edit');
        Route::put('/term/{id}/update', [AdmFinanceTermController::class, 'update'])->name('term.update');
        Route::delete('/term/{id}/destroy', [AdmFinanceTermController::class, 'destroy'])->name('term.destroy');

        // Toggle Status Aktif/Non-Aktif (Quick Action)
        Route::patch('/term/{id}/toggle', [AdmFinanceTermController::class, 'toggleStatus'])->name('term.toggle');

    });

});


use App\Http\Controllers\Admin\AdminReportController;
/**
 * ROUTE TERISOLASI: MANAGEMENT LAPORAN FASE 2
 * Akses: /admin/fase2-report/*
 */
Route::middleware(['auth'])->prefix('admin/fase2-report')->name('admin.fase2.report.')->group(function() {
    
    // 1. MONITORING (Halaman Utama Laporan Masuk)
    Route::get('/', [AdminReportController::class, 'index'])->name('index');
    
    // 2. VERIFIKASI (Proses ACC/Revisi Laporan dari User)
    Route::post('/verify/{id}', [AdminReportController::class, 'verify'])->name('verify');

    // 3. TEMPLATE BUILDER (Pengaturan Form & Saklar Fitur)
    Route::prefix('template')->name('template.')->group(function() {
        
        // Menampilkan Form Create Template
        Route::get('/create', [AdminReportController::class, 'create'])->name('create');
        
        // Proses Simpan Template (POST) - Pastikan ini dipanggil <form method="POST">
        Route::post('/store', [AdminReportController::class, 'store'])->name('store');
        
        // Edit Template yang Sudah Ada
        Route::get('/{id}/edit', [AdminReportController::class, 'editTemplate'])->name('edit');
        
        // Update Konfigurasi Saklar Cepat (Quick Toggle)
        Route::post('/{id}/update-config', [AdminReportController::class, 'updateConfig'])->name('update-config');
    });

});


















// Route Profile bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';