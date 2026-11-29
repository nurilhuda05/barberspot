<?php

namespace App\Filament\Resources\Barbershop;

use App\Filament\Resources\Barbershop\Pages\CreateBarbershop;
use App\Filament\Resources\Barbershop\Pages\EditBarbershop;
use App\Filament\Resources\Barbershop\Pages\ListBarbershop;
use App\Filament\Resources\Barbershop\RelationManagers\FotoRelationManager;
use App\Filament\Resources\Barbershop\RelationManagers\JamOperasionalRelationManager;
use App\Filament\Resources\Barbershop\RelationManagers\LayananRelationManager;
use App\Filament\Resources\Barbershop\Schemas\BarbershopForm;
use App\Filament\Resources\Barbershop\Tables\BarbershopTable;
use App\Models\Barbershop;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BarbershopResource extends Resource
{
    protected static ?string $model = Barbershop::class;

    protected static ?string $navigationLabel = 'Barbershop';

    protected static ?string $modelLabel = 'Barbershop';

    protected static ?string $pluralModelLabel = 'Barbershop';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return BarbershopForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BarbershopTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            LayananRelationManager::class,
            JamOperasionalRelationManager::class,
            FotoRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBarbershop::route('/'),
            'create' => CreateBarbershop::route('/create'),
            'edit' => EditBarbershop::route('/{record}/edit'),
        ];
    }
}
