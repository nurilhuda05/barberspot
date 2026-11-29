<?php

namespace App\Filament\Resources\Barbershop\Pages;

use App\Filament\Resources\Barbershop\BarbershopResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBarbershop extends ListRecords
{
    protected static string $resource = BarbershopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
