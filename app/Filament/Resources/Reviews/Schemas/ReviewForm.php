<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReviewForm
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

                Select::make('status')
                    ->label('Status Moderasi')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('comment')
                    ->label('Komentar Ulasan')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}