<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
        'kode_pos',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(PengajuanTukarTambah::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanChat(): HasMany
    {
        return $this->hasMany(PesanChat::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_pengguna', 'id_pengguna');
    }
}
