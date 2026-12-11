<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengaduan>
 */
class PengaduanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pengguna' => Pengguna::factory(),
            'kategori' => fake()->randomElement([
                'Masalah Akun',
                'Masalah Transaksi',
                'Masalah Pengiriman',
                'Barang Tidak Sesuai',
                'Lainnya',
            ]),
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(),
            'status_pengaduan' => 'Menunggu',
        ];
    }
}
