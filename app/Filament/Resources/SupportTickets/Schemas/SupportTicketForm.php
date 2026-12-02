<?php

namespace App\Filament\Resources\SupportTickets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * فرمِ تیکتِ پشتیبانی — چیدمانِ ۸ + ۴: مستأجر/موضوع/تخصیص (۸) / اولویت+وضعیت (۴).
 */
class SupportTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->columnSpanFull()
                    ->components([
                        Group::make()
                            ->columnSpan(['default' => 12, 'lg' => 8])
                            ->components([
                                Section::make('مستأجر و موضوع')
                                    ->columns(2)
                                    ->components([
                                        Select::make('tenant_id')
                                            ->label('مستأجر')
                                            ->relationship('tenant', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                        TextInput::make('subject')
                                            ->label('موضوع')
                                            ->required()
                                            ->maxLength(255),
                                    ]),

                                Section::make('تخصیص و زمان')
                                    ->columns(2)
                                    ->components([
                                        Select::make('assigned_admin_id')
                                            ->label('اپراتورِ رسیدگی‌کننده')
                                            ->relationship('assignedAdmin', 'name')
                                            ->searchable()
                                            ->preload(),
                                        DateTimePicker::make('closed_at')
                                            ->jalali(weekdaysShort: true)
                                            ->label('زمانِ بستن')
                                            ->visible(fn (callable $get): bool => $get('status') === 'closed'),
                                    ]),
                            ]),

                        Section::make('اولویت و وضعیت')
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Select::make('priority')
                                    ->label('اولویت')
                                    ->options([
                                        'low' => 'پایین',
                                        'normal' => 'عادی',
                                        'high' => 'بالا',
                                    ])
                                    ->default('normal')
                                    ->required(),
                                Select::make('status')
                                    ->label('وضعیت')
                                    ->options([
                                        'open' => 'باز',
                                        'pending' => 'در انتظارِ پاسخ مشتری',
                                        'closed' => 'بسته',
                                    ])
                                    ->default('open')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (string $state, callable $set): void {
                                        if ($state === 'closed') {
                                            $set('closed_at', now()->toIso8601String());
                                        } else {
                                            $set('closed_at', null);
                                        }
                                    }),
                            ]),
                    ]),
            ]);
    }
}
