<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'nama_barang',
        'deskripsi',
        'kondisi',
        'nilai_barang',
        'jumlah',
        'foto_barang',
        'status_barang',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function pengajuanDitawarkan(): HasMany
    {
        return $this->hasMany(PengajuanTukarTambah::class, 'id_barang_ditawarkan', 'id_barang');
    }

    public function pengajuanDiminta(): HasMany
    {
        return $this->hasMany(PengajuanTukarTambah::class, 'id_barang_diminta', 'id_barang');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto_barang === null || $this->foto_barang === '') {
            return 'https://placehold.co/600x600?text=ReWear';
        }

        if (str_starts_with($this->foto_barang, 'http://') || str_starts_with($this->foto_barang, 'https://')) {
            return $this->foto_barang;
        }

        return Storage::disk('public')->url($this->foto_barang);
    }
}
