<?php

namespace App\Filament\Resources\Subscriptions;

use App\Filament\Resources\Subscriptions\Pages\CreateSubscription;
use App\Filament\Resources\Subscriptions\Pages\EditSubscription;
use App\Filament\Resources\Subscriptions\Pages\ListSubscriptions;
use App\Filament\Resources\Subscriptions\Schemas\SubscriptionForm;
use App\Filament\Resources\Subscriptions\Tables\SubscriptionsTable;
use App\Models\Central\Subscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «اشتراک/لایسنس» — نمایشِ پلن‌های خریداری‌شدهٔ مشتریان.
 *
 * هر اشتراک، نمونهٔ فعالِ یک پلن برای یک مستأجر است (همان لایسنس).
 */
class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $recordTitleAttribute = 'license_key';

    public static function getModelLabel(): string
    {
        return 'اشتراک';
    }

    public static function getPluralModelLabel(): string
    {
        return 'اشتراک‌ها (پلن‌های خریداری‌شده)';
    }

    public static function getNavigationLabel(): string
    {
        return 'اشتراک‌های مشتریان';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'اشتراک و پلن';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return SubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubscriptions::route('/'),
            'create' => CreateSubscription::route('/create'),
            'edit' => EditSubscription::route('/{record}/edit'),
        ];
    }
}
