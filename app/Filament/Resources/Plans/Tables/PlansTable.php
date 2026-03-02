<?php

namespace App\Filament\Resources\Plans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * جدولِ پلن‌ها — نمایشِ رتبه، قیمت، محدودیت‌ها و شمارِ اشتراک‌های فعال.
 */
class PlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('tier')
            ->columns([
                TextColumn::make('name')
                    ->label('نام پلن')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tier')
                    ->label('رتبه')
                    ->badge()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('قیمت')
                    ->numeric()
                    ->suffix(fn ($record): string => ' ' . $record->currency)
                    ->sortable(),
                TextColumn::make('billing_cycle')
                    ->label('دوره')
                    ->formatStateUsing(fn (string $state): string => $state === 'yearly' ? 'سالانه' : 'ماهانه'),
                TextColumn::make('user_limit')
                    ->label('سقف کاربر')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('storage_quota_bytes')
                    ->label('سهمیهٔ ذخیره‌سازی')
                    ->formatStateUsing(fn ($state): string => number_format($state / 1073741824, 1) . ' GB')
                    ->sortable(),
                TextColumn::make('subscriptions_count')
                    ->label('اشتراک‌ها')
                    ->counts('subscriptions')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),
                IconColumn::make('is_public')
                    ->label('عمومی')
                    ->boolean(),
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
