<?php

namespace App\Filament\Resources\Tenants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * جدولِ مستأجرها — نمایشِ پلن، وضعیت و شمارنده‌های denormalized
 * (تعداد کاربر، حجمِ ذخیره‌سازی، آخرین فعالیت).
 */
class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('نام مستأجر')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record): string => $record->slug),
                TextColumn::make('plan.name')
                    ->label('پلن')
                    ->badge()
                    ->placeholder('بدون پلن'),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'provisioning' => 'در حالِ آماده‌سازی',
                        'active' => 'فعال',
                        'suspended' => 'معلق',
                        'deactivated' => 'غیرفعال',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'deactivated' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('domains_count')
                    ->label('دامنه‌ها')
                    ->counts('domains')
                    ->badge(),
                TextColumn::make('user_count')
                    ->label('کاربران')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('storage_used_bytes')
                    ->label('ذخیره‌سازی')
                    ->formatStateUsing(fn ($state): string => number_format(((int) $state) / 1048576, 1) . ' MB')
                    ->sortable(),
                TextColumn::make('last_activity_at')
                    ->label('آخرین فعالیت')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('تاریخ ساخت')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'provisioning' => 'در حالِ آماده‌سازی',
                        'active' => 'فعال',
                        'suspended' => 'معلق',
                        'deactivated' => 'غیرفعال',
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
