<?php

namespace App\Filament\Resources\Subscriptions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * جدولِ اشتراک‌ها — نمایِ «پلن‌های خریداری‌شدهٔ مشتریان».
 */
class SubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('tenant.name')
                    ->label('مستأجر')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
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
                        'cancelled', 'suspended' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('starts_at')
                    ->label('شروع')
                    ->jalaliDate()
                    ->sortable(),
                TextColumn::make('expires_at')
                    ->label('پایان')
                    ->jalaliDate()
                    ->sortable()
                    ->placeholder('نامحدود')
                    ->color(fn ($state): string => $state && $state->isPast() ? 'danger' : 'gray'),
                TextColumn::make('created_at')
                    ->label('تاریخ خرید')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'active' => 'فعال',
                        'expired' => 'منقضی',
                        'suspended' => 'معلق',
                        'cancelled' => 'لغوشده',
                    ]),
                SelectFilter::make('plan_id')
                    ->label('پلن')
                    ->relationship('plan', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
