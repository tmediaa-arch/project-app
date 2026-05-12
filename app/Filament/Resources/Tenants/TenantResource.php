<?php

namespace App\Filament\Resources\Tenants;

use App\Filament\Resources\Tenants\Pages\CreateTenant;
use App\Filament\Resources\Tenants\Pages\EditTenant;
use App\Filament\Resources\Tenants\Pages\ListTenants;
use App\Filament\Resources\Tenants\RelationManagers\AuditLogsRelationManager;
use App\Filament\Resources\Tenants\RelationManagers\DomainsRelationManager;
use App\Filament\Resources\Tenants\RelationManagers\InvoicesRelationManager;
use App\Filament\Resources\Tenants\RelationManagers\SubscriptionsRelationManager;
use App\Filament\Resources\Tenants\Schemas\TenantForm;
use App\Filament\Resources\Tenants\Tables\TenantsTable;
use App\Models\Central\Tenant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/**
 * منبعِ «مستأجر» — هستهٔ پنلِ landlord: ساخت و مدیریتِ مشتریان.
 *
 * هر مستأجر یک پایگاه‌دادهٔ اختصاصی دارد و دامنه‌هایش (زیردامنه یا
 * دامنهٔ سفارشی) از طریقِ RelationManager مدیریت می‌شوند.
 */
class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return 'مستأجر';
    }

    public static function getPluralModelLabel(): string
    {
        return 'مستأجرها';
    }

    public static function getNavigationLabel(): string
    {
        return 'مستأجرها';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مستأجرها و دامنه';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return TenantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TenantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            DomainsRelationManager::class,
            SubscriptionsRelationManager::class,
            InvoicesRelationManager::class,
            AuditLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTenants::route('/'),
            'create' => CreateTenant::route('/create'),
            'edit' => EditTenant::route('/{record}/edit'),
        ];
    }
}
