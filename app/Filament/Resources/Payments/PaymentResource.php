<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\CreatePayment;
use App\Filament\Resources\Payments\Pages\EditPayment;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Filament\Resources\Payments\Schemas\PaymentForm;
use App\Filament\Resources\Payments\Tables\PaymentsTable;
use App\Models\Central\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «پرداخت» — تراکنش‌های ثبت‌شده در برابرِ فاکتور.
 *
 * با ثبتِ پرداختی برابرِ مبلغِ فاکتور، وضعیتِ فاکتور به‌صورتِ خودکار به
 * paid تغییر می‌کند (در ساعتِ تسویه).
 */
class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getModelLabel(): string
    {
        return 'پرداخت';
    }

    public static function getPluralModelLabel(): string
    {
        return 'پرداخت‌ها';
    }

    public static function getNavigationLabel(): string
    {
        return 'پرداخت‌ها';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مالی';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return PaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
