<?php

namespace App\Filament\Resources\Favorit\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FavoritForm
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
                    ->relationship('barbershop', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
