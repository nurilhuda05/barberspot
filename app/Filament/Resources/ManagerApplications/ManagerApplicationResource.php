<?php

namespace App\Filament\Resources\ManagerApplications;

use App\Filament\Resources\ManagerApplications\Pages\CreateManagerApplication;
use App\Filament\Resources\ManagerApplications\Pages\EditManagerApplication;
use App\Filament\Resources\ManagerApplications\Pages\ListManagerApplications;
use App\Filament\Resources\ManagerApplications\Schemas\ManagerApplicationForm;
use App\Filament\Resources\ManagerApplications\Tables\ManagerApplicationsTable;
use App\Models\ManagerApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ManagerApplicationResource extends Resource
{
    protected static ?string $model = ManagerApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'business_name';

    public static function form(Schema $schema): Schema
    {
        return ManagerApplicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManagerApplicationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListManagerApplications::route('/'),
            'create' => CreateManagerApplication::route('/create'),
            'edit' => EditManagerApplication::route('/{record}/edit'),
        ];
    }
}
