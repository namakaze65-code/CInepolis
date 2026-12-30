<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterStudio extends Model
{
    protected $table = 'master_studio';
    protected $primaryKey = 'id_studio';
    protected $fillable = ['id_bioskop', 'nama_studio', 'kapasitas', 'jenis_studio'];

    public function bioskop(): BelongsTo
    {
        return $this->belongsTo(MasterBioskop::class, 'id_bioskop', 'id_bioskop');
    }

    public function kursis(): HasMany
    {
        return $this->hasMany(MasterKursi::class, 'id_studio', 'id_studio');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(MasterJadwalTayang::class, 'id_studio', 'id_studio');
    }
}