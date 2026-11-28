<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('id_role')
                ->nullable()
                ->constrained('roles', 'id_role')
                ->nullOnDelete();

            $table->string('no_hp', 20)->nullable();

            $table->boolean('status_aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_role']);

            $table->dropColumn([
                'id_role',
                'no_hp',
                'status_aktif',
            ]);
        });
    }
};