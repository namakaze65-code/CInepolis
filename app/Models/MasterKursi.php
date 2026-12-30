<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterKursi extends Model
{
    protected $table = 'master_kursi';
    protected $primaryKey = 'id_kursi';
    protected $fillable = ['id_studio', 'baris', 'nomor_kursi'];

    public function studio(): BelongsTo
    {
        return $this->belongsTo(MasterStudio::class, 'id_studio', 'id_studio');
    }

    public function detailTikets(): HasMany
    {
        return $this->hasMany(DetailTiket::class, 'id_kursi', 'id_kursi');
    }
}