<?php

namespace App\Filament\Resources\Favorit;

use App\Filament\Resources\Favorit\Pages\CreateFavorit;
use App\Filament\Resources\Favorit\Pages\EditFavorit;
use App\Filament\Resources\Favorit\Pages\ListFavorit;
use App\Filament\Resources\Favorit\Schemas\FavoritForm;
use App\Filament\Resources\Favorit\Tables\FavoritTable;
use App\Models\Favorit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FavoritResource extends Resource
{
    protected static ?string $model = Favorit::class;

    protected static ?string $navigationLabel = 'Favorit';

    protected static ?string $modelLabel = 'Favorit';

    protected static ?string $pluralModelLabel = 'Favorit';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    public static function form(Schema $schema): Schema
    {
        return FavoritForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FavoritTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFavorit::route('/'),
            'create' => CreateFavorit::route('/create'),
            'edit' => EditFavorit::route('/{record}/edit'),
        ];
    }
}
