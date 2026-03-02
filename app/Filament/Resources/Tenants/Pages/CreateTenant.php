<?php

namespace App\Filament\Resources\Tenants\Pages;

use App\Filament\Resources\Tenants\TenantResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    /**
     * پیش از ساخت، نامِ پایگاه‌دادهٔ اختصاصی به‌صورتِ خودکار تعیین می‌شود.
     * شناسهٔ مستأجر (UUID) را خودِ Stancl تولید می‌کند.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $slug = $data['slug'] ?? Str::random(12);
        $data['database_name'] = 'tenant_' . Str::of($slug)->slug('_');

        return $data;
    }
}
