<?php

namespace App\Filament\Resources\SupportTickets\Tables;

use App\Models\Central\SupportTicket;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SupportTicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => '#' . $state),
                TextColumn::make('subject')
                    ->label('موضوع')
                    ->searchable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('tenant.name')
                    ->label('مشتری')
                    ->searchable(),
                TextColumn::make('priority')
                    ->label('اولویت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'high' => 'danger',
                        'normal' => 'info',
                        'low' => 'gray',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'low' => 'پایین',
                        'normal' => 'عادی',
                        'high' => 'بالا',
                        default => $state,
                    }),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'warning',
                        'pending' => 'info',
                        'closed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'باز',
                        'pending' => 'منتظرِ مشتری',
                        'closed' => 'بسته',
                        default => $state,
                    }),
                TextColumn::make('assignedAdmin.name')
                    ->label('رسیدگی‌کننده')
                    ->placeholder('—'),
                TextColumn::make('messages_count')
                    ->label('پیام')
                    ->counts('messages')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('created_at')
                    ->label('باز شده')
                    ->jalaliDateTime()
                    ->sortable()
                    ->since(),
                TextColumn::make('closed_at')
                    ->label('بسته شده')
                    ->jalaliDateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'open' => 'باز',
                        'pending' => 'منتظرِ مشتری',
                        'closed' => 'بسته',
                    ])
                    ->default('open'),
                SelectFilter::make('priority')
                    ->label('اولویت')
                    ->options([
                        'low' => 'پایین',
                        'normal' => 'عادی',
                        'high' => 'بالا',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('assign_to_me')
                    ->label('به من تخصیص')
                    ->icon('heroicon-o-hand-raised')
                    ->color('info')
                    ->visible(fn (SupportTicket $r): bool => $r->assigned_admin_id === null && $r->status !== 'closed')
                    ->action(function (SupportTicket $r): void {
                        $r->update(['assigned_admin_id' => auth()->id()]);
                        Notification::make()->title('تیکت به شما تخصیص یافت.')->success()->send();
                    }),

                Action::make('close')
                    ->label('بستن')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SupportTicket $r): bool => $r->status !== 'closed')
                    ->requiresConfirmation()
                    ->action(function (SupportTicket $r): void {
                        $r->update(['status' => 'closed', 'closed_at' => now()]);
                        Notification::make()->title('تیکت بسته شد.')->success()->send();
                    }),

                EditAction::make(),
            ]);
    }
}
