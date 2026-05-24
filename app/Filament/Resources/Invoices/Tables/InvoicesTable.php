<?php

namespace App\Filament\Resources\Invoices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * جدولِ فاکتورها — نمایش، جستجو و فیلتر براساس وضعیت.
 */
class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')
                    ->label('شمارهٔ فاکتور')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tenant.name')
                    ->label('مستأجر')
                    ->searchable(),
                TextColumn::make('subscription.plan.name')
                    ->label('پلن')
                    ->toggleable(),
                TextColumn::make('amount')
                    ->label('مبلغ')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency')
                    ->label('واحد')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'issued' => 'info',
                        'overdue' => 'danger',
                        'void' => 'gray',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'پیش‌نویس',
                        'issued' => 'صادرشده',
                        'paid' => 'پرداخت‌شده',
                        'overdue' => 'سررسید گذشته',
                        'void' => 'باطل',
                        default => $state,
                    }),
                TextColumn::make('issued_at')
                    ->label('صدور')
                    ->jalaliDate()
                    ->sortable(),
                TextColumn::make('due_at')
                    ->label('سررسید')
                    ->jalaliDate()
                    ->toggleable(),
                TextColumn::make('paid_at')
                    ->label('تسویه')
                    ->jalaliDateTime()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'draft' => 'پیش‌نویس',
                        'issued' => 'صادرشده',
                        'paid' => 'پرداخت‌شده',
                        'overdue' => 'سررسید گذشته',
                        'void' => 'باطل',
                    ]),
            ])
            ->defaultSort('issued_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
