<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        if (! app()->environment('local', 'testing')) {
            return;
        }

        Pengguna::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'nama' => 'Test User',
                'password' => 'password',
                'role' => 'pengguna',
                'status' => 'Aktif',
            ],
        );

        Pengguna::updateOrCreate(
            ['email' => 'admin@rewear.local'],
            [
                'nama' => 'Administrator',
                'password' => 'password',
                'role' => 'admin',
                'status' => 'Aktif',
            ],
        );
    }
}
