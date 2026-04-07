<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model InputAspirasi
 * 
 * Digunakan untuk menyimpan data aspirasi siswa.
 * Tabel: 'input_aspirasi'
 */
class InputAspirasi extends Model
{
    // Tabel yang digunakan
    protected $table = 'input_aspirasi';

    // Primary key
    protected $primaryKey = 'id_pelaporan';

    // Auto increment primary key
    public $incrementing = true;

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'nis',
        'id_kategori',
        'lokasi',
        'ket',
        'foto',
        'status',
        'feedback',
    ];

    /**
     * Relasi ke Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }
}