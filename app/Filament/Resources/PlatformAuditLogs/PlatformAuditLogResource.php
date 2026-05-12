<?php

namespace App\Filament\Resources\PlatformAuditLogs;

use App\Filament\Resources\PlatformAuditLogs\Pages\ListPlatformAuditLogs;
use App\Filament\Resources\PlatformAuditLogs\Pages\ViewPlatformAuditLog;
use App\Filament\Resources\PlatformAuditLogs\Schemas\PlatformAuditLogForm;
use App\Filament\Resources\PlatformAuditLogs\Tables\PlatformAuditLogsTable;
use App\Models\Central\PlatformAuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «لاگ ممیزی» — F-SA-5.
 *
 * فقط‌خواندنی. هر دسترسیِ اپراتور به دادهٔ مشتری و هر impersonation در
 * این جدول ثبت می‌شود.
 */
class PlatformAuditLogResource extends Resource
{
    protected static ?string $model = PlatformAuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-magnifying-glass';

    public static function getModelLabel(): string
    {
        return 'لاگِ ممیزی';
    }

    public static function getPluralModelLabel(): string
    {
        return 'لاگ‌های ممیزی';
    }

    public static function getNavigationLabel(): string
    {
        return 'لاگ ممیزی';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'سامانه';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    /** ممیزی فقط‌خواندنی است — ایجاد/ویرایش/حذف غیرفعال. */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PlatformAuditLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlatformAuditLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlatformAuditLogs::route('/'),
            'view' => ViewPlatformAuditLog::route('/{record}'),
        ];
    }
}
