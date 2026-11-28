<?php

namespace App\Filament\Resources\Concerns;

trait ResetsTableFiltersAndSearch
{
    public function resetTableFiltersAndSearch(): void
    {
        $this->resetTableFiltersForm();
        $this->resetTableSearch();
        $this->resetTableColumnSearches();
        $this->resetPage();
    }

    public function hasActiveTableFiltersOrSearch(): bool
    {
        if (
            $this->hasTableSearch()
            || collect($this->tableColumnSearches)
                ->flatten()
                ->contains(fn ($search): bool => filled($search))
        ) {
            return true;
        }

        foreach ($this->getTable()->getFilters() as $filter) {
            if ($filter->getActiveCount() > 0) {
                return true;
            }
        }

        return false;
    }
}
