<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Kategori
 * 
 * Digunakan untuk menyimpan data kategori aspirasi.
 * Tabel: 'kategori'
 */
class Kategori extends Model
{
    // Tabel yang digunakan
    protected $table = 'kategori';

    // Primary key
    protected $primaryKey = 'id_kategori';

    // Kolom yang bisa diisi secara massal
    protected $fillable = ['ket_kategori'];
}