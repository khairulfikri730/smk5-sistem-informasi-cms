<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\Admin\KerusakanController as AdminKerusakanController;
use App\Http\Controllers\Admin\InventarisController as AdminInventarisController;
use App\Http\Controllers\Admin\LaboratoriumController as AdminLaboratoriumController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\DaftarUlangController;
use App\Http\Controllers\Admin\AdminPpdbController;
use App\Http\Controllers\SistemAkademikController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\WakilPerusahaanController;
use App\Http\Controllers\Admin\AdminWakilPerusahaanController;
use App\Http\Controllers\WakilPerusahaanDashboardController;
use App\Http\Controllers\WakilPerusahaanOpeningsController;
use App\Http\Controllers\Admin\JadwalLaboratoriumController;
use App\Http\Controllers\Admin\LaborCrudController;
use App\Http\Controllers\Siswa\LaborController;
use App\Http\Controllers\Siswa\JadwalController;
use App\Http\Controllers\Siswa\InventarisController as SiswaInventarisController;
use App\Http\Controllers\Siswa\LaporanController;
use App\Http\Controllers\WakilPerusahaanInternsController;
use App\Http\Controllers\Siswa\MagangLaporanController;
use App\Http\Controllers\WakilPerusahaanReportsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Auth routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']); 

// Super Admin Routes
Route::prefix('admin/manage')->name('admin.manage.')->middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/', [SuperAdminController::class, 'index'])->name('index');
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/create', [SuperAdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [SuperAdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])->name('users.destroy');
});

// PPDB Routes - Make registration accessible to all users
Route::prefix('ppdb')->name('ppdb.')->group(function () {
    // Public routes accessible by anyone (including guests)
    Route::get('/', [PpdbController::class, 'index'])->name('index');
    Route::get('/create', [PpdbController::class, 'create'])->name('create');
    Route::post('/store', [PpdbController::class, 'store'])->name('store');
    
    // Admin-only routes requiring admin_ppdb role
    Route::middleware(['auth', 'role:super_admin,admin_ppdb'])->group(function () {
        Route::get('/laporan', [PpdbController::class, 'laporan'])->name('laporan');
        Route::get('/{calonSiswa}/edit', [PpdbController::class, 'edit'])->name('edit');
        Route::put('/{calonSiswa}', [PpdbController::class, 'update'])->name('update');
        Route::delete('/{calonSiswa}', [PpdbController::class, 'destroy'])->name('destroy');
        Route::post('/kirim-email-kelulusan/{calonSiswa}', [PpdbController::class, 'sendEmailKelulusan'])->name('emailkelulusan');
    });
});

// Daftar Ulang Routes
Route::get('/daftar-ulang', [DaftarUlangController::class, 'create'])->name('daftar-ulang.create');
Route::post('/daftar-ulang', [DaftarUlangController::class, 'store'])->name('daftar-ulang.store');
Route::get('/daftar-ulang/success', [DaftarUlangController::class, 'success'])->name('daftar-ulang.success');

// Admin PPDB Routes
Route::prefix('admin/ppdb')->name('admin.ppdb.')->middleware(['auth', 'role:admin_ppdb'])->group(function () {
    Route::get('/daftar-ulang', [AdminPpdbController::class, 'daftarUlangIndex'])->name('daftar-ulang.index');
    Route::put('/daftar-ulang/{id}/approve', [AdminPpdbController::class, 'approveDaftarUlang'])->name('daftar-ulang.approve');
    Route::put('/daftar-ulang/{id}/reject', [AdminPpdbController::class, 'rejectDaftarUlang'])->name('daftar-ulang.reject');
});

// Sistem Akademik - Consolidate routes
Route::prefix('sistem-akademik')->name('sistem_akademik.')->middleware(['auth'])->group(function () {
    Route::get('/', [SistemAkademikController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\SistemAkademikController::class, 'dashboard'])->name('dashboard');
    
    // Admin routes
    Route::middleware(['role:super_admin,admin_sa'])->group(function () {
        Route::resource('berita', BeritaController::class);
        Route::resource('kelas', KelasController::class);
        Route::get('/siswa', [SiswaController::class, 'index'])->name('index');
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('store');
        Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('edit');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('update');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('destroy');
        Route::get('/get-students-by-jurusan', [CourseController::class, 'getStudentsByJurusan'])->name('get-students-by-jurusan');

    });
    
    // Routes for students, teachers and admins
    Route::get('/profile', [SiswaController::class, 'profile'])->name('profile');
    Route::put('/profile', [SiswaController::class, 'updateProfile'])->name('updateProfile');
    Route::resource('mataPelajaran', MataPelajaranController::class);
    Route::resource('spp', SppController::class);
    Route::resource('course', CourseController::class);
});

