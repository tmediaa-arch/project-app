<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * فرمِ پرداخت — چیدمانِ ۱۲ ستونی: مبلغ/روش (۸) / فاکتور+زمان (۴).
 */
class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->columnSpanFull()
                    ->components([
                        Section::make('مبلغ و روش')
                            ->columnSpan(['default' => 12, 'lg' => 8])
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

                        Section::make('فاکتور و زمان')
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Select::make('invoice_id')
                                    ->label('فاکتورِ مرتبط')
                                    ->relationship('invoice', 'number')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                DateTimePicker::make('paid_at')
                                    ->jalali(weekdaysShort: true)
                                    ->label('زمانِ تراکنش')
                                    ->default(now())
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
