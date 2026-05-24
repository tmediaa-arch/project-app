<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/**
 * فرمِ اشتراک — چیدمانِ ۱۲ ستونی: مستأجر+پلن+بازه (۸) / لایسنس+وضعیت (۴).
 */
class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->columnSpanFull()
                    ->components([
                        Section::make('مستأجر و پلن')
                            ->columnSpan(8)
                            ->columns(2)
                            ->components([
                                Select::make('tenant_id')
                                    ->label('مستأجر')
                                    ->relationship('tenant', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Select::make('plan_id')
                                    ->label('پلنِ خریداری‌شده')
                                    ->relationship('plan', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ]),

                        Section::make('وضعیت')
                            ->columnSpan(4)
                            ->components([
                                Select::make('status')
                                    ->label('وضعیتِ اشتراک')
                                    ->options([
                                        'active' => 'فعال',
                                        'expired' => 'منقضی',
                                        'suspended' => 'معلق',
                                        'cancelled' => 'لغوشده',
                                    ])
                                    ->default('active')
                                    ->required(),
                            ]),

                        Section::make('بازهٔ اعتبار')
                            ->columnSpan(8)
                            ->columns(3)
                            ->components([
                                DatePicker::make('starts_at')
                                    ->jalali()
                                    ->label('تاریخ شروع')
                                    ->default(now())
                                    ->required(),
                                DatePicker::make('expires_at')
                                    ->jalali()
                                    ->label('تاریخ پایان'),
                                DateTimePicker::make('cancelled_at')
                                    ->jalali(weekdaysShort: true)
                                    ->label('زمان لغو'),
                            ]),

                        Section::make('لایسنس')
                            ->columnSpan(4)
                            ->components([
                                TextInput::make('license_key')
                                    ->label('کلیدِ لایسنس')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->default(fn (): string => 'LIC-' . Str::upper(Str::random(20))),
                            ]),
                    ]),
            ]);
    }
}
