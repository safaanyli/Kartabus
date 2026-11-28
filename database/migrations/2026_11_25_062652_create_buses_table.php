<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->increments('id_bus');

            $table->string('nama_bus', 100);

            $table->string('nomor_polisi', 20)->unique();

            $table->string('kelas_bus', 50);

            $table->unsignedInteger('kapasitas');

            $table->text('fasilitas')->nullable();

            $table->enum('status_bus', [
                'aktif',
                'nonaktif',
                'perawatan',
            ])->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
