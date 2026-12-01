<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    // Nama tabel database
    protected $table = 'bookings';

    // Primary Key tabel
    protected $primaryKey = 'id_booking';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_user',
        'id_schedule',
        'kode_booking',
        'tanggal_pemesanan',
        'total_harga',
        'status_booking',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'tanggal_pemesanan' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    // Relasi: pemesanan dimiliki oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi: pemesanan menggunakan satu jadwal
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'id_schedule', 'id_schedule');
    }

    // Relasi: satu pemesanan memiliki banyak detail kursi
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'id_booking', 'id_booking');
    }

    // Relasi: satu pemesanan dapat memiliki beberapa catatan pembayaran
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'id_booking', 'id_booking');
    }
}
