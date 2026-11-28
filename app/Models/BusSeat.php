<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusSeat extends Model
{
    // Nama tabel database
    protected $table = 'bus_seats';

    // Primary Key tabel
    protected $primaryKey = 'id_seat';

    // Tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_bus',
        'nomor_kursi',
        'tipe_kursi',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    // Relasi: satu kursi dimiliki oleh satu bus
    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'id_bus', 'id_bus');
    }

    // Relasi: satu kursi dapat muncul dalam banyak detail pemesanan
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'id_seat', 'id_seat');
    }
}
