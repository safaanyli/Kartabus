<?php

namespace App\Filament\Widgets;

use App\Models\AdminActivity;
use Filament\Widgets\Widget;

class AdminActivityWidget extends Widget
{
    protected string $view = 'filament.widgets.admin-activity';

    protected int|string|array $columnSpan = 1;

    protected function getViewData(): array
    {
        return [
            'activities' => AdminActivity::query()
                ->with('actor:id_user,nama')
                ->latest('created_at')
                ->limit(5)
                ->get(),
        ];
    }
}
