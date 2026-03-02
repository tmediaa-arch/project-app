<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/**
 * فرمِ اشتراک — تخصیصِ یک پلن به یک مستأجر و تعیینِ بازهٔ اعتبار.
 */
class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('مستأجر و پلن')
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

                Section::make('لایسنس')
                    ->columns(2)
                    ->components([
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
                    ]),

                Section::make('بازهٔ اعتبار')
                    ->columns(3)
                    ->components([
                        DatePicker::make('starts_at')
                            ->label('تاریخ شروع')
                            ->default(now())
                            ->required(),
                        DatePicker::make('expires_at')
                            ->label('تاریخ پایان'),
                        DateTimePicker::make('cancelled_at')
                            ->label('زمان لغو'),
                    ]),
            ]);
    }
}
