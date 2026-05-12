<?php

namespace App\Filament\Resources\SystemAdmins\Pages;

use App\Filament\Resources\SystemAdmins\SystemAdminResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSystemAdmin extends EditRecord
{
    protected static string $resource = SystemAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
