<?php

namespace App\Filament\Resources\ManagerApplications\Pages;

use App\Filament\Resources\ManagerApplications\ManagerApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManagerApplication extends EditRecord
{
    protected static string $resource = ManagerApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
