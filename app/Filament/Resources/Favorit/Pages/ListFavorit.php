<?php

namespace App\Filament\Resources\Favorit\Pages;

use App\Filament\Resources\Favorit\FavoritResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFavorit extends ListRecords
{
    protected static string $resource = FavoritResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
