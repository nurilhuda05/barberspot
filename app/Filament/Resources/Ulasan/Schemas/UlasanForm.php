<?php

namespace App\Filament\Resources\Ulasan\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UlasanForm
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

                Select::make('rating')
                    ->label('Rating (Bintang)')
                    ->options([
                        1 => '1 - Sangat Kurang',
                        2 => '2 - Kurang',
                        3 => '3 - Cukup',
                        4 => '4 - Bagus',
                        5 => '5 - Sangat Bagus',
                    ])
                    ->required(),

                Textarea::make('komentar')
                    ->label('Komentar Ulasan')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}
