<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $primaryKey = 'id_pengiriman';

    protected $fillable = [
        'id_transaksi',
        'arah_pengiriman',
        'reference_id',
        'biteship_order_id',
        'tracking_id',
        'waybill_id',
        'courier_company',
        'courier_type',
        'origin_collection_method',
        'berat_gram',
        'nilai_barang',
        'biaya_pengiriman',
        'harga_aktual',
        'nama_barang',
        'deskripsi_barang',
        'origin_contact_name',
        'origin_contact_phone',
        'origin_address',
        'origin_postal_code',
        'destination_contact_name',
        'destination_contact_phone',
        'destination_address',
        'destination_postal_code',
        'status_pengiriman',
        'biteship_status',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
