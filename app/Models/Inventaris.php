<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    // Kondisi constants for 5-tier equipment condition status
    const KONDISI_BAIK_SEKALI = 'baik_sekali';
    const KONDISI_BAIK = 'baik';
    const KONDISI_RUSAK_RINGAN = 'rusak_ringan';
    const KONDISI_RUSAK_SEDANG = 'rusak_sedang';
    const KONDISI_RUSAK_BERAT = 'rusak_berat';

    protected $fillable = [
        'nama_inventaris',
        'labor_id',
        'kategori',
        'jumlah',
        'kondisi',
        'lokasi',
        'tanggal_pengadaan',
        'deskripsi',
        'gambar',
        'status',
        'disposal_status',
        'disposal_recommended_at',
        'disposal_recommended_by',
        'disposal_reason',
        'disposal_approved_at',
        'disposal_approved_by',
        'disposal_approval_notes',
        'tindak_lanjut',
        'catatan_kepala_lab',
        'tindak_lanjut_at',
        'tindak_lanjut_by',
    ];

    // Define custom date fields if needed
    protected $dates = [
        'tanggal_pengadaan',
        'created_at',
        'updated_at'
    ];

    /**
     * Get all kondisi options for dropdown
     */
    public static function getKondisiOptions(): array
    {
        return [
            self::KONDISI_BAIK_SEKALI => 'Baik Sekali',
            self::KONDISI_BAIK => 'Baik',
            self::KONDISI_RUSAK_RINGAN => 'Rusak Ringan (Perlu Perbaikan)',
            self::KONDISI_RUSAK_SEDANG => 'Rusak Sedang',
            self::KONDISI_RUSAK_BERAT => 'Rusak Berat (Penghapusan Aset)',
        ];
    }

    /**
     * Get kondisi label for display
     */
    public function getKondisiLabelAttribute(): string
    {
        $options = self::getKondisiOptions();
        return $options[$this->kondisi] ?? ucfirst(str_replace('_', ' ', $this->kondisi));
    }

    /**
     * Get kondisi badge class for styling
     */
    public function getKondisiBadgeClassAttribute(): string
    {
        switch ($this->kondisi) {
            case self::KONDISI_BAIK_SEKALI:
                return 'bg-success';
            case self::KONDISI_BAIK:
                return 'bg-primary';
            case self::KONDISI_RUSAK_RINGAN:
                return 'bg-warning text-dark';
            case self::KONDISI_RUSAK_SEDANG:
                return 'bg-orange';
            case self::KONDISI_RUSAK_BERAT:
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    /**
     * Check if equipment needs repair
     */
    public function needsRepair(): bool
    {
        return in_array($this->kondisi, [
            self::KONDISI_RUSAK_RINGAN,
            self::KONDISI_RUSAK_SEDANG,
        ]);
    }

    /**
     * Check if equipment should be disposed
     */
    public function shouldDispose(): bool
    {
        return $this->kondisi === self::KONDISI_RUSAK_BERAT;
    }

    /**
     * Check if equipment is in good condition
     */
    public function isGoodCondition(): bool
    {
        return in_array($this->kondisi, [
            self::KONDISI_BAIK_SEKALI,
            self::KONDISI_BAIK,
        ]);
    }

    /**
     * Scope to filter by kondisi
     */
    public function scopeByKondisi($query, string $kondisi)
    {
        return $query->where('kondisi', $kondisi);
    }

    /**
     * Scope to get items needing repair
     */
    public function scopeNeedsRepair($query)
    {
        return $query->whereIn('kondisi', [
            self::KONDISI_RUSAK_RINGAN,
            self::KONDISI_RUSAK_SEDANG,
        ]);
    }

    /**
     * Scope to get items in good condition
     */
    public function scopeGoodCondition($query)
    {
        return $query->whereIn('kondisi', [
            self::KONDISI_BAIK_SEKALI,
            self::KONDISI_BAIK,
        ]);
    }

    /**
     * Scope to get items for disposal
     */
    public function scopeForDisposal($query)
    {
        return $query->where('kondisi', self::KONDISI_RUSAK_BERAT);
    }

    public function disposalRecommendedBy()
    {
        return $this->belongsTo(User::class, 'disposal_recommended_by');
    }

    public function disposalApprovedBy()
    {
        return $this->belongsTo(User::class, 'disposal_approved_by');
    }

    public function labor()
    {
        return $this->belongsTo(Labor::class, 'labor_id');
    }
}