<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bus_seats', function (Blueprint $table) {
            $table->increments('id_seat');

            $table->unsignedInteger('id_bus');

            $table->string('nomor_kursi', 10);

            $table->string('tipe_kursi', 50);

            $table->boolean('status_aktif')->default(true);

            // Kombinasi bus dan nomor kursi harus unik
            $table->unique(['id_bus', 'nomor_kursi']);

            // Relasi ke tabel buses
            $table->foreign('id_bus')
                ->references('id_bus')
                ->on('buses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_seats');
    }
};
