<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * فرمِ فاکتور — چیدمانِ ۸ + ۴: مستأجر/اشتراک + شناسه/مبلغ (۸) / وضعیت + تاریخ‌ها (۴).
 */
class InvoiceForm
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
                                Section::make('مستأجر و اشتراک')
                                    ->columns(2)
                                    ->components([
                                        Select::make('tenant_id')
                                            ->label('مستأجر')
                                            ->relationship('tenant', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                        Select::make('subscription_id')
                                            ->label('اشتراکِ مرتبط')
                                            ->relationship('subscription', 'license_key')
                                            ->searchable()
                                            ->preload(),
                                    ]),

                                Section::make('شناسه و مبلغ')
                                    ->columns(3)
                                    ->components([
                                        TextInput::make('number')
                                            ->label('شمارهٔ فاکتور')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->default(fn (): string => 'INV-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5))),
                                        TextInput::make('amount')
                                            ->label('مبلغ')
                                            ->required()
                                            ->numeric()
                                            ->minValue(0),
                                        Select::make('currency')
                                            ->label('واحد پول')
                                            ->options(['IRR' => 'ریال (IRR)', 'IRT' => 'تومان (IRT)', 'USD' => 'دلار (USD)'])
                                            ->default('IRR')
                                            ->required(),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Section::make('وضعیت')
                                    ->components([
                                        Select::make('status')
                                            ->label('وضعیتِ فاکتور')
                                            ->options([
                                                'draft' => 'پیش‌نویس',
                                                'issued' => 'صادرشده',
                                                'paid' => 'پرداخت‌شده',
                                                'overdue' => 'سررسید گذشته',
                                                'void' => 'باطل‌شده',
                                            ])
                                            ->default('issued')
                                            ->required(),
                                    ]),

                                Section::make('تاریخ‌ها')
                                    ->components([
                                        DatePicker::make('issued_at')
                                            ->jalali()
                                            ->label('تاریخ صدور')
                                            ->default(now())
                                            ->required(),
                                        DatePicker::make('due_at')
                                            ->jalali()
                                            ->label('مهلت پرداخت'),
                                        DateTimePicker::make('paid_at')
                                            ->jalali(weekdaysShort: true)
                                            ->label('زمان تسویه'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
