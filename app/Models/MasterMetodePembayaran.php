<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterMetodePembayaran extends Model
{
    protected $table = 'master_metode_pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['nama_metode'];

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}