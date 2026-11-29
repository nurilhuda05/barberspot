<?php

namespace App\Filament\Resources\PengajuanPengelola;

use App\Filament\Resources\PengajuanPengelola\Pages\CreatePengajuanPengelola;
use App\Filament\Resources\PengajuanPengelola\Pages\EditPengajuanPengelola;
use App\Filament\Resources\PengajuanPengelola\Pages\ListPengajuanPengelola;
use App\Filament\Resources\PengajuanPengelola\Schemas\PengajuanPengelolaForm;
use App\Filament\Resources\PengajuanPengelola\Tables\PengajuanPengelolaTable;
use App\Models\PengajuanPengelola;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengajuanPengelolaResource extends Resource
{
    protected static ?string $model = PengajuanPengelola::class;

    protected static ?string $navigationLabel = 'Pengajuan Pengelola';

    protected static ?string $modelLabel = 'Pengajuan Pengelola';

    protected static ?string $pluralModelLabel = 'Pengajuan Pengelola';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    public static function form(Schema $schema): Schema
    {
        return PengajuanPengelolaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengajuanPengelolaTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengajuanPengelola::route('/'),
            'create' => CreatePengajuanPengelola::route('/create'),
            'edit' => EditPengajuanPengelola::route('/{record}/edit'),
        ];
    }
}
