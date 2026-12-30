<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterPromo extends Model
{
    protected $table = 'master_promo';
    protected $primaryKey = 'id_promo';
    protected $fillable = ['kode_promo', 'diskon', 'periode_mulai', 'periode_selesai'];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiTiket::class, 'id_promo', 'id_promo');
    }

    public function isAktif(): bool
    {
        $today = now()->toDateString();
        return $this->periode_mulai->toDateString() <= $today
            && $this->periode_selesai->toDateString() >= $today;
    }
}