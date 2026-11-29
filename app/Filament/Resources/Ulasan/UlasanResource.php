<?php

namespace App\Filament\Resources\Ulasan;

use App\Filament\Resources\Ulasan\Pages\CreateUlasan;
use App\Filament\Resources\Ulasan\Pages\EditUlasan;
use App\Filament\Resources\Ulasan\Pages\ListUlasan;
use App\Filament\Resources\Ulasan\Schemas\UlasanForm;
use App\Filament\Resources\Ulasan\Tables\UlasanTable;
use App\Models\Ulasan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UlasanResource extends Resource
{
    protected static ?string $model = Ulasan::class;

    protected static ?string $navigationLabel = 'Ulasan';

    protected static ?string $modelLabel = 'Ulasan';

    protected static ?string $pluralModelLabel = 'Ulasan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    public static function form(Schema $schema): Schema
    {
        return UlasanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UlasanTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUlasan::route('/'),
            'create' => CreateUlasan::route('/create'),
            'edit' => EditUlasan::route('/{record}/edit'),
        ];
    }
}
