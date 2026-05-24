<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice.number')
                    ->label('فاکتور')
                    ->searchable(),
                TextColumn::make('invoice.tenant.name')
                    ->label('مستأجر')
                    ->toggleable(),
                TextColumn::make('amount')
                    ->label('مبلغ')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('method')
                    ->label('روش')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'gateway' => 'درگاه آنلاین',
                        'card_transfer' => 'کارت‌به‌کارت',
                        'manual' => 'دستی/نقد',
                        default => $state,
                    }),
                TextColumn::make('reference')
                    ->label('مرجع')
                    ->toggleable(),
                TextColumn::make('paid_at')
                    ->label('زمان تراکنش')
                    ->jalaliDateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('method')
                    ->label('روش پرداخت')
                    ->options([
                        'gateway' => 'درگاهِ آنلاین',
                        'card_transfer' => 'کارت‌به‌کارت',
                        'manual' => 'دستی',
                    ]),
            ])
            ->defaultSort('paid_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
