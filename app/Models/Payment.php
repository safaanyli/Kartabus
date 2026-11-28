<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // Nama tabel database
    protected $table = 'payments';

    // Primary Key tabel
    protected $primaryKey = 'id_payment';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_booking',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'waktu_bayar',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'waktu_bayar' => 'datetime',
        ];
    }

    // Relasi: pembayaran dimiliki oleh satu pemesanan
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id_booking');
    }
}