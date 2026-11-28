<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    // Nama tabel database
    protected $table = 'routes';

    // Primary Key tabel
    protected $primaryKey = 'id_route';

    // Tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_kota_asal',
        'id_kota_tujuan',
        'nama_rute',
        'status_rute',
    ];

    // Relasi: rute memiliki satu kota asal
    public function originCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'id_kota_asal', 'id_city');
    }

    // Relasi: rute memiliki satu kota tujuan
    public function destinationCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'id_kota_tujuan', 'id_city');
    }

    // Relasi: satu rute dapat memiliki banyak jadwal
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'id_route', 'id_route');
    }
}