<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Labor extends Model
{
    use HasFactory;
    
    protected $table = 'labor';

    // Jenis Laboratorium constants
    const JENIS_KOMPUTER = 'komputer';
    const JENIS_KIMIA = 'kimia';
    const JENIS_FISIKA = 'fisika';
    const JENIS_BIOLOGI = 'biologi';
    const JENIS_MULTIMEDIA = 'multimedia';
    const JENIS_BAHASA = 'bahasa';
    const JENIS_LAINNYA = 'lainnya';
    
    protected $fillable = [
        'nama_labor',
        'kode',
        'jenis',
        'penanggung_jawab',
        'teknisi',
        'deskripsi',
        'foto'
    ];
    
    /**
     * Get all jenis options for dropdown
     */
    public static function getJenisOptions(): array
    {
        return [
            self::JENIS_KOMPUTER => 'Laboratorium Komputer',
            self::JENIS_KIMIA => 'Laboratorium Kimia',
            self::JENIS_FISIKA => 'Laboratorium Fisika',
            self::JENIS_BIOLOGI => 'Laboratorium Biologi',
            self::JENIS_MULTIMEDIA => 'Laboratorium Multimedia',
            self::JENIS_BAHASA => 'Laboratorium Bahasa',
            self::JENIS_LAINNYA => 'Lainnya',
        ];
    }

    /**
     * Get jenis label for display
     */
    public function getJenisLabelAttribute(): string
    {
        $options = self::getJenisOptions();
        return $options[$this->jenis] ?? $this->jenis;
    }

    /**
     * Get materials/bahan for this laboratory
     */
    public function bahan()
    {
        return $this->hasMany(Bahan::class, 'labor_id');
    }

    /**
     * Get inventaris/equipment for this laboratory
     */
    public function inventaris()
    {
        return $this->hasMany(Inventaris::class, 'labor_id');
    }

    public function jadwal()
    {
        return $this->hasMany(Laboratorium::class, 'labor', 'kode');
    }

    // Relasi user (ganti nama biar gak nabrak)
    public function penanggungJawabUser()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }

    public function teknisiUser()
    {
        return $this->belongsTo(User::class, 'teknisi');
    }
}

