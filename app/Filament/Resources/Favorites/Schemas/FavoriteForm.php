<?php

namespace App\Filament\Resources\Favorites\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FavoriteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('barbershop_id')
                    ->label('Barbershop')
                    ->relationship('barbershop', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}