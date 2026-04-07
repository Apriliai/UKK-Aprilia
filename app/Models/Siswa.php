<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model Siswa
 * 
 * Digunakan untuk autentikasi siswa dan relasi aspirasi.
 * Tabel: 'siswa'
 */
class Siswa extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // Tabel yang digunakan
    protected $table = 'siswa';

    // Primary key
    protected $primaryKey = 'nis';

    // Primary key bukan auto increment
    public $incrementing = false;

    // Tipe primary key
    protected $keyType = 'string';

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'nis',
        'kelas',
        'name',
        'email',
        'password',
    ];

    // Kolom yang disembunyikan saat di-serialize
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting kolom, 'password' otomatis di-hash
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relasi ke InputAspirasi
     * Satu siswa bisa punya banyak aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(InputAspirasi::class, 'nis', 'nis');
    }
}