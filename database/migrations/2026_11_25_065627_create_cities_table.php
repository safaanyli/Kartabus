<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id_city');

            $table->string('nama_kota', 100);

            $table->string('jenis_wilayah', 50);

            $table->string('provinsi', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
