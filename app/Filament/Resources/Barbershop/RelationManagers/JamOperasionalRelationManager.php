<?php

namespace App\Filament\Resources\Barbershop\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JamOperasionalRelationManager extends RelationManager
{
    protected static string $relationship = 'jamOperasional';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('hari')
                    ->label('Hari')
                    ->options([
                        0 => 'Minggu',
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                    ])
                    ->required(),

                Toggle::make('libur')
                    ->label('Tutup / Libur')
                    ->reactive(),

                TimePicker::make('jam_buka')
                    ->label('Jam Buka')
                    ->hidden(fn ($get) => (bool) $get('libur'))
                    ->required(fn ($get) => ! (bool) $get('libur')),

                TimePicker::make('jam_tutup')
                    ->label('Jam Tutup')
                    ->hidden(fn ($get) => (bool) $get('libur'))
                    ->required(fn ($get) => ! (bool) $get('libur')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hari')
                    ->label('Hari')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        0 => 'Minggu',
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                        default => $state,
                    })
                    ->sortable(),

                IconColumn::make('libur')
                    ->label('Tutup')
                    ->boolean(),

                TextColumn::make('jam_buka')
                    ->label('Jam Buka')
                    ->formatStateUsing(fn ($record) => $record->libur ? '-' : substr($record->jam_buka ?? '', 0, 5)),

                TextColumn::make('jam_tutup')
                    ->label('Jam Tutup')
                    ->formatStateUsing(fn ($record) => $record->libur ? '-' : substr($record->jam_tutup ?? '', 0, 5)),
            ])
            ->defaultSort('hari', 'asc')
            ->headerActions([
                CreateAction::make()->label('Tambah Jam Operasional'),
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
