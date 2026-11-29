<?php

namespace App\Filament\Resources\Barbershop\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BarbershopTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Barbershop')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kecamatan.nama')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pengelola.name')
                    ->label('Pengelola')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pria', 'man' => 'Pria',
                        'wanita', 'women' => 'Wanita',
                        'pria_dan_wanita', 'man and women' => 'Wanita dan Pria',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'terverifikasi', 'verified' => 'success',
                        'menunggu', 'pending' => 'warning',
                        'ditolak', 'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'terverifikasi', 'verified' => 'Terverifikasi',
                        'menunggu', 'pending' => 'Menunggu',
                        'ditolak', 'rejected' => 'Ditolak',
                        default => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('fasilitas.nama')
                    ->label('Fasilitas')
                    ->badge()
                    ->placeholder('-'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
