<?php

namespace App\Filament\Resources\ManagerApplications\Pages;

use App\Filament\Resources\ManagerApplications\ManagerApplicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManagerApplications extends ListRecords
{
    protected static string $resource = ManagerApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
