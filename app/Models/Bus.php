<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    // Nama tabel yang digunakan
    protected $table = 'buses';

    // Primary Key pada tabel buses
    protected $primaryKey = 'id_bus';

    // Tabel buses tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi melalui Eloquent
    protected $fillable = [
        'nama_bus',
        'nomor_polisi',
        'kelas_bus',
        'kapasitas',
        'fasilitas',
        'status_bus',
    ];

    // Relasi: satu bus memiliki banyak kursi
    public function busSeats(): HasMany
    {
        return $this->hasMany(BusSeat::class, 'id_bus', 'id_bus');
    }

    // Relasi: satu bus dapat memiliki banyak jadwal
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'id_bus', 'id_bus');
    }
}