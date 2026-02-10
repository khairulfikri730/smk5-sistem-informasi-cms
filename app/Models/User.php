<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'menu',
    ];

    public function getNameAttribute()
    {
        return $this->attributes['nama'];
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ========================================
    // ROLE CHECKING HELPERS
    // ========================================

    /**
     * Check if user is a technician (teknisi/admin_lab)
     */
    public function isTeknisi(): bool
    {
        return in_array($this->role, ['admin_lab', 'teknisi']);
    }

    /**
     * Check if user is head of laboratory
     */
    public function isKepalaLab(): bool
    {
        return $this->role === 'kepala_lab';
    }

    /**
     * Check if user is a teacher
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Check if user is a student
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Check if user is principal
     */
    public function isKepalaSekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    /**
     * Check if user is vice principal for academic
     */
    public function isWakasekAkademik(): bool
    {
        return $this->role === 'wakasek_akademik';
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user can borrow equipment
     * (Students and teachers can borrow)
     */
    public function canBorrowEquipment(): bool
    {
        return in_array($this->role, ['siswa', 'guru']);
    }

    /**
     * Check if user can input borrowing for others
     * (Admin, technician, head of lab can input for others)
     */
    public function canInputForOthers(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_lab', 'teknisi', 'kepala_lab']);
    }

    /**
     * Check if user can borrow laboratory rooms
     * Only teachers can borrow rooms, students cannot
     */
    public function canBorrowRoom(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Check if user can approve borrowings
     */
    public function canApproveBorrowing(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_lab', 'teknisi', 'kepala_lab']);
    }

    /**
     * Check if user has lab admin access
     */
    public function hasLabAdminAccess(): bool
    {
        return in_array($this->role, [
            'super_admin',
            'admin_lab',
            'teknisi',
            'kepala_lab',
            'kepala_sekolah',
            'wakasek_akademik'
        ]);
    }

    /**
     * Check if user is a lab staff (can manage lab)
     */
    public function isLabStaff(): bool
    {
        return in_array($this->role, ['admin_lab', 'teknisi', 'kepala_lab']);
    }

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function laboratorium()
    {
        return $this->hasMany(Laboratorium::class);
    }
    
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function spp()
    {
        return $this->hasMany(Spp::class);
    }

    public function mata_pelajaran()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    /**
     * Borrowings made by this user
     */
    public function pinjamInventaris()
    {
        return $this->hasMany(PinjamInventaris::class);
    }

    /**
     * Borrowings input by this user for others (as admin)
     */
    public function pinjamInventarisCreated()
    {
        return $this->hasMany(PinjamInventaris::class, 'created_by');
    }

    /**
     * Activity logs by this user
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Get role display name
     */
    public function getRoleLabelAttribute(): string
    {
        $labels = [
            'admin' => 'Admin',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            'super_admin' => 'Super Admin',
            'admin_ppdb' => 'Admin PPDB',
            'admin_sa' => 'Admin Sistem Akademik',
            'admin_perpus' => 'Admin Perpustakaan',
            'admin_lab' => 'Admin Laboratorium',
            'admin_magang' => 'Admin Magang',
            'wakil_perusahaan' => 'Wakil Perusahaan',
            'teknisi' => 'Teknisi/Laboran',
            'kepala_lab' => 'Kepala Laboratorium',
            'kepala_sekolah' => 'Kepala Sekolah',
            'wakasek_akademik' => 'Wakasek Akademik'
        ];

        return $labels[$this->role] ?? $this->role;
    }

    /**
     * Get active borrowings count
     */
    public function getActiveBorrowingsCountAttribute(): int
    {
        return $this->pinjamInventaris()
            ->where('status', PinjamInventaris::STATUS_DISETUJUI)
            ->whereNull('returned_at')
            ->count();
    }

    // ========================================
    // LABORATORIUM RBAC HELPER METHODS
    // ========================================

    /**
     * Get user's lab role type for dashboard routing
     * Returns: 'operasional', 'kepala_lab', 'wakasek', 'kepala_sekolah', or null
     */
    public function getLabRoleType(): ?string
    {
        if (in_array($this->role, ['super_admin', 'admin_lab', 'teknisi'])) {
            return 'operasional';
        }
        if ($this->role === 'kepala_lab') {
            return 'kepala_lab';
        }
        if ($this->role === 'wakasek_akademik') {
            return 'wakasek';
        }
        if ($this->role === 'kepala_sekolah') {
            return 'kepala_sekolah';
        }
        return null;
    }

    /**
     * Check if user can input operational data (jadwal, peminjaman, kerusakan)
     */
    public function canInputOperasional(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_lab', 'teknisi']);
    }

    /**
     * Check if user can approve repairs
     */
    public function canApproveRepair(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_lab']);
    }

    /**
     * Check if user can recommend disposal
     */
    public function canRecommendDisposal(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_lab']);
    }

    /**
     * Check if user can approve disposal (final)
     */
    public function canApproveDisposal(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_sekolah']);
    }

    /**
     * Check if user can recommend procurement
     */
    public function canRecommendProcurement(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_lab']);
    }

    /**
     * Check if user can approve procurement (final)
     */
    public function canApproveProcurement(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_sekolah']);
    }

    /**
     * Check if user can approve external borrowing (step 1 - Kepala Lab)
     */
    public function canApproveExternalBorrowingStep1(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_lab']);
    }

    /**
     * Check if user can approve external borrowing (step 2 - Kepala Sekolah)
     */
    public function canApproveExternalBorrowingStep2(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_sekolah']);
    }

    /**
     * Check if user can view global lab reports
     */
    public function canViewGlobalLabReports(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_sekolah', 'kepala_lab']);
    }

    /**
     * Check if user can view academic lab reports
     */
    public function canViewAcademicLabReports(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_sekolah', 'wakasek_akademik']);
    }

    /**
     * Check if user can view lab schedule
     */
    public function canViewLabSchedule(): bool
    {
        return in_array($this->role, [
            'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
            'kepala_sekolah', 'wakasek_akademik', 'guru', 'siswa'
        ]);
    }

    /**
     * Check if user can view lab usage intensity
     */
    public function canViewLabUsageIntensity(): bool
    {
        return in_array($this->role, [
            'super_admin', 'admin_lab', 'teknisi', 'kepala_lab',
            'kepala_sekolah', 'wakasek_akademik'
        ]);
    }

    /**
     * Check if user can manage lab settings
     */
    public function canManageLabSettings(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_lab', 'kepala_lab']);
    }

    /**
     * Check if user can determine equipment action (repair/maintain/dispose)
     */
    public function canDetermineEquipmentAction(): bool
    {
        return in_array($this->role, ['super_admin', 'kepala_lab']);
    }

    /**
     * Get lab menu items based on role
     */
    public function getLabMenuItems(): array
    {
        $menus = [];
        
        // Common menu for all lab roles
        $menus['dashboard'] = true;
        
        // Operasional menus (Teknisi)
        if ($this->canInputOperasional()) {
            $menus['jadwal'] = ['view', 'create', 'edit', 'delete'];
            $menus['inventaris'] = ['view', 'create', 'edit', 'delete'];
            $menus['peminjaman'] = ['view', 'create', 'approve'];
            $menus['kerusakan'] = ['view', 'create', 'handle'];
            $menus['bahan'] = ['view', 'create', 'edit', 'delete'];
        }
        
        // Kepala Lab menus
        if ($this->isKepalaLab() || $this->isSuperAdmin()) {
            $menus['inventaris'] = $menus['inventaris'] ?? ['view'];
            $menus['peminjaman'] = $menus['peminjaman'] ?? ['view'];
            $menus['kerusakan'] = $menus['kerusakan'] ?? ['view'];
            $menus['peminjaman_eksternal'] = ['view', 'approve_step1'];
            $menus['perbaikan'] = ['view', 'approve', 'recommend'];
            $menus['pengadaan'] = ['recommend'];
            $menus['penghapusan'] = ['recommend'];
            $menus['laporan'] = ['view'];
            $menus['settings'] = ['view', 'edit'];
        }
        
        // Wakasek Akademik menus
        if ($this->isWakasekAkademik() || $this->isSuperAdmin()) {
            $menus['jadwal'] = $menus['jadwal'] ?? ['view'];
            $menus['penggunaan_lab'] = ['view'];
            $menus['laporan_akademik'] = ['view'];
        }
        
        // Kepala Sekolah menus
        if ($this->isKepalaSekolah() || $this->isSuperAdmin()) {
            $menus['laporan_global'] = ['view'];
            $menus['penghapusan'] = $menus['penghapusan'] ?? [];
            $menus['penghapusan'][] = 'approve';
            $menus['pengadaan'] = $menus['pengadaan'] ?? [];
            $menus['pengadaan'][] = 'approve';
            $menus['peminjaman_eksternal'] = $menus['peminjaman_eksternal'] ?? ['view'];
            $menus['peminjaman_eksternal'][] = 'approve_step2';
        }
        
        return $menus;
    }
}

