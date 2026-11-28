<?php

namespace App\Filament\Resources\Actions;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class ProtectedDeleteAction
{
    public static function make(Closure $isReferenced, string $blockedMessage): DeleteAction
    {
        return DeleteAction::make()
            ->label('Hapus')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Penghapusan')
            ->modalDescription('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')
            ->modalSubmitActionLabel('Hapus Data')
            ->modalCancelActionLabel('Batal')
            ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal'])
            ->disabled(fn (Model $record): bool => $isReferenced($record))
            ->tooltip(fn (Model $record): ?string => $isReferenced($record) ? $blockedMessage : null)
            ->using(function (Model $record, Action $action) use ($isReferenced, $blockedMessage): ?bool {
                return $record->getConnection()->transaction(function () use ($record, $action, $isReferenced, $blockedMessage): ?bool {
                    $lockedRecord = $record->newQuery()
                        ->lockForUpdate()
                        ->find($record->getKey());

                    if (! $lockedRecord) {
                        Notification::make()
                            ->title('Penghapusan dibatalkan')
                            ->body('Data ini sudah tidak tersedia.')
                            ->danger()
                            ->send();

                        $action->halt();
                    }

                    if ($isReferenced($lockedRecord)) {
                        Notification::make()
                            ->title('Penghapusan dibatalkan')
                            ->body($blockedMessage)
                            ->danger()
                            ->send();

                        $action->halt();
                    }

                    return $lockedRecord->delete();
                });
            });
    }
}
