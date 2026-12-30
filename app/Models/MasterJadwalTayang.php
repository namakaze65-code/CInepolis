<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterJadwalTayang extends Model
{
    protected $table = 'master_jadwal_tayang';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = ['id_film', 'id_studio', 'id_harga', 'tanggal', 'jam_tayang'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(MasterFilm::class, 'id_film', 'id_film');
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(MasterStudio::class, 'id_studio', 'id_studio');
    }

    public function hargaTiket(): BelongsTo
    {
        return $this->belongsTo(MasterHargaTiket::class, 'id_harga', 'id_harga');
    }

    public function detailTikets(): HasMany
    {
        return $this->hasMany(DetailTiket::class, 'id_jadwal', 'id_jadwal');
    }

    /**
     * ID Kursi yang sudah dipesan pada jadwal ini untuk transaksi aktif (Pending / Lunas).
     */
    public function takenKursiIds(): array
    {
        return $this->detailTikets()
            ->whereHas('transaksi', fn ($q) => $q->whereIn('status', ['Pending', 'Lunas']))
            ->pluck('id_kursi')
            ->all();
    }
}