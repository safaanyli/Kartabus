<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->increments('id_booking');

            // Relasi ke tabel users
            $table->unsignedBigInteger('id_user');

            // Relasi ke tabel schedules
            $table->unsignedInteger('id_schedule');

            // Kode booking harus unik
            $table->string('kode_booking', 50)->unique();

            $table->dateTime('tanggal_pemesanan');

            $table->decimal('total_harga', 12, 2)->default(0);

            $table->enum('status_booking', [
                'menunggu',
                'dikonfirmasi',
                'dibatalkan',
            ])->default('menunggu');

            // Mencatat waktu pembuatan dan perubahan data
            $table->timestamps();

            // Foreign Key ke users
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Foreign Key ke schedules
            $table->foreign('id_schedule')
                ->references('id_schedule')
                ->on('schedules')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
