<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterHargaTiket extends Model
{
    protected $table = 'master_harga_tiket';
    protected $primaryKey = 'id_harga';
    protected $fillable = ['jenis_hari', 'jenis_studio', 'harga'];

    public function jadwals(): HasMany
    {
        return $this->hasMany(MasterJadwalTayang::class, 'id_harga', 'id_harga');
    }
}