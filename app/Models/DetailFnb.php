<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailFnb extends Model
{
    protected $table = 'detail_fnb';
    protected $primaryKey = 'id_detail_fnb';
    protected $fillable = ['id_transaksi', 'id_fnb', 'qty', 'harga_satuan', 'subtotal'];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiTiket::class, 'id_transaksi', 'id_transaksi');
    }

    public function fnb(): BelongsTo
    {
        return $this->belongsTo(MasterFnb::class, 'id_fnb', 'id_fnb');
    }
}