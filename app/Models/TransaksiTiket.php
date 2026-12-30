<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TransaksiTiket extends Model
{
    protected $table = 'transaksi_tiket';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'id_user',
        'id_promo',
        'nama_pelanggan',
        'no_hp_pelanggan',
        'tanggal_transaksi',
        'jenis_booking',
        'tipe_vip',
        'layanan_vip',
        'subtotal_tiket',
        'subtotal_fnb',
        'subtotal',
        'persen_diskon',
        'nominal_diskon',
        'total_bayar',
        'uang_bayar',
        'kembalian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(MasterUser::class, 'id_user', 'id_user');
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(MasterPromo::class, 'id_promo', 'id_promo');
    }

    public function detailTikets(): HasMany
    {
        return $this->hasMany(DetailTiket::class, 'id_transaksi', 'id_transaksi');
    }

    public function detailFnbs(): HasMany
    {
        return $this->hasMany(DetailFnb::class, 'id_transaksi', 'id_transaksi');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_transaksi', 'id_transaksi');
    }
}