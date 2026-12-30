<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_bayar';

    protected $fillable = [
        'id_transaksi',
        'id_pembayaran',
        'jumlah_bayar',
        'tanggal_bayar',
        'referensi_bayar',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiTiket::class, 'id_transaksi', 'id_transaksi');
    }

    public function metode(): BelongsTo
    {
        return $this->belongsTo(MasterMetodePembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}