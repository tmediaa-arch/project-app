<?php

namespace App\Filament\Resources\SystemAdmins;

use App\Filament\Resources\SystemAdmins\Pages\CreateSystemAdmin;
use App\Filament\Resources\SystemAdmins\Pages\EditSystemAdmin;
use App\Filament\Resources\SystemAdmins\Pages\ListSystemAdmins;
use App\Filament\Resources\SystemAdmins\Schemas\SystemAdminForm;
use App\Filament\Resources\SystemAdmins\Tables\SystemAdminsTable;
use App\Models\Central\SystemAdmin;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «اپراتورِ پلتفرم» — F-SA-10.
 *
 * مدیریت اپراتورهای پنل مدیر سامانه: ساخت، تغییر نقش، فعال/غیرفعال،
 * بازنشانیِ رمز. اپراتورها کاملاً از کاربرانِ مستأجر جدا هستند.
 */
class SystemAdminResource extends Resource
{
    protected static ?string $model = SystemAdmin::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return 'اپراتور';
    }

    public static function getPluralModelLabel(): string
    {
        return 'اپراتورها';
    }

    public static function getNavigationLabel(): string
    {
        return 'اپراتورها';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'سامانه';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return SystemAdminForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SystemAdminsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSystemAdmins::route('/'),
            'create' => CreateSystemAdmin::route('/create'),
            'edit' => EditSystemAdmin::route('/{record}/edit'),
        ];
    }
}
