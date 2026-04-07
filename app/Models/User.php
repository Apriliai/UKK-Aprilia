<?php

namespace App\Models;

use App\Models\InputAspirasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model User
 * 
 * Digunakan untuk autentikasi umum (user) dan relasi aspirasi.
 * Tabel default: 'users'
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi secara massal
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nis',
    ];

    /**
     * Relasi ke InputAspirasi
     * Satu user bisa punya banyak aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(InputAspirasi::class, 'nis', 'nis');
    }

    /**
     * Kolom yang disembunyikan saat di-serialize
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting kolom
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}