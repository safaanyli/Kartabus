<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->increments('id_detail');

            $table->unsignedInteger('id_booking');

            $table->unsignedInteger('id_seat');

            $table->decimal('harga_satuan', 12, 2);

            // Mencegah kursi yang sama dicatat dua kali
            // dalam satu transaksi pemesanan.
            $table->unique(['id_booking', 'id_seat']);

            // Relasi ke tabel bookings
            $table->foreign('id_booking')
                ->references('id_booking')
                ->on('bookings')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Relasi ke tabel bus_seats
            $table->foreign('id_seat')
                ->references('id_seat')
                ->on('bus_seats')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
