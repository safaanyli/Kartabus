<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    // Nama tabel database
    protected $table = 'cities';

    // Primary Key tabel
    protected $primaryKey = 'id_city';

    // Tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kota',
        'jenis_wilayah',
        'provinsi',
    ];

    // Relasi: kota sebagai kota asal pada banyak rute
    public function originRoutes(): HasMany
    {
        return $this->hasMany(Route::class, 'id_kota_asal', 'id_city');
    }

    // Relasi: kota sebagai kota tujuan pada banyak rute
    public function destinationRoutes(): HasMany
    {
        return $this->hasMany(Route::class, 'id_kota_tujuan', 'id_city');
    }
}