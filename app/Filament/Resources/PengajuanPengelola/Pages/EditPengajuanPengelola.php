<?php

namespace App\Filament\Resources\PengajuanPengelola\Pages;

use App\Filament\Resources\PengajuanPengelola\PengajuanPengelolaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPengajuanPengelola extends EditRecord
{
    protected static string $resource = PengajuanPengelolaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
