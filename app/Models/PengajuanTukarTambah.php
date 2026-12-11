<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanTukarTambah extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_tukar_tambah';

    protected $primaryKey = 'id_pengajuan';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_barang_ditawarkan',
        'id_barang_diminta',
        'uang_tambahan',
        'tanggal_pengajuan',
        'status_pengajuan',
    ];

    protected function casts(): array
    {
        return [
            'uang_tambahan' => 'decimal:2',
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function barangDitawarkan(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang_ditawarkan', 'id_barang');
    }

    public function barangDiminta(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang_diminta', 'id_barang');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function chat(): HasOne
    {
        return $this->hasOne(Chat::class, 'id_pengajuan', 'id_pengajuan');
    }
}
