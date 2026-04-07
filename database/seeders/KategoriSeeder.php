<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['ket_kategori' => 'Fasilitas Sekolah'],
            ['ket_kategori' => 'Kebersihan'],
            ['ket_kategori' => 'Keamanan'],
            ['ket_kategori' => 'Kurikulum'],
            ['ket_kategori' => 'Sarana Belajar'],
            ['ket_kategori' => 'Kesehatan'],
            ['ket_kategori' => 'Transportasi'],
            ['ket_kategori' => 'Makanan'],
            ['ket_kategori' => 'Lainnya'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}