<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterBioskop extends Model
{
    protected $table = 'master_bioskop';
    protected $primaryKey = 'id_bioskop';
    protected $fillable = ['nama_bioskop', 'alamat', 'kota'];

    public function studios(): HasMany
    {
        return $this->hasMany(MasterStudio::class, 'id_bioskop', 'id_bioskop');
    }
}