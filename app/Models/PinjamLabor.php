<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinjamLabor extends Model
{
    use HasFactory;

    protected $table = 'pinjam_labor'; // Pastikan nama tabel benar
    
    protected $fillable = [
        'nama', 
        'email',
        'no_hp',
        'user_id',
        'labor_id',
        'laboratorium_id', 
        'keperluan',
        'tanggal', 
        'waktu',
        'status',
        'catatan_admin'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function laboratorium()
    {
        return $this->belongsTo(Laboratorium::class, 'laboratorium_id');
    }

    public function labor()
    {
        return $this->belongsTo(Labor::class, 'labor_id');
    }

    // Status Constants
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_DISETUJUI = 'Disetujui';
    const STATUS_DITOLAK = 'Ditolak';
    const STATUS_SELESAI = 'Selesai';
}
