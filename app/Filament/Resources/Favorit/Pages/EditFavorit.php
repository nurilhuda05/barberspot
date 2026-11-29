<?php

namespace App\Filament\Resources\Favorit\Pages;

use App\Filament\Resources\Favorit\FavoritResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFavorit extends EditRecord
{
    protected static string $resource = FavoritResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
