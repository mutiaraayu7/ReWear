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
        foreach (['Fashion', 'Elektronik', 'Buku', 'Rumah'] as $namaKategori) {
            Kategori::firstOrCreate(['nama_kategori' => $namaKategori]);
        }
    }
}
