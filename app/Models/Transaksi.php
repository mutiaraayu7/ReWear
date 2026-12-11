<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    public $timestamps = false;

    protected $fillable = [
        'id_pengajuan',
        'alamat_pengiriman',
        'uang_tambahan',
        'biaya_pengiriman',
        'biaya_proteksi',
        'persentase_donasi',
        'jumlah_donasi',
        'total_bayar',
        'tanggal_selesai',
        'status_transaksi',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'uang_tambahan' => 'decimal:2',
            'biaya_pengiriman' => 'decimal:2',
            'biaya_proteksi' => 'decimal:2',
            'persentase_donasi' => 'decimal:2',
            'jumlah_donasi' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanTukarTambah::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function donasi(): HasOne
    {
        return $this->hasOne(Donasi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pengiriman(): HasMany
    {
        return $this->hasMany(Pengiriman::class, 'id_transaksi', 'id_transaksi');
    }
}
