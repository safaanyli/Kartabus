<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    // Nama tabel database
    protected $table = 'booking_details';

    // Primary Key tabel
    protected $primaryKey = 'id_detail';

    // Tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_booking',
        'id_seat',
        'harga_satuan',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function scopeForNonCancelledSchedule(Builder $query, int $scheduleId): Builder
    {
        return $query->whereHas('booking', fn (Builder $bookingQuery): Builder => $bookingQuery
            ->where('id_schedule', $scheduleId)
            ->where('status_booking', '!=', 'dibatalkan'));
    }

    // Relasi: detail pemesanan dimiliki oleh satu booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id_booking');
    }

    // Relasi: detail pemesanan menunjuk pada satu kursi
    public function busSeat(): BelongsTo
    {
        return $this->belongsTo(BusSeat::class, 'id_seat', 'id_seat');
    }
}
