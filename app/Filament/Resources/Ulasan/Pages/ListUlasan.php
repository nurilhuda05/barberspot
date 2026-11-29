<?php

namespace App\Filament\Resources\Ulasan\Pages;

use App\Filament\Resources\Ulasan\UlasanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUlasan extends ListRecords
{
    protected static string $resource = UlasanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
