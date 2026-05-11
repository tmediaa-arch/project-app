<?php

namespace App\Filament\Resources\Invoices;

use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Invoices\Schemas\InvoiceForm;
use App\Filament\Resources\Invoices\Tables\InvoicesTable;
use App\Models\Central\Invoice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

/**
 * منبعِ «فاکتور» — صورت‌حساب‌های صادرشده برای اشتراک‌ها.
 *
 * هر فاکتور به یک مستأجر و معمولاً به یک اشتراک متصل است. پرداخت‌ها
 * (مدلِ Payment) با کلیدِ خارجی به فاکتور وصل می‌شوند و در RelationManager
 * مدیریت می‌شوند.
 */
class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $recordTitleAttribute = 'number';

    public static function getModelLabel(): string
    {
        return 'فاکتور';
    }

    public static function getPluralModelLabel(): string
    {
        return 'فاکتورها';
    }

    public static function getNavigationLabel(): string
    {
        return 'فاکتورها';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مالی';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return InvoiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvoicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvoices::route('/'),
            'create' => CreateInvoice::route('/create'),
            'edit' => EditInvoice::route('/{record}/edit'),
        ];
    }
}