// Perpustakaan Routes - Split into public and admin routes
Route::prefix('perpustakaan')->name('perpustakaan.')->group(function () {
    // Public routes for viewing books - accessible by all users
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index')->middleware(['auth']);
    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show')->middleware(['auth']);
    Route::get('/buku/{buku}/pdf', [BukuController::class, 'showPdf'])->name('buku.pdf')->middleware(['auth']);
    
    // Student and teacher specific routes
    Route::middleware(['auth', 'role:super_admin,admin_perpus,guru,siswa'])->group(function () {
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/history', [PeminjamanController::class, 'history'])->name('peminjaman.history');
    });
    
    // Admin-only routes
    Route::middleware(['auth', 'role:super_admin,admin_perpus'])->group(function () {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
        Route::resource('peminjaman', PeminjamanController::class)->except(['create', 'store']);
    });
});

// Laboratorium Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,admin_lab,teknisi,kepala_lab,kepala_sekolah,wakasek_akademik'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/kelola-inventaris', [AdminInventarisController::class, 'index'])->name('kelola.inv');
    Route::post('/kelola-inventaris', [AdminInventarisController::class, 'store'])->name('kelola.inv.post');
    Route::get('/kelola-peminjaman', [AdminInventarisController::class, 'pinjam'])->name('kelola.inv.show');
    Route::get('/kelola-peminjaman/status/{id}', [AdminInventarisController::class, 'status'])->name('kelola.inv.status');
    Route::post('/kelola-peminjaman/status/{id}', [AdminInventarisController::class, 'statusUpdate'])->name('kelola.inv.status.update');


    // New routes for Jadwal CRUD
    Route::resource('jadwal', JadwalLaboratoriumController::class);
    
    // New routes for Inventaris CRUD
    Route::resource('inventaris', AdminInventarisController::class);
    
    // New routes for Kategori CRUD
    Route::resource('kategoris', \App\Http\Controllers\Admin\KategoriController::class);
    
    // New routes for Laboratorium CRUD
    Route::resource('labor', LaborCrudController::class);
    
    // New routes for Bahan (Materials) CRUD
    Route::resource('bahan', \App\Http\Controllers\Admin\BahanController::class);
    Route::post('bahan/{id}/tambah-stok', [\App\Http\Controllers\Admin\BahanController::class, 'tambahStok'])->name('bahan.tambah-stok');
    Route::post('bahan/{id}/kurangi-stok', [\App\Http\Controllers\Admin\BahanController::class, 'kurangiStok'])->name('bahan.kurangi-stok');
    
    Route::get('/kelola-laboratorium', [AdminLaboratoriumController::class, 'index'])->name('kelola.lab');
    Route::post('/kelola-laboratorium', [AdminLaboratoriumController::class, 'store'])->name('kelola.lab.post');
    // Kelola Laporan Kerusakan
    Route::get('laporan', [\App\Http\Controllers\Admin\KerusakanController::class, 'index'])->name('kelola.laporan');
    Route::get('laporan/create', [\App\Http\Controllers\Admin\KerusakanController::class, 'create'])->name('kelola.laporan.create');
    Route::post('laporan', [\App\Http\Controllers\Admin\KerusakanController::class, 'store'])->name('kelola.laporan.store');
    Route::put('laporan/{id}', [\App\Http\Controllers\Admin\KerusakanController::class, 'update'])->name('kelola.laporan-update');
    Route::delete('laporan/{id}', [\App\Http\Controllers\Admin\KerusakanController::class, 'destroy'])->name('kelola.laporan.destroy');
    Route::post('laporan/{id}/approve', [\App\Http\Controllers\Admin\KerusakanController::class, 'approve'])->name('kelola.laporan.approve');
    Route::post('laporan/{id}/reject', [\App\Http\Controllers\Admin\KerusakanController::class, 'reject'])->name('kelola.laporan.reject');

    // Peminjaman Alat Routes
    Route::resource('pinjam-alat', \App\Http\Controllers\Admin\PinjamAlatAdminController::class);
    Route::post('pinjam-alat/{id}/approve', [\App\Http\Controllers\Admin\PinjamAlatAdminController::class, 'approve'])->name('pinjam-alat.approve');
    Route::post('pinjam-alat/{id}/reject', [\App\Http\Controllers\Admin\PinjamAlatAdminController::class, 'reject'])->name('pinjam-alat.reject');
    Route::post('pinjam-alat/{id}/return', [\App\Http\Controllers\Admin\PinjamAlatAdminController::class, 'markReturned'])->name('pinjam-alat.return');

    // Peminjaman Ruangan Routes
    Route::resource('pinjam-labor', \App\Http\Controllers\Admin\PinjamLaborAdminController::class);
    Route::put('pinjam-labor/{id}/status', [\App\Http\Controllers\Admin\PinjamLaborAdminController::class, 'updateStatus'])->name('pinjam-labor.update-status');
    
    // Activity Log & Settings
    Route::get('activity-log', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::get('lab-settings', [\App\Http\Controllers\Admin\LabSettingController::class, 'index'])->name('lab-settings.index');
    Route::post('lab-settings', [\App\Http\Controllers\Admin\LabSettingController::class, 'update'])->name('lab-settings.update');

    // Laporan Lab Routes
    Route::get('laporan-lab', [\App\Http\Controllers\Admin\LaporanLabController::class, 'index'])->name('laporan-lab.index');
    Route::get('laporan-lab/inventaris', [\App\Http\Controllers\Admin\LaporanLabController::class, 'inventaris'])->name('laporan-lab.inventaris');
    Route::get('laporan-lab/peminjaman', [\App\Http\Controllers\Admin\LaporanLabController::class, 'peminjaman'])->name('laporan-lab.peminjaman');
    Route::get('laporan-lab/peminjaman-ruangan', [\App\Http\Controllers\Admin\LaporanLabController::class, 'peminjamanRuangan'])->name('laporan-lab.peminjaman-ruangan');
    Route::get('laporan-lab/kerusakan', [\App\Http\Controllers\Admin\LaporanLabController::class, 'kerusakan'])->name('laporan-lab.kerusakan');

    // Peminjaman Eksternal (External Borrowing) Routes
    Route::resource('pinjam-eksternal', \App\Http\Controllers\Admin\PinjamEksternalController::class);
    Route::post('pinjam-eksternal/{id}/approve-kepala-lab', [\App\Http\Controllers\Admin\PinjamEksternalController::class, 'approveKepalaLab'])->name('pinjam-eksternal.approve-kepala-lab');
    Route::post('pinjam-eksternal/{id}/approve-kepala-sekolah', [\App\Http\Controllers\Admin\PinjamEksternalController::class, 'approveKepalaSekolah'])->name('pinjam-eksternal.approve-kepala-sekolah');
    Route::post('pinjam-eksternal/{id}/reject', [\App\Http\Controllers\Admin\PinjamEksternalController::class, 'reject'])->name('pinjam-eksternal.reject');
    Route::post('pinjam-eksternal/{id}/mark-borrowed', [\App\Http\Controllers\Admin\PinjamEksternalController::class, 'markBorrowed'])->name('pinjam-eksternal.mark-borrowed');
    Route::post('pinjam-eksternal/{id}/mark-returned', [\App\Http\Controllers\Admin\PinjamEksternalController::class, 'markReturned'])->name('pinjam-eksternal.mark-returned');

    // Notifications Routes
    Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('notifications/unread-count', [\App\Http\Controllers\Admin\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('notifications/latest', [\App\Http\Controllers\Admin\NotificationController::class, 'getLatest'])->name('notifications.latest');

});

// Magang Routes - Allow students to view and apply
Route::prefix('magang')->name('magang.')->group(function () {
    // Public routes for viewing
    Route::get('/dashboard', [MagangController::class, 'dashboard'])->name('dashboard')->middleware(['auth']);
    
    // Routes for students to apply
    Route::middleware(['auth', 'role:super_admin,admin_magang,siswa'])->group(function () {
        Route::get('/magang/create', [MagangController::class, 'create'])->name('magang.create');
        Route::post('/magang', [MagangController::class, 'store'])->name('magang.store');
        Route::post('/magang/apply', [MagangController::class, 'apply'])->name('apply');
    });
    
    // Admin-only routes
    Route::middleware(['auth', 'role:super_admin,admin_magang'])->group(function () {
        Route::get('/magang', [MagangController::class, 'index'])->name('magang.index');
        Route::get('/magang/{magang}/edit', [MagangController::class, 'edit'])->name('magang.edit');
        Route::put('/magang/{magang}', [MagangController::class, 'update'])->name('magang.update');
        Route::delete('/magang/{magang}', [MagangController::class, 'destroy'])->name('magang.destroy');
        Route::resource('perusahaan', PerusahaanController::class);
    });
});

// Routes untuk pendaftaran Mitra Magang
Route::get('/daftar-mitra-magang', [WakilPerusahaanController::class, 'showRegistrationForm'])->name('magang.wakil_perusahaan.register');
Route::post('/daftar-mitra-magang', [WakilPerusahaanController::class, 'register'])->name('magang.wakil_perusahaan.store');Route::get('/daftar-mitra-magang/success', [WakilPerusahaanController::class, 'showSuccessPage'])->name('magang.wakil_perusahaan.success');

// Routes untuk Admin mengelola pendaftaran Mitra Magang
Route::prefix('admin/magang')->name('admin.magang.')->middleware(['auth', 'role:super_admin,admin_magang'])->group(function () {
    Route::get('/wakil-perusahaan', [AdminWakilPerusahaanController::class, 'index'])->name('wakil_perusahaan.index');
    Route::put('/wakil-perusahaan/{id}/approve', [AdminWakilPerusahaanController::class, 'approve'])->name('wakil_perusahaan.approve');
    Route::put('/wakil-perusahaan/{id}/reject', [AdminWakilPerusahaanController::class, 'reject'])->name('wakil_perusahaan.reject');
});

// Routes untuk Wakil Perusahaan setelah login
Route::prefix('magang/wakil_perusahaan')->name('magang.wakil_perusahaan.')->middleware(['auth', 'role:wakil_perusahaan'])->group(function () {
    Route::get('/dashboard', [WakilPerusahaanDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/openings', [WakilPerusahaanOpeningsController::class, 'index'])->name('openings.index');
    Route::get('/openings/create', [WakilPerusahaanOpeningsController::class, 'create'])->name('openings.create');
    Route::post('/openings', [WakilPerusahaanOpeningsController::class, 'store'])->name('openings.store');
    Route::get('/openings/{id}/edit', [WakilPerusahaanOpeningsController::class, 'edit'])->name('openings.edit');
    Route::put('/openings/{id}', [WakilPerusahaanOpeningsController::class, 'update'])->name('openings.update');
    Route::delete('/openings/{id}', [WakilPerusahaanOpeningsController::class, 'destroy'])->name('openings.destroy');
    Route::get('/openings/{id}/applicants', [WakilPerusahaanOpeningsController::class, 'showApplicants'])->name('openings.applicants');
    
    // Other routes for Wakil Perusahaan
    Route::get('/interns', [WakilPerusahaanInternsController::class, 'index'])->name('interns');
    Route::get('/interns/{id}', [WakilPerusahaanInternsController::class, 'show'])->name('interns.show');
    Route::put('/interns/{id}/approve', [WakilPerusahaanInternsController::class, 'approve'])->name('interns.approve');
    Route::put('/interns/{id}/reject', [WakilPerusahaanInternsController::class, 'reject'])->name('interns.reject');
    Route::get('/profile', [WakilPerusahaanController::class, 'profile'])->name('profile');
    Route::get('/reports', [WakilPerusahaanReportsController::class, 'index'])->name('reports');
    Route::get('/reports/{id}', [WakilPerusahaanReportsController::class, 'show'])->name('reports.show');
    Route::put('/reports/{id}/review', [WakilPerusahaanReportsController::class, 'review'])->name('reports.review');
});

// For the home page laboratory link
Route::get('/laboratorium', function () {
    if (Auth::check() && Auth::user()->role == 'siswa') {
        return redirect()->route('siswa.labor.index');
    }
    // For guests, redirect to login with source parameter
    if (!Auth::check()) {
        return redirect()->route('login', ['from' => 'laboratory']);
    }
    return redirect()->route('lab.dashboard');
})->name('laboratorium.link');

// Redirects for authenticated users
Route::middleware('auth')->group(function () {
    // Logic redirect dashboard lab berdasarkan role
    Route::get('/lab/dashboard', function () {
        $user = Auth::user();
        
        if ($user->role == 'siswa') {
            return redirect()->route('siswa.labor.index');
        }
        
        if ($user->isKepalaLab()) {
            return redirect()->route('admin.kepala-lab.dashboard');
        }
        
        if ($user->isWakasekAkademik()) {
            return redirect()->route('admin.wakasek.dashboard');
        }
        
        if ($user->isKepalaSekolah()) {
            return redirect()->route('admin.kepala-sekolah.dashboard');
        }
        
        return redirect()->route('admin.dashboard');
    })->name('lab.dashboard');
    
    Route::get('/lab/jadwal', function () {
        return redirect()->route('admin.jadwal.index');
    })->name('lab.jadwal');
    
    Route::get('/lab/index', function () {
        return redirect()->route('admin.labor.index');
    })->name('lab.index');
    
    Route::get('/inv/index', function () {
        return redirect()->route('admin.inventaris.index');
    })->name('inv.index');
    
    Route::get('/inv/laporan', function () {
        return redirect()->route('admin.kelola.laporan');
    })->name('inv.laporan');
});

// Admin Routes Group (Consolidated)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Dashboard Role-Specific Routes
    
    // 1. Kepala Laboratorium Routes
    Route::middleware(['can:lab.approve-repair'])->group(function () {
        Route::get('/kepala-lab/dashboard', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'index'])->name('kepala-lab.dashboard');
        Route::get('/kepala-lab/tindak-lanjut', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'equipmentActions'])->name('kepala-lab.equipment-actions');
        Route::put('/kepala-lab/tindak-lanjut/{id}', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'updateEquipmentAction'])->name('kepala-lab.equipment-actions.update');
        Route::get('/kepala-lab/rekomendasi-perbaikan', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'repairRecommendations'])->name('kepala-lab.repair-recommendations');
        Route::post('/kepala-lab/approve-repair/{id}', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'approveRepair'])->name('kepala-lab.approve-repair');
        Route::get('/kepala-lab/rekomendasi-pengadaan', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'procurementRecommendations'])->name('kepala-lab.procurement-recommendations');
        Route::post('/kepala-lab/rekomendasi-pengadaan', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'submitProcurementRecommendation'])->name('kepala-lab.procurement-recommendations.store');
        Route::get('/kepala-lab/rekomendasi-penghapusan', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'disposalRecommendations'])->name('kepala-lab.disposal-recommendations');
        Route::post('/kepala-lab/rekomendasi-penghapusan', [\App\Http\Controllers\Admin\KepalaLabDashboardController::class, 'submitDisposalRecommendation'])->name('kepala-lab.submit-disposal');
    });

    // 2. Wakasek Akademik Routes
    Route::middleware(['can:lab.view-academic-reports'])->group(function () {
        Route::get('/wakasek/dashboard', [\App\Http\Controllers\Admin\WakasekAkademikDashboardController::class, 'index'])->name('wakasek.dashboard');
        Route::get('/wakasek/jadwal', [\App\Http\Controllers\Admin\WakasekAkademikDashboardController::class, 'schedule'])->name('wakasek.schedule');
        Route::get('/wakasek/intensitas', [\App\Http\Controllers\Admin\WakasekAkademikDashboardController::class, 'usageIntensity'])->name('wakasek.usage-intensity');
        Route::get('/wakasek/penggunaan-kelas', [\App\Http\Controllers\Admin\WakasekAkademikDashboardController::class, 'classUsage'])->name('wakasek.class-usage');
        Route::get('/wakasek/laporan-akademik', [\App\Http\Controllers\Admin\WakasekAkademikDashboardController::class, 'academicReport'])->name('wakasek.academic-report');
    });

    // 3. Kepala Sekolah Routes
    Route::middleware(['can:lab.approve-disposal'])->group(function () {
        Route::get('/kepala-sekolah/dashboard', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'index'])->name('kepala-sekolah.dashboard');
        Route::get('/kepala-sekolah/laporan-global', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'globalReport'])->name('kepala-sekolah.global-report');
        Route::get('/kepala-sekolah/persetujuan-penghapusan', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'disposalApprovals'])->name('kepala-sekolah.disposal-approvals');
        Route::put('/kepala-sekolah/persetujuan-penghapusan/{id}/approve', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'approveDisposal'])->name('kepala-sekolah.disposal-approvals.approve');
        Route::put('/kepala-sekolah/persetujuan-penghapusan/{id}/reject', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'rejectDisposal'])->name('kepala-sekolah.disposal-approvals.reject');
        Route::get('/kepala-sekolah/persetujuan-eksternal', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'externalBorrowingApprovals'])->name('kepala-sekolah.external-borrowing-approvals');
        Route::post('/kepala-sekolah/persetujuan-eksternal/{id}/approve', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'approveExternalBorrowing'])->name('kepala-sekolah.approve-external-borrowing');
        Route::post('/kepala-sekolah/persetujuan-eksternal/{id}/reject', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'rejectExternalBorrowing'])->name('kepala-sekolah.reject-external-borrowing');
        Route::get('/kepala-sekolah/laporan-anggaran', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'budgetReport'])->name('kepala-sekolah.budget-report');
        Route::get('/kepala-sekolah/persetujuan-pengadaan', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'procurementApprovals'])->name('kepala-sekolah.procurement-approvals');
        Route::post('/kepala-sekolah/persetujuan-pengadaan/{id}/approve', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'approveProcurement'])->name('kepala-sekolah.approve-procurement');
        Route::post('/kepala-sekolah/persetujuan-pengadaan/{id}/reject', [\App\Http\Controllers\Admin\KepalaSekolahDashboardController::class, 'rejectProcurement'])->name('kepala-sekolah.reject-procurement');
    });
});

