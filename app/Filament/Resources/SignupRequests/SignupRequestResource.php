<?php

namespace App\Filament\Resources\SignupRequests;

use App\Filament\Resources\SignupRequests\Pages\ListSignupRequests;
use App\Filament\Resources\SignupRequests\Tables\SignupRequestsTable;
use App\Models\Central\SignupRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;

/**
 * منبعِ «درخواستِ ثبت‌نام» — صفِ provisioning مشتریانِ تازه.
 *
 * هر رکورد یک درخواستِ self-service است که در انتظارِ تأییدِ مدیر سامانه است.
 * با اکشنِ «provisioning» میزکار و اکانتِ مالک ساخته می‌شود.
 */
class SignupRequestResource extends Resource
{
    protected static ?string $model = SignupRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $recordTitleAttribute = 'workspace_name';

    public static function getModelLabel(): string
    {
        return 'درخواستِ ثبت‌نام';
    }

    public static function getPluralModelLabel(): string
    {
        return 'درخواست‌های ثبت‌نام';
    }

    public static function getNavigationLabel(): string
    {
        return 'صفِ ثبت‌نام';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مستأجرها و دامنه';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = SignupRequest::where('status', 'pending')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function table(Table $table): Table
    {
        return SignupRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSignupRequests::route('/'),
        ];
    }
}
