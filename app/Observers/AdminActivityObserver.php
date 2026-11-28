<?php

namespace App\Observers;

use App\Services\AdminActivityRecorder;
use Illuminate\Database\Eloquent\Model;

class AdminActivityObserver
{
    public function __construct(private AdminActivityRecorder $recorder) {}

    public function created(Model $model): void
    {
        $this->recorder->record($model, 'created', [], $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $this->recorder->record($model, 'updated', $model->getPrevious(), $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->recorder->record($model, 'deleted', $model->getOriginal(), []);
    }
}
