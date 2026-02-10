<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Notifications\ExternalBorrowingNotification;
use Illuminate\Support\Facades\Notification;

class PinjamEksternal extends Model
{
    use HasFactory;

    protected $table = 'pinjam_eksternal';

    // Status constants
    const STATUS_MENUNGGU_KEPALA_LAB = 'menunggu_kepala_lab';
    const STATUS_MENUNGGU_KEPALA_SEKOLAH = 'menunggu_kepala_sekolah';
    const STATUS_DISETUJUI = 'disetujui';
    const STATUS_DITOLAK = 'ditolak';
    const STATUS_DIPINJAM = 'dipinjam';
    const STATUS_DIKEMBALIKAN = 'dikembalikan';

    // Kondisi kembali constants
    const KONDISI_BAIK = 'baik';
    const KONDISI_RUSAK_RINGAN = 'rusak_ringan';
    const KONDISI_RUSAK_SEDANG = 'rusak_sedang';
    const KONDISI_RUSAK_BERAT = 'rusak_berat';
    const KONDISI_HILANG = 'hilang';

    protected $fillable = [
        'inventaris_id',
        'laboratorium_id',
        'jumlah',
        'nama_peminjam',
        'instansi',
        'no_hp',
        'email',
        'alamat',
        'no_identitas',
        'foto_identitas',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tujuan',
        'status',
        'approved_by_kepala_lab',
        'approved_at_kepala_lab',
        'approved_by_kepala_sekolah',
        'approved_at_kepala_sekolah',
        'alasan_penolakan',
        'tanggal_kembali_aktual',
        'kondisi_kembali',
        'catatan_kerusakan',
        'nilai_ganti_rugi',
        'ganti_rugi_lunas',
        'created_by'
    ];

    protected $dates = [
        'tanggal_pinjam',
        'tanggal_kembali',
        'approved_at_kepala_lab',
        'approved_at_kepala_sekolah',
        'tanggal_kembali_aktual',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'nilai_ganti_rugi' => 'decimal:2',
        'ganti_rugi_lunas' => 'boolean'
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    /**
     * Inventaris yang dipinjam
     */
    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }

    /**
     * Laboratorium tempat inventaris berada
     */
    public function laboratorium()
    {
        return $this->belongsTo(Labor::class, 'laboratorium_id');
    }

    /**
     * Admin yang mencatat peminjaman
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kepala Lab yang approve
     */
    public function approverKepalaLab()
    {
        return $this->belongsTo(User::class, 'approved_by_kepala_lab');
    }

