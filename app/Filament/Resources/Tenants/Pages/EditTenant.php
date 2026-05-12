<?php

namespace App\Filament\Resources\Tenants\Pages;

use App\Filament\Resources\Tenants\TenantResource;
use App\Filament\Resources\Tenants\Widgets\TenantUsageOverview;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TenantUsageOverview::class,
        ];
    }

    /** تعدادِ ستون‌های ویجتِ Usage در سرصفحه. */
    public function getHeaderWidgetsColumns(): int|array
    {
        return 4;
    }
}
