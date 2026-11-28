<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->increments('id_schedule');

            $table->unsignedInteger('id_bus');

            $table->unsignedInteger('id_route');

            $table->date('tanggal_berangkat');

            $table->time('jam_berangkat');

            $table->time('estimasi_tiba');

            $table->decimal('harga', 12, 2);

            $table->enum('status_jadwal', [
                'aktif',
                'berangkat',
                'selesai',
                'dibatalkan',
            ])->default('aktif');

            // Relasi ke tabel buses
            $table->foreign('id_bus')
                ->references('id_bus')
                ->on('buses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Relasi ke tabel routes
            $table->foreign('id_route')
                ->references('id_route')
                ->on('routes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
