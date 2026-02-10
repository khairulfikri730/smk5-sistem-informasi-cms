<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $table = 'bahan';

    protected $fillable = [
        'labor_id',
        'nama_bahan',
        'jumlah',
        'satuan',
        'stok_minimal',
        'keterangan'
    ];

    /**
     * Get the laboratory that owns this material
     */
    public function labor()
    {
        return $this->belongsTo(Labor::class);
    }

    /**
     * Check if stock is low (below minimum threshold)
     */
    public function isStokRendah(): bool
    {
        return $this->jumlah <= $this->stok_minimal;
    }

    /**
     * Check if stock is empty
     */
    public function isStokHabis(): bool
    {
        return $this->jumlah <= 0;
    }

    /**
     * Get status stok label for display
     */
    public function getStatusStokAttribute(): string
    {
        if ($this->isStokHabis()) {
            return 'Habis';
        }
        if ($this->isStokRendah()) {
            return 'Stok Rendah';
        }
        return 'Tersedia';
    }

    /**
     * Get status stok badge class for styling
     */
    public function getStatusStokBadgeClassAttribute(): string
    {
        if ($this->isStokHabis()) {
            return 'bg-danger';
        }
        if ($this->isStokRendah()) {
            return 'bg-warning text-dark';
        }
        return 'bg-success';
    }

    /**
     * Reduce stock after usage
     * 
     * @param int $amount Amount to reduce
     * @return bool Success status
     */
    public function kurangiStok(int $amount): bool
    {
        if ($amount <= 0) {
            return false;
        }
        
        $newJumlah = $this->jumlah - $amount;
        if ($newJumlah < 0) {
            return false;
        }
        
        $this->jumlah = $newJumlah;
        return $this->save();
    }

    /**
     * Add stock (restocking)
     * 
     * @param int $amount Amount to add
     * @return bool Success status
     */
    public function tambahStok(int $amount): bool
    {
        if ($amount <= 0) {
            return false;
        }
        
        $this->jumlah += $amount;
        return $this->save();
    }

    /**
     * Scope for available materials (has stock)
     */
    public function scopeAvailable($query)
    {
        return $query->where('jumlah', '>', 0);
    }

    /**
     * Scope for low stock materials
     */
    public function scopeStokRendah($query)
    {
        return $query->whereColumn('jumlah', '<=', 'stok_minimal')
                     ->where('jumlah', '>', 0);
    }

    /**
     * Scope for empty stock materials
     */
    public function scopeStokHabis($query)
    {
        return $query->where('jumlah', '<=', 0);
    }

    /**
     * Scope by laboratory
     */
    public function scopeByLabor($query, int $laborId)
    {
        return $query->where('labor_id', $laborId);
    }
}
