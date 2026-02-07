<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'jurusan',
        'tahun_ajaran',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}