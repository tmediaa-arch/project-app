<?php

namespace App\Filament\Resources\SystemAdmins\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class SystemAdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('ایمیل')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('role')
                    ->label('نقش')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'support' => 'info',
                        'billing' => 'warning',
                        'read_only' => 'gray',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => 'مدیرِ کل',
                        'support' => 'پشتیبانی',
                        'billing' => 'مالی',
                        'read_only' => 'فقط‌خواندنی',
                        default => $state,
                    }),
                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),
                IconColumn::make('two_factor_enabled')
                    ->label('2FA')
                    ->boolean(),
                TextColumn::make('last_login_at')
                    ->label('آخرین ورود')
                    ->jalaliDateTime()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('تاریخِ ساخت')
                    ->jalaliDateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('نقش')
                    ->options([
                        'super_admin' => 'مدیرِ کل',
                        'support' => 'پشتیبانی',
                        'billing' => 'مالی',
                        'read_only' => 'فقط‌خواندنی',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('فعال')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
