<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Donasi extends Model
{
    use HasFactory;

    protected $table = 'donasi';

    protected $primaryKey = 'id_donasi';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'persentase_donasi',
        'jumlah_donasi',
        'tanggal_donasi',
        'penerima',
        'status_donasi',
        'bukti_donasi',
    ];

    protected function casts(): array
    {
        return [
            'persentase_donasi' => 'decimal:2',
            'jumlah_donasi' => 'decimal:2',
            'tanggal_donasi' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function getBuktiDonasiUrlAttribute(): ?string
    {
        return $this->bukti_donasi
            ? Storage::disk('public')->url($this->bukti_donasi)
            : null;
    }
}
