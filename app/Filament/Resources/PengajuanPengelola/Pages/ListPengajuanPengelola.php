<?php

namespace App\Filament\Resources\PengajuanPengelola\Pages;

use App\Filament\Resources\PengajuanPengelola\PengajuanPengelolaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengajuanPengelola extends ListRecords
{
    protected static string $resource = PengajuanPengelolaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
