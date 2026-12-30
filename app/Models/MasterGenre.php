<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterGenre extends Model
{
    protected $table = 'master_genre';
    protected $primaryKey = 'id_genre';
    protected $fillable = ['nama_genre'];

    public function films(): HasMany
    {
        return $this->hasMany(MasterFilm::class, 'id_genre', 'id_genre');
    }
}