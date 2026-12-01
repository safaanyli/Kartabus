<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->assertUsersCanBeMigrated();

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['id_role']);
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropForeign(['id_user']);
        });

        Schema::table('admin_activities', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->renameColumn('id', 'id_user');
            $table->renameColumn('name', 'nama');
            $table->renameColumn('password', 'password_hash');
        });

        Schema::table('roles', function (Blueprint $table): void {
            $table->unsignedInteger('id_role')->autoIncrement()->change();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedInteger('id_user')->autoIncrement()->change();
            $table->unsignedInteger('id_role')->nullable(false)->change();
            $table->string('nama', 100)->change();
            $table->string('email', 100)->change();
            $table->string('password_hash', 255)->change();
            $table->string('no_hp', 15)->nullable()->change();
            $table->foreign('id_role')
                ->references('id_role')
                ->on('roles')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->unsignedInteger('id_user')->change();
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::table('admin_activities', function (Blueprint $table): void {
            $table->unsignedInteger('user_id')->nullable()->change();
            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['id_role']);
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropForeign(['id_user']);
        });

        Schema::table('admin_activities', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
        });

        Schema::table('roles', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_role')->autoIncrement()->change();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_user')->autoIncrement()->change();
            $table->unsignedBigInteger('id_role')->nullable()->change();
            $table->string('nama')->change();
            $table->string('email')->change();
            $table->string('password_hash', 255)->change();
            $table->string('no_hp', 20)->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->renameColumn('id_user', 'id');
            $table->renameColumn('nama', 'name');
            $table->renameColumn('password_hash', 'password');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreign('id_role')
                ->references('id_role')
                ->on('roles')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_user')->change();
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::table('admin_activities', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    private function assertUsersCanBeMigrated(): void
    {
        if (DB::table('users')->whereNull('id_role')->exists()) {
            throw new RuntimeException('Cannot migrate users: one or more users have no role.');
        }

        if (DB::table('users')
            ->leftJoin('roles', 'roles.id_role', '=', 'users.id_role')
            ->whereNull('roles.id_role')
            ->exists()) {
            throw new RuntimeException('Cannot migrate users: one or more users reference a missing role.');
        }

        if (DB::table('users')->whereRaw(
            'length(name) > 100 OR length(email) > 100 OR length(password) > 255 OR length(no_hp) > 15',
        )->exists()) {
            throw new RuntimeException('Cannot migrate users: data exceeds an ERD column length.');
        }

        $userIds = DB::table('users')->selectRaw('MIN(id) AS min_id, MAX(id) AS max_id')->first();
        $roleIds = DB::table('roles')->selectRaw('MIN(id_role) AS min_id, MAX(id_role) AS max_id')->first();

        if ($this->isOutsideUnsignedIntegerRange($userIds->min_id, $userIds->max_id)
            || $this->isOutsideUnsignedIntegerRange($roleIds->min_id, $roleIds->max_id)) {
            throw new RuntimeException('Cannot migrate users: an ID exceeds the INT range.');
        }
    }

    private function isOutsideUnsignedIntegerRange(mixed $minimum, mixed $maximum): bool
    {
        return ($minimum !== null && (int) $minimum < 0)
            || ($maximum !== null && (float) $maximum > 4_294_967_295);
    }
};
