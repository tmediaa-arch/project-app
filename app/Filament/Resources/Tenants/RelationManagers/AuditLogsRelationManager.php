<?php

namespace App\Filament\Resources\Tenants\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;

/**
 * فعالیتِ ممیزی‌شده روی یک مستأجر — همهٔ دسترسی‌های اپراتورها و
 * impersonationها.
 */
class AuditLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'auditLogs';

    protected static ?string $title = 'فعالیتِ اپراتورها (ممیزی)';

    protected static ?string $recordTitleAttribute = 'action';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('action')->label('اقدام')->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('زمان')
                    ->jalaliDateTime()
                    ->sortable()
                    ->since(),
                TextColumn::make('systemAdmin.name')
                    ->label('اپراتور')
                    ->searchable(),
                TextColumn::make('action')
                    ->label('اقدام')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'impersonated' => 'danger',
                        'suspended_tenant', 'deactivated_tenant' => 'warning',
                        'viewed_data' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'viewed_data' => 'مشاهدهٔ داده',
                        'impersonated' => 'ورود به‌جای مشتری',
                        'suspended_tenant' => 'تعلیق',
                        'activated_tenant' => 'فعال‌سازی',
                        'changed_plan' => 'تغییر پلن',
                        'provisioned_tenant' => 'تأمینِ میزکار',
                        default => $state,
                    }),
                TextColumn::make('reason')->label('دلیل')->limit(50)->wrap()->placeholder('—'),
                TextColumn::make('ip_address')->label('IP')->fontFamily('mono')->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([])
            ->recordActions([]);
    }
}
