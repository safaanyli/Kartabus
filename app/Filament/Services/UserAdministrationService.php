<?php

namespace App\Filament\Services;

use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class UserAdministrationService
{
    public function toggleStatus(User $target, User $actor): bool
    {
        if (! $actor->isActiveAdmin()) {
            throw new AuthorizationException('Hanya admin aktif yang dapat mengelola akun.');
        }

        if ($actor->is($target)) {
            throw new DomainException('Anda tidak dapat mengubah status akun sendiri.');
        }

        return DB::transaction(function () use ($target): bool {
            $user = User::query()
                ->with('role')
                ->lockForUpdate()
                ->findOrFail($target->getKey());

            if (! in_array($user->role?->nama_role, ['Admin', 'Penumpang'], true)) {
                throw new DomainException('Peran akun ini tidak dapat dikelola dari panel admin.');
            }

            if ($user->status_aktif && $user->role?->nama_role === 'Admin') {
                $activeAdminCount = User::query()
                    ->where('status_aktif', true)
                    ->whereHas('role', fn (Builder $query) => $query->where('nama_role', 'Admin'))
                    ->count();

                if ($activeAdminCount <= 1) {
                    throw new DomainException('Admin aktif terakhir tidak dapat dinonaktifkan.');
                }
            }

            $newStatus = ! $user->status_aktif;
            $user->update(['status_aktif' => $newStatus]);

            return $newStatus;
        });
    }
}
