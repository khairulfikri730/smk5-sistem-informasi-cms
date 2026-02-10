<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    use HasFactory;

    protected $table = 'pengadaans';

    protected $fillable = [
        'nama_barang',
        'spesifikasi',
        'jumlah',
        'estimasi_harga_satuan',
        'estimasi_total_harga',
        'alasan_pengadaan',
        'labor_id',
        'user_id',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected $dates = [
        'approved_at',
        'created_at',
        'updated_at',
    ];

    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_COMPLETED = 'completed';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function labor()
    {
        return $this->belongsTo(Labor::class, 'labor_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Accessors & Mutators
    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status) {
            case self::STATUS_APPROVED:
                return 'bg-success';
            case self::STATUS_PENDING:
                return 'bg-warning text-dark';
            case self::STATUS_REJECTED:
                return 'bg-danger';
            case self::STATUS_COMPLETED:
                return 'bg-primary';
            default:
                return 'bg-secondary';
        }
    }
}
