<?php

namespace App\Filament\Resources\Barbershops;

use App\Filament\Resources\Barbershops\Pages\CreateBarbershop;
use App\Filament\Resources\Barbershops\Pages\EditBarbershop;
use App\Filament\Resources\Barbershops\Pages\ListBarbershops;
use App\Filament\Resources\Barbershops\Schemas\BarbershopForm;
use App\Filament\Resources\Barbershops\Tables\BarbershopsTable;
use App\Models\Barbershop;
use App\Filament\Resources\Barbershops\RelationManagers;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BarbershopResource extends Resource
{
    protected static ?string $model = Barbershop::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BarbershopForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BarbershopsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ServicesRelationManager::class,
            RelationManagers\OperatingHoursRelationManager::class,
            RelationManagers\PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBarbershops::route('/'),
            'create' => CreateBarbershop::route('/create'),
            'edit' => EditBarbershop::route('/{record}/edit'),
        ];
    }
}
