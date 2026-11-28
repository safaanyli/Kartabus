<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->increments('id_route');

            $table->unsignedInteger('id_kota_asal');

            $table->unsignedInteger('id_kota_tujuan');

            $table->string('nama_rute', 100);

            $table->enum('status_rute', [
                'aktif',
                'nonaktif',
            ])->default('aktif');

            // Relasi kota asal
            $table->foreign('id_kota_asal')
                ->references('id_city')
                ->on('cities')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Relasi kota tujuan
            $table->foreign('id_kota_tujuan')
                ->references('id_city')
                ->on('cities')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
