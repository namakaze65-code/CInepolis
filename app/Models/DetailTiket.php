<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTiket extends Model
{
    protected $table = 'detail_tiket';
    protected $primaryKey = 'id_detail';

    protected $fillable = ['id_transaksi', 'id_jadwal', 'id_kursi', 'harga_tiket'];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiTiket::class, 'id_transaksi', 'id_transaksi');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(MasterJadwalTayang::class, 'id_jadwal', 'id_jadwal');
    }

    public function kursi(): BelongsTo
    {
        return $this->belongsTo(MasterKursi::class, 'id_kursi', 'id_kursi');
    }
}