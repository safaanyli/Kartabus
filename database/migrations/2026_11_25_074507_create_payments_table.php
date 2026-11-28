<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id_payment');

            // Relasi ke tabel bookings
            $table->unsignedInteger('id_booking');

            $table->string('metode_pembayaran', 50);

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('status_pembayaran', 30);

            // Kosong jika pembayaran belum dilakukan
            $table->dateTime('waktu_bayar')->nullable();

            // Pencatatan waktu perubahan data
            $table->timestamps();

            // Foreign Key ke tabel bookings
            $table->foreign('id_booking')
                ->references('id_booking')
                ->on('bookings')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
