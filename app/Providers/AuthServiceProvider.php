<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Define permissions for Perpustakaan (Library)
        Gate::define('manage-perpustakaan', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_perpus']);
        });
        
        // Define permissions for PPDB
        Gate::define('manage-ppdb', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_ppdb']);
        });
        
        // Define permissions for Sistem Akademik
        Gate::define('manage-sistem-akademik', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_sa']);
        });
        
        // Define permissions for Laboratorium (general)
        Gate::define('manage-laboratorium', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab']);
        });
        
        // Define permissions for Magang
        Gate::define('manage-magang', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_magang']);
        });

        Gate::define('manage-wakil-perusahaan', function (User $user) {
            return $user->role === 'wakil_perusahaan';
        });
        
        // Allow all authenticated users to view resources
        Gate::define('view-any-resource', function (User $user) {
            return true; // All authenticated users can view
        });

        // ========================================
        // LABORATORIUM RBAC PERMISSIONS
        // ========================================
        
        // ----------------------------------------
        // TEKNISI / LABORAN (Operasional)
        // Input peminjaman, jadwal, kerusakan
        // ----------------------------------------
        
        // Create/input permissions - Teknisi only
        Gate::define('lab.input-jadwal', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi']);
        });
        
        Gate::define('lab.input-peminjaman', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi']);
        });
        
        Gate::define('lab.input-kerusakan', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi', 'guru', 'siswa']);
        });
        
        Gate::define('lab.input-inventaris', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi']);
        });
        
        Gate::define('lab.manage-operasional', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi']);
        });
        
        // ----------------------------------------
        // KEPALA LABORATORIUM (Teknis & Aset Lab)
        // Quality control & keputusan teknis labor
        // ----------------------------------------
        
        // View inventori alat dan bahan
        Gate::define('lab.view-inventory', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // View status kondisi alat
        Gate::define('lab.view-equipment-condition', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // Approve/reject perbaikan alat - Kepala Lab
        Gate::define('lab.approve-repair', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab']);
        });
        
        // Recommend disposal/penghapusan aset - Kepala Lab
        Gate::define('lab.recommend-disposal', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab']);
        });
        
        // Recommend procurement/pengadaan alat - Kepala Lab
        Gate::define('lab.recommend-procurement', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab']);
        });
        
        // Approve peminjaman alat tertentu - Kepala Lab
        Gate::define('lab.approve-special-borrowing', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab']);
        });
        
        // Approve peminjaman pihak luar - Kepala Lab (then Kepala Sekolah)
        Gate::define('lab.approve-external-borrowing', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab', 'kepala_sekolah']);
        });
        
        // View all damage reports - Kepala Lab
        Gate::define('lab.view-all-damage-reports', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // Determine follow-up action for equipment
        Gate::define('lab.determine-equipment-action', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab']);
        });
        
        // Manage maintenance schedule
        Gate::define('lab.manage-maintenance', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_lab', 'teknisi']);
        });
        
        // ----------------------------------------
        // WAKIL KEPALA SEKOLAH BIDANG AKADEMIK
        // (Proses Pembelajaran & Praktikum)
        // ----------------------------------------
        
        // View jadwal penggunaan laboratorium
        Gate::define('lab.view-schedule', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik', 'guru', 'siswa'
            ]);
        });
        
        // View intensitas pemakaian labor
        Gate::define('lab.view-usage-intensity', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // View kelas dan guru yang menggunakan lab
        Gate::define('lab.view-class-usage', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // View academic reports for lab
        Gate::define('lab.view-academic-reports', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // ----------------------------------------
        // KEPALA SEKOLAH (Strategis & Kebijakan)
        // Decision maker & penentu arah
        // ----------------------------------------
        
        // View global/summary reports
        Gate::define('lab.view-global-report', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'kepala_sekolah', 'kepala_lab'
            ]);
        });
        
        // Approve disposal/penghapusan aset - Final approval
        Gate::define('lab.approve-disposal', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_sekolah']);
        });
        
        // Approve procurement/pengadaan - Final approval
        Gate::define('lab.approve-procurement', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_sekolah']);
        });
        
        // Approve external borrowing - Final approval
        Gate::define('lab.final-approve-external-borrowing', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_sekolah']);
        });
        
        // View budget-related reports
        Gate::define('lab.view-budget-reports', function (User $user) {
            return in_array($user->role, ['super_admin', 'kepala_sekolah']);
        });
        
        // ----------------------------------------
        // GENERAL LAB ACCESS
        // ----------------------------------------
        
        // Access lab admin dashboard
        Gate::define('lab.access-admin-dashboard', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // View lab notifications
        Gate::define('lab.view-notifications', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
                'kepala_sekolah', 'wakasek_akademik'
            ]);
        });
        
        // View activity logs
        Gate::define('lab.view-activity-logs', function (User $user) {
            return in_array($user->role, [
                'super_admin', 'admin_lab', 'teknisi', 'kepala_lab'
            ]);
        });
        
        // Manage lab settings
        Gate::define('lab.manage-settings', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'kepala_lab']);
        });
        
        // Approve regular borrowing (internal)
        Gate::define('lab.approve-borrowing', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin_lab', 'teknisi', 'kepala_lab']);
        });
    }
}