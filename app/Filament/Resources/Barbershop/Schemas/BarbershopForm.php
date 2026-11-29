<?php

namespace App\Filament\Resources\Barbershop\Schemas;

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
                Select::make('pengelola_id')
                    ->label('Pengelola')
                    ->relationship(
                        name: 'pengelola',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->whereIn('role', ['barbershop', 'admin']),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('kecamatan_id')
                    ->label('Kecamatan')
                    ->relationship('kecamatan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama')
                    ->label('Nama Barbershop')
                    ->required()
                    ->maxLength(255),

                Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'pria' => 'Pria',
                        'wanita' => 'Wanita',
                        'pria_dan_wanita' => 'Wanita dan Pria',
                    ])
                    ->default('pria_dan_wanita')
                    ->required(),

                TextInput::make('telepon')
                    ->label('No. Telepon / WhatsApp')
                    ->tel()
                    ->maxLength(20)
                    ->nullable(),

                Select::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'terverifikasi' => 'Terverifikasi',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('menunggu')
                    ->required(),

                Textarea::make('alamat')
                    ->label('Alamat Lengkap')
                    ->rows(2)
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('deskripsi')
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

                Select::make('fasilitas')
                    ->label('Fasilitas')
                    ->relationship('fasilitas', 'nama')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }
}