    /**
     * Kepala Sekolah yang approve
     */
    public function approverKepalaSekolah()
    {
        return $this->belongsTo(User::class, 'approved_by_kepala_sekolah');
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Get all status options
     */
    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU_KEPALA_LAB => 'Menunggu Persetujuan Kepala Lab',
            self::STATUS_MENUNGGU_KEPALA_SEKOLAH => 'Menunggu Persetujuan Kepala Sekolah',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DIPINJAM => 'Sedang Dipinjam',
            self::STATUS_DIKEMBALIKAN => 'Dikembalikan',
        ];
    }

    /**
     * Get all kondisi kembali options
     */
    public static function getKondisiKembaliOptions(): array
    {
        return [
            self::KONDISI_BAIK => 'Baik',
            self::KONDISI_RUSAK_RINGAN => 'Rusak Ringan',
            self::KONDISI_RUSAK_SEDANG => 'Rusak Sedang',
            self::KONDISI_RUSAK_BERAT => 'Rusak Berat',
            self::KONDISI_HILANG => 'Hilang',
        ];
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        $options = self::getStatusOptions();
        return $options[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        switch ($this->status) {
            case self::STATUS_MENUNGGU_KEPALA_LAB:
            case self::STATUS_MENUNGGU_KEPALA_SEKOLAH:
                return 'bg-warning text-dark';
            case self::STATUS_DISETUJUI:
                return 'bg-success';
            case self::STATUS_DITOLAK:
                return 'bg-danger';
            case self::STATUS_DIPINJAM:
                return 'bg-info';
            case self::STATUS_DIKEMBALIKAN:
                return 'bg-secondary';
            default:
                return 'bg-secondary';
        }
    }

    /**
     * Get kondisi kembali label
     */
    public function getKondisiKembaliLabelAttribute(): string
    {
        $options = self::getKondisiKembaliOptions();
        return $options[$this->kondisi_kembali] ?? '-';
    }

    /**
     * Check if borrowing has damage or loss
     */
    public function hasDamageOrLoss(): bool
    {
        return in_array($this->kondisi_kembali, [
            self::KONDISI_RUSAK_RINGAN,
            self::KONDISI_RUSAK_SEDANG,
            self::KONDISI_RUSAK_BERAT,
            self::KONDISI_HILANG
        ]);
    }

    // ========================================
    // WORKFLOW METHODS
    // ========================================

    /**
     * Can be approved by kepala lab
     */
    public function canBeApprovedByKepalaLab(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_KEPALA_LAB;
    }

    /**
     * Can be approved by kepala sekolah
     */
    public function canBeApprovedByKepalaSekolah(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_KEPALA_SEKOLAH;
    }

    /**
     * Can be rejected
     */
    public function canBeRejected(): bool
    {
        return in_array($this->status, [
            self::STATUS_MENUNGGU_KEPALA_LAB,
            self::STATUS_MENUNGGU_KEPALA_SEKOLAH
        ]);
    }

    /**
     * Can be marked as borrowed
     */
    public function canBeBorrowed(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    /**
     * Can be returned
     */
    public function canBeReturned(): bool
    {
        return $this->status === self::STATUS_DIPINJAM;
    }

    /**
     * Approve by kepala lab
     */
    public function approveByKepalaLab(User $user): bool
    {
        if (!$this->canBeApprovedByKepalaLab()) {
            return false;
        }

        $this->approved_by_kepala_lab = $user->id;
        $this->approved_at_kepala_lab = now();
        $this->status = self::STATUS_MENUNGGU_KEPALA_SEKOLAH;
        $this->save();

        // Notify kepala sekolah
        $this->notifyKepalaSekolah('approval_needed');

        return true;
    }

    /**
     * Approve by kepala sekolah
     */
    public function approveByKepalaSekolah(User $user): bool
    {
        if (!$this->canBeApprovedByKepalaSekolah()) {
            return false;
        }

        $this->approved_by_kepala_sekolah = $user->id;
        $this->approved_at_kepala_sekolah = now();
        $this->status = self::STATUS_DISETUJUI;
        $this->save();

        return true;
    }

    /**
     * Reject borrowing
     */
    public function reject(User $user, string $reason): bool
    {
        if (!$this->canBeRejected()) {
            return false;
        }

        $this->status = self::STATUS_DITOLAK;
        $this->alasan_penolakan = $reason;
        $this->save();

        return true;
    }

    /**
     * Mark as borrowed
     */
    public function markAsBorrowed(): bool
    {
        if (!$this->canBeBorrowed()) {
            return false;
        }

        $this->status = self::STATUS_DIPINJAM;
        $this->save();

        return true;
    }

    /**
     * Mark as returned
     */
    public function markAsReturned(string $kondisi, ?string $catatan = null, ?float $gantiRugi = null): bool
    {
        if (!$this->canBeReturned()) {
            return false;
        }

        $this->status = self::STATUS_DIKEMBALIKAN;
        $this->tanggal_kembali_aktual = now();
        $this->kondisi_kembali = $kondisi;
        $this->catatan_kerusakan = $catatan;
        $this->nilai_ganti_rugi = $gantiRugi;
        $this->save();

        // Update inventaris kondisi if damaged
        if ($this->hasDamageOrLoss()) {
            $this->updateInventarisCondition();
        }

        return true;
    }

    /**
     * Update inventaris condition
     */
    protected function updateInventarisCondition(): void
    {
        if (!$this->inventaris) {
            return;
        }

        $kondisiMap = [
            self::KONDISI_RUSAK_RINGAN => Inventaris::KONDISI_RUSAK_RINGAN,
            self::KONDISI_RUSAK_SEDANG => Inventaris::KONDISI_RUSAK_SEDANG,
            self::KONDISI_RUSAK_BERAT => Inventaris::KONDISI_RUSAK_BERAT,
        ];

        if (isset($kondisiMap[$this->kondisi_kembali])) {
            $this->inventaris->kondisi = $kondisiMap[$this->kondisi_kembali];
            $this->inventaris->save();
        }
    }

    /**
     * Notify kepala sekolah
     */
    protected function notifyKepalaSekolah(string $type): void
    {
        $kepalaSekolah = User::where('role', 'kepala_sekolah')->get();
        
        if ($kepalaSekolah->isNotEmpty()) {
            Notification::send($kepalaSekolah, new ExternalBorrowingNotification($this, $type));
        }
    }

    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope pending approvals
     */
    public function scopePendingApproval($query)
    {
        return $query->whereIn('status', [
            self::STATUS_MENUNGGU_KEPALA_LAB,
            self::STATUS_MENUNGGU_KEPALA_SEKOLAH
        ]);
    }

    /**
     * Scope active borrowings
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_DIPINJAM);
    }

    /**
     * Scope for kepala lab to approve
     */
    public function scopeForKepalaLabApproval($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU_KEPALA_LAB);
    }

    /**
     * Scope for kepala sekolah to approve
     */
    public function scopeForKepalaSekolahApproval($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU_KEPALA_SEKOLAH);
    }
}
