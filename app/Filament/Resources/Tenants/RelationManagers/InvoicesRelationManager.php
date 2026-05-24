<?php

namespace App\Filament\Resources\Tenants\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;

/**
 * فاکتورهای یک مستأجر — فقط‌خواندنی در نمایِ مستأجر (مدیریتِ کاملِ فاکتورها
 * در InvoiceResource).
 */
class InvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'invoices';

    protected static ?string $title = 'فاکتورها';

    protected static ?string $recordTitleAttribute = 'number';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')->label('شماره')->disabled(),
            TextInput::make('amount')->label('مبلغ')->disabled(),
            TextInput::make('status')->label('وضعیت')->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->label('شماره')->searchable(),
                TextColumn::make('subscription.plan.name')->label('پلن')->toggleable(),
                TextColumn::make('amount')->label('مبلغ')->numeric()->sortable(),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'overdue' => 'danger',
                        'void' => 'gray',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'پیش‌نویس',
                        'issued' => 'صادرشده',
                        'paid' => 'پرداخت‌شده',
                        'overdue' => 'سررسید گذشته',
                        'void' => 'باطل',
                        default => $state,
                    }),
                TextColumn::make('issued_at')->label('صدور')->jalaliDate(),
                TextColumn::make('paid_at')->label('تسویه')->jalaliDateTime()->placeholder('—'),
            ])
            ->defaultSort('issued_at', 'desc')
            ->recordActions([])
            ->headerActions([]);
    }
}
