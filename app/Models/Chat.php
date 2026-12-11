<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chat';

    protected $primaryKey = 'id_chat';

    public $timestamps = false;

    protected $fillable = [
        'id_pengajuan',
        'id_barang',
        'id_pengguna_pemulai',
        'tanggal_dibuat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibuat' => 'datetime',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanTukarTambah::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function penggunaPemulai(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna_pemulai', 'id_pengguna');
    }

    public function pesanChat(): HasMany
    {
        return $this->hasMany(PesanChat::class, 'id_chat', 'id_chat');
    }
}
