<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MagangSiswa extends Model
{
    use HasFactory;

    protected $table = 'magang_siswa';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'perusahaan_id',
        'opening_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'user_id',
        'catatan',
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function opening()
    {
        return $this->belongsTo(MagangOpening::class, 'opening_id');
    }

    public function wakilPerusahaan()
    {
        return $this->belongsTo(WakilPerusahaan::class, 'perusahaan_id', 'id');
    }
    
    public function laporans()
    {
        return $this->hasMany(MagangLaporan::class, 'magang_siswa_id');
    }
}