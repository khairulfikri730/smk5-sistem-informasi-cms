<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinjamInventaris extends Model
{
    use HasFactory;

    protected $table = 'pinjam_inventaris';

    // Status constants
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_DISETUJUI = 'Disetujui';
    const STATUS_DITOLAK = 'Ditolak';
    const STATUS_DIKEMBALIKAN = 'Dikembalikan';

    // Lokasi penggunaan constants
    const LOKASI_DALAM_LAB = 'dalam_lab';
    const LOKASI_DIBAWA_PULANG = 'dibawa_pulang';

    protected $fillable = [
        // New fields with relationships
        'user_id',
        'inventaris_id',
        'created_by',
        'jumlah',
        'tanggal_peminjaman',
        'tanggal_kembali',
        'tujuan',
        'status',
        'lokasi_penggunaan',
        'catatan_admin',
        'approved_at',
        'returned_at',
        // Legacy fields (for backward compatibility)
        'nama',
        'email',
        'no_hp',
        'kelas',
        'inventaris'
    ];

    protected $dates = [
        'tanggal_peminjaman',
        'tanggal_kembali',
        'approved_at',
        'returned_at',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'returned_at' => 'datetime'
    ];

    /**
     * User yang meminjam
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Alat inventaris yang dipinjam
     */
    public function inventarisItem()
    {
        return $this->belongsTo(Inventaris::class, 'inventaris_id');
    }

    /**
     * Admin/teknisi yang menginputkan (jika dibantu)
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if borrowing was input by admin for another user
     */
    public function isInputByAdmin(): bool
    {
        return $this->created_by !== null && $this->created_by !== $this->user_id;
    }

    /**
     * Get display name for the borrower
     */
    public function getBorrowerNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->nama;
        }
        return $this->nama ?? 'Unknown';
    }

    /**
     * Get display name for the item
     */
    public function getItemNameAttribute(): string
    {
        if ($this->inventarisItem) {
            return $this->inventarisItem->nama_inventaris;
        }
        return $this->inventaris ?? 'Unknown';
    }

    /**
     * Scope for pending borrowings
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    /**
     * Scope for approved borrowings
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_DISETUJUI);
    }

    /**
     * Scope for rejected borrowings
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_DITOLAK);
    }

    /**
     * Scope for returned borrowings
     */
    public function scopeReturned($query)
    {
        return $query->where('status', self::STATUS_DIKEMBALIKAN);
    }

    /**
     * Scope for active borrowings (approved but not returned)
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_DISETUJUI)
                     ->whereNull('returned_at');
    }

    /**
     * Scope for borrowings by a specific user
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get status label with color class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        switch ($this->status) {
            case self::STATUS_MENUNGGU:
                return 'badge-warning';
            case self::STATUS_DISETUJUI:
                return 'badge-success';
            case self::STATUS_DITOLAK:
                return 'badge-danger';
            case self::STATUS_DIKEMBALIKAN:
                return 'badge-info';
            default:
                return 'badge-secondary';
        }
    }

    /**
     * Get lokasi penggunaan label
     */
    public function getLokasiLabelAttribute(): string
    {
        switch ($this->lokasi_penggunaan) {
            case self::LOKASI_DALAM_LAB:
                return 'Di dalam Lab';
            case self::LOKASI_DIBAWA_PULANG:
                return 'Dibawa Pulang';
            default:
                return '-';
        }
    }

    /**
     * Check if borrowing can be approved
     */
    public function canBeApproved(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Check if borrowing can be rejected
     */
    public function canBeRejected(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Check if borrowing can be marked as returned
     */
    public function canBeReturned(): bool
    {
        return $this->status === self::STATUS_DISETUJUI && $this->returned_at === null;
    }

    /**
     * Approve the borrowing
     */
    public function approve(): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        $this->status = self::STATUS_DISETUJUI;
        $this->approved_at = now();
        return $this->save();
    }

    /**
     * Reject the borrowing
     */
    public function reject(?string $reason = null): bool
    {
        if (!$this->canBeRejected()) {
            return false;
        }

        $this->status = self::STATUS_DITOLAK;
        if ($reason) {
            $this->catatan_admin = $reason;
        }
        return $this->save();
    }

    /**
     * Mark as returned
     */
    public function markAsReturned(): bool
    {
        if (!$this->canBeReturned()) {
            return false;
        }

        $this->status = self::STATUS_DIKEMBALIKAN;
        $this->returned_at = now();
        return $this->save();
    }
}
