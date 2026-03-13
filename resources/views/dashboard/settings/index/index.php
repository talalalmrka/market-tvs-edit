<?php

use App\Livewire\Components\DashboardDatatable;
use App\Models\Setting;
use Livewire\Attributes\Title;

new #[Title('Settings')] class extends DashboardDatatable
{
    public string $title = 'Settings';
    public function builder()
    {
        return Setting::query();
    }
    public function getColumns()
    {
        return [
            column('type')
                ->label(__('Type'))
                ->sortable()
                ->searchable(),

            column('key')
                ->label(__('Key'))
                ->sortable()
                ->searchable()
                ->filterable(),

            column('value')
                ->label(__('Value'))
                ->sortable()
                ->searchable()
                ->filterable(),
        ];
    }
    
    public function edit($id)
    {
        //$this->redirect(route('dashboard.screens.edit', $id), true);
    }
};
