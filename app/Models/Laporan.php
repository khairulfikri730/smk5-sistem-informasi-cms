<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Notifications\DamageReportNotification;
use Illuminate\Support\Facades\Notification;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakan';

    // Tingkat kerusakan constants
    const TINGKAT_RINGAN = 'ringan';
    const TINGKAT_SEDANG = 'sedang';
    const TINGKAT_BERAT = 'berat';

    // Status constants
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_PROSES = 'Sedang Diperbaiki';
    const STATUS_SELESAI = 'Selesai';
    const STATUS_DITOLAK = 'Ditolak';
    
    // Admin approval status constants
    const ADMIN_STATUS_PENDING = 'pending_review';
    const ADMIN_STATUS_APPROVED = 'approved_by_admin';
    const ADMIN_STATUS_REJECTED = 'rejected_by_admin';

    protected $fillable = [
        'user_id',
        'inventaris_id',
        'labor_id',
        'kelas',
        'nama_pelapor',
        'nama_alat',
        'deskripsi_kerusakan',
        'tingkat_kerusakan',
        'foto',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'tanggal_laporan',
        'status',
        'tanggapan',
        'ditangani_oleh',
        'tanggal_penanganan',
        'notify_to',
        'admin_status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes'
    ];

    protected $dates = [
        'tanggal_laporan',
        'tanggal_penanganan',
        'created_at',
        'updated_at'
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    /**
     * User yang melapor
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Inventaris yang dilaporkan rusak
     */
    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }

    /**
     * Laboratorium lokasi alat
     */
    public function labor()
    {
        return $this->belongsTo(Labor::class);
    }

    /**
     * User yang menangani
     */
    public function handler()
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
    
    /**
     * Admin yang mereview (approve/reject student report)
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Get all tingkat kerusakan options
     */
    public static function getTingkatOptions(): array
    {
        return [
            self::TINGKAT_RINGAN => 'Ringan',
            self::TINGKAT_SEDANG => 'Sedang',
            self::TINGKAT_BERAT => 'Berat',
        ];
    }

    /**
     * Get tingkat kerusakan label
     */
    public function getTingkatLabelAttribute(): string
    {
        $options = self::getTingkatOptions();
        return $options[$this->tingkat_kerusakan] ?? ucfirst($this->tingkat_kerusakan ?? 'ringan');
    }

    /**
     * Get tingkat kerusakan badge class
     */
    public function getTingkatBadgeClassAttribute(): string
    {
        switch ($this->tingkat_kerusakan) {
            case self::TINGKAT_RINGAN:
                return 'bg-warning text-dark';
            case self::TINGKAT_SEDANG:
                return 'bg-orange text-white';
            case self::TINGKAT_BERAT:
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        switch ($this->status) {
            case self::STATUS_MENUNGGU:
                return 'bg-warning text-dark';
            case self::STATUS_PROSES:
                return 'bg-info';
            case self::STATUS_SELESAI:
                return 'bg-success';
            case self::STATUS_DITOLAK:
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    /**
     * Check if this is a severe damage (sedang or berat)
     */
    public function isSevere(): bool
    {
        return in_array($this->tingkat_kerusakan, [self::TINGKAT_SEDANG, self::TINGKAT_BERAT]);
    }

    /**
     * Check if this requires principal notification
     */
    public function requiresPrincipalNotification(): bool
    {
        return in_array($this->tingkat_kerusakan, [self::TINGKAT_SEDANG, self::TINGKAT_BERAT]);
    }

    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope by tingkat kerusakan
     */
    public function scopeByTingkat($query, string $tingkat)
    {
        return $query->where('tingkat_kerusakan', $tingkat);
    }

    /**
     * Scope for pending reports
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    /**
     * Scope for severe damages
     */
    public function scopeSevere($query)
    {
        return $query->whereIn('tingkat_kerusakan', [self::TINGKAT_SEDANG, self::TINGKAT_BERAT]);
    }

    // ========================================
    // NOTIFICATION LOGIC
    // ========================================

    /**
     * Send notifications to appropriate users based on severity
     */
    public function sendNotifications(): void
    {
        // Get recipients
        $recipients = $this->getNotificationRecipients();
        
        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new DamageReportNotification($this));
        }
    }

    /**
     * Get notification recipients based on damage severity and admin approval status
     */
    public function getNotificationRecipients()
    {
        // If student report that hasn't been approved by admin yet, only notify admin/teknisi
        if ($this->admin_status === self::ADMIN_STATUS_PENDING && $this->user && $this->user->isSiswa()) {
            return User::whereIn('role', ['admin_lab', 'teknisi'])->get();
        }
        
        // If rejected by admin, don't send any notifications
        if ($this->admin_status === self::ADMIN_STATUS_REJECTED) {
            return collect([]);
        }
        
        // If approved by admin or report from admin/guru, proceed with normal notification logic
        // If specific recipients are selected, use them
        if ($this->notify_to) {
            $recipientIds = json_decode($this->notify_to, true);
            if (is_array($recipientIds) && !empty($recipientIds)) {
                return User::whereIn('id', $recipientIds)->get();
            }
        }
        
        // Otherwise, use default logic based on severity
        // Always notify kepala lab and wakasek akademik
        $roles = ['kepala_lab', 'wakasek_akademik'];
        
        // Add kepala sekolah for severe damages
        if ($this->requiresPrincipalNotification()) {
            $roles[] = 'kepala_sekolah';
        }
        
        return User::whereIn('role', $roles)->get();
    }

    /**
     * Update inventaris condition based on damage report
     */
    public function updateInventarisCondition(): void
    {
        if (!$this->inventaris_id || !$this->inventaris) {
            return;
        }

        $inventaris = $this->inventaris;
        
        // Map tingkat kerusakan to inventaris kondisi
        $kondisiMap = [
            self::TINGKAT_RINGAN => Inventaris::KONDISI_RUSAK_RINGAN,
            self::TINGKAT_SEDANG => Inventaris::KONDISI_RUSAK_SEDANG,
            self::TINGKAT_BERAT => Inventaris::KONDISI_RUSAK_BERAT,
        ];
        
        $newKondisi = $kondisiMap[$this->tingkat_kerusakan] ?? Inventaris::KONDISI_RUSAK_RINGAN;
        
        $inventaris->kondisi = $newKondisi;
        $inventaris->save();
    }
}