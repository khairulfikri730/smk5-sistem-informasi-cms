<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'menu',
    ];

    public function getNameAttribute()
    {
        return $this->attributes['nama'];
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function laboratorium()
    {
        return $this->hasMany(Laboratorium::class);
    }
    
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function spp()
    {
        return $this->hasMany(Spp::class);
    }

    public function mata_pelajaran()
    {
        return $this->hasMany(MataPelajaran::class);
    }
}
