<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranTransaksi extends Model
{
    protected $table = 'pembayaran_transaksi';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_transaksi',
        'midtrans_order_id',
        'snap_token',
        'redirect_url',
        'midtrans_transaction_id',
        'payment_type',
        'status_pembayaran',
        'midtrans_status',
        'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibayar_pada' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
