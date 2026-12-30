<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterFnb extends Model
{
    protected $table = 'master_fnb';
    protected $primaryKey = 'id_fnb';
    protected $fillable = ['nama_item', 'kategori', 'harga', 'stok', 'deskripsi'];

    public function detailFnbs(): HasMany
    {
        return $this->hasMany(DetailFnb::class, 'id_fnb', 'id_fnb');
    }
}