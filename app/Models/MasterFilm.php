<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterFilm extends Model
{
    protected $table = 'master_film';
    protected $primaryKey = 'id_film';
    protected $fillable = ['id_genre', 'judul_film', 'durasi', 'rating_usia', 'sinopsis', 'poster'];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(MasterGenre::class, 'id_genre', 'id_genre');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(MasterJadwalTayang::class, 'id_film', 'id_film');
    }

    public function posterSrc(): ?string
    {
        if (! $this->poster) {
            return null;
        }
        if (
            str_starts_with($this->poster, 'http://') ||
            str_starts_with($this->poster, 'https://') ||
            str_starts_with($this->poster, 'data:image/')
        ) {
            return $this->poster;
        }
        return asset('storage/' . $this->poster);
    }
}