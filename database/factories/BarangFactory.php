<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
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
            'id_kategori' => Kategori::factory(),
            'nama_barang' => fake()->words(3, true),
            'deskripsi' => fake()->paragraph(),
            'kondisi' => fake()->randomElement(['Baru', 'Sangat Baik', 'Baik']),
            'nilai_barang' => fake()->randomFloat(2, 0, 1000000),
            'jumlah' => 1,
            'foto_barang' => null,
            'status_barang' => 'Tersedia',
        ];
    }
}