// Add public (unauthenticated) routes with different names
Route::middleware('guest')->group(function () {
    Route::get('/laboratorium', [LaboratoriumController::class, 'dashboard'])->name('laboratorium.public');
    // Other public lab routes if needed
});

// Siswa routes for laboratory management
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    // Laboratory routes
    Route::get('/labor', [LaborController::class, 'index'])->name('labor.index');
    Route::get('/labor/{id}', [LaborController::class, 'show'])->name('labor.show');
    
    // Laboratory schedule routes
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalLaboratoriumController::class);
});

    // Inventory routes
    Route::get('/inventaris', [SiswaInventarisController::class, 'index'])->name('inventaris.index');
    Route::get('/inventaris/{id}', [SiswaInventarisController::class, 'show'])->name('inventaris.show');
    
    // Damage report routes
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}', [LaporanController::class, 'show'])->name('laporan.show');

    // Peminjaman Alat Routes
    Route::resource('pinjam-alat', \App\Http\Controllers\Siswa\PinjamAlatController::class)->only(['index', 'create', 'store', 'show']);
});

// Student Report Routes
Route::prefix('magang/siswa')->name('magang.siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::resource('laporan', \App\Http\Controllers\Siswa\MagangLaporanController::class);
});

// Student Dashboard Route
Route::get('/siswa/dashboard', [App\Http\Controllers\Siswa\DashboardController::class, 'index'])
    ->name('siswa.dashboard')
    ->middleware(['auth', 'role:siswa']);

// Guru routes for laboratory borrowing
Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {
    // Peminjaman Alat Routes
    Route::resource('pinjam-alat', \App\Http\Controllers\Guru\PinjamAlatController::class)
        ->only(['index', 'create', 'store', 'show']);
    
    // Peminjaman Ruangan Routes
    Route::resource('pinjam-labor', \App\Http\Controllers\Guru\PinjamLaborController::class)
        ->only(['index', 'create', 'store', 'show']);
    
    // Laporan Kerusakan Routes for Guru
    Route::resource('laporan', \App\Http\Controllers\Guru\LaporanController::class)
        ->only(['index', 'create', 'store', 'show']);
});