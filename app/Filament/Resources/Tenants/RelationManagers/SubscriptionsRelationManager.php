<?php

namespace App\Filament\Resources\Tenants\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

/**
 * مدیریتِ اشتراک‌های یک مستأجر — پلن‌هایی که این مشتری خریده است.
 */
class SubscriptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'subscriptions';

    protected static ?string $title = 'اشتراک‌ها و لایسنس‌ها';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('plan_id')
                    ->label('پلن')
                    ->relationship('plan', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('license_key')
                    ->label('کلیدِ لایسنس')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn (): string => 'LIC-' . Str::upper(Str::random(20))),
                Select::make('status')
                    ->label('وضعیت')
                    ->options([
                        'active' => 'فعال',
                        'expired' => 'منقضی',
                        'suspended' => 'معلق',
                        'cancelled' => 'لغوشده',
                    ])
                    ->default('active')
                    ->required(),
                DatePicker::make('starts_at')
                    ->jalali()
                    ->label('تاریخ شروع')
                    ->default(now())
                    ->required(),
                DatePicker::make('expires_at')
                    ->jalali()
                    ->label('تاریخ پایان'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('license_key')
            ->columns([
                TextColumn::make('plan.name')
                    ->label('پلن')
                    ->badge(),
                TextColumn::make('license_key')
                    ->label('کلیدِ لایسنس')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono'),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'فعال',
                        'expired' => 'منقضی',
                        'suspended' => 'معلق',
                        'cancelled' => 'لغوشده',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'warning',
                        default => 'danger',
                    }),
                TextColumn::make('starts_at')
                    ->label('شروع')
                    ->jalaliDate(),
                TextColumn::make('expires_at')
                    ->label('پایان')
                    ->jalaliDate()
                    ->placeholder('نامحدود'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('افزودنِ اشتراک'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
