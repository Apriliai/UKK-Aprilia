<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model Admin
 * 
 * Digunakan untuk autentikasi dan manajemen data admin.
 * Tabel: 'admin'
 */
class Admin extends Authenticatable
{
    use Notifiable;

    // Tabel yang digunakan
    protected $table = 'admin';

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'username',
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
}