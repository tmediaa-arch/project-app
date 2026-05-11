<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * فرمِ پرداخت — ثبتِ تراکنش در برابرِ فاکتور.
 */
class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('فاکتورِ مرتبط')
                    ->components([
                        Select::make('invoice_id')
                            ->label('فاکتور')
                            ->relationship('invoice', 'number')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Section::make('مبلغ و روش')
                    ->columns(3)
                    ->components([
                        TextInput::make('amount')
                            ->label('مبلغ')
                            ->required()
                            ->numeric()
                            ->minValue(0),
                        Select::make('method')
                            ->label('روش پرداخت')
                            ->options([
                                'gateway' => 'درگاهِ آنلاین',
                                'card_transfer' => 'کارت‌به‌کارت',
                                'manual' => 'دستی/نقد',
                            ])
                            ->default('gateway')
                            ->required(),
                        TextInput::make('reference')
                            ->label('کدِ پیگیری/مرجع')
                            ->maxLength(255),
                    ]),

                Section::make('زمان')
                    ->components([
                        DateTimePicker::make('paid_at')
                            ->label('زمانِ تراکنش')
                            ->default(now())
                            ->required(),
                    ]),
            ]);
    }
}
