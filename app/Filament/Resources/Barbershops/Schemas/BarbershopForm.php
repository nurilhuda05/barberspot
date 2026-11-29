<?php

namespace App\Filament\Resources\Barbershops\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class BarbershopForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('owner_id')
                    ->label('Pemilik')
                    ->relationship(
                        name: 'owner',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('role', 'barbershop'),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('district_id')
                    ->label('Kecamatan')
                    ->relationship('district', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Nama Barbershop')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'man' => 'Man',
                        'women' => 'Women',
                        'man and women' => 'Man and Women',
                    ])
                    ->default('man and women')
                    ->required(),

                TextInput::make('phone')
                    ->label('No. Telepon / WhatsApp')
                    ->tel()
                    ->maxLength(20)
                    ->nullable(),

                Select::make('verification_status')
                    ->label('Status Verifikasi')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->rows(2)
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),

                TextInput::make('latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->nullable(),

                TextInput::make('longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->nullable(),

                Select::make('facilities')
                    ->label('Fasilitas')
                    ->relationship('facilities', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }
}