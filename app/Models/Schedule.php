<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    // Nama tabel database
    protected $table = 'schedules';

    // Primary Key tabel
    protected $primaryKey = 'id_schedule';

    // Tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_bus',
        'id_route',
        'tanggal_berangkat',
        'jam_berangkat',
        'estimasi_tiba',
        'harga',
        'status_jadwal',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'harga' => 'decimal:2',
        ];
    }

    // Relasi: jadwal menggunakan satu bus
    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'id_bus', 'id_bus');
    }

    // Relasi: jadwal memiliki satu rute
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'id_route', 'id_route');
    }

    // Relasi: satu jadwal dapat memiliki banyak pemesanan
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_schedule', 'id_schedule');
    }
}