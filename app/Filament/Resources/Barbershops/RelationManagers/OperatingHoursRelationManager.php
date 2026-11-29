<?php

namespace App\Filament\Resources\Barbershops\RelationManagers;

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

class OperatingHoursRelationManager extends RelationManager
{
    protected static string $relationship = 'operatingHours';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day')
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

                Toggle::make('is_closed')
                    ->label('Libur / Tutup')
                    ->default(false),

                TimePicker::make('open_time')
                    ->label('Jam Buka')
                    ->seconds(false)
                    ->nullable(),

                TimePicker::make('close_time')
                    ->label('Jam Tutup')
                    ->seconds(false)
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('day')
                    ->label('Hari')
                    ->formatStateUsing(fn (int $state): string => match ($state) {
                        0 => 'Minggu',
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                        default => (string) $state,
                    })
                    ->sortable(),

                TextColumn::make('open_time')
                    ->label('Buka')
                    ->time('H:i')
                    ->placeholder('-'),

                TextColumn::make('close_time')
                    ->label('Tutup')
                    ->time('H:i')
                    ->placeholder('-'),

                IconColumn::make('is_closed')
                    ->label('Libur')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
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