<?php

namespace App\Filament\Resources\SupportTickets;

use App\Filament\Resources\SupportTickets\Pages\EditSupportTicket;
use App\Filament\Resources\SupportTickets\Pages\ListSupportTickets;
use App\Filament\Resources\SupportTickets\Pages\ViewSupportTicket;
use App\Filament\Resources\SupportTickets\RelationManagers\MessagesRelationManager;
use App\Filament\Resources\SupportTickets\Schemas\SupportTicketForm;
use App\Filament\Resources\SupportTickets\Tables\SupportTicketsTable;
use App\Models\Central\SupportTicket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «تیکتِ پشتیبانی» — F-SA-8.
 *
 * صفِ تیکت‌های دریافت‌شده از مشتریان، تخصیصِ اپراتور رسیدگی‌کننده،
 * تغییرِ اولویت/وضعیت و رشتهٔ پیام‌ها در RelationManager.
 */
class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lifebuoy';

    protected static ?string $recordTitleAttribute = 'subject';

    public static function getModelLabel(): string
    {
        return 'تیکت';
    }

    public static function getPluralModelLabel(): string
    {
        return 'تیکت‌های پشتیبانی';
    }

    public static function getNavigationLabel(): string
    {
        return 'صفِ پشتیبانی';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مالی و پشتیبانی';
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = SupportTicket::whereIn('status', ['open', 'pending'])->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $highPriority = SupportTicket::whereIn('status', ['open', 'pending'])
            ->where('priority', 'high')->exists();

        return $highPriority ? 'danger' : 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return SupportTicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SupportTicketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MessagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportTickets::route('/'),
            'edit' => EditSupportTicket::route('/{record}/edit'),
        ];
    }
}
