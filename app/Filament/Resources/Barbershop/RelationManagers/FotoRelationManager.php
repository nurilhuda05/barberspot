<?php

namespace App\Filament\Resources\Barbershop\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class FotoRelationManager extends RelationManager
{
    protected static string $relationship = 'foto';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('path_foto')
                    ->label('Foto Barbershop')
                    ->image()
                    ->disk('public')
                    ->directory('barbershop-photos')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path_foto')
                    ->label('Foto')
                    ->disk('public')
                    ->height(60)
                    ->width(90),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Foto'),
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
