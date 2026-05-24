<?php

namespace App\Filament\Resources\PlatformAuditLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class PlatformAuditLogsTable
{
    public static function configure(Table $table): Table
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
                        'changed_plan' => 'primary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'viewed_data' => 'مشاهدهٔ داده',
                        'impersonated' => 'ورود به‌جای مشتری',
                        'suspended_tenant' => 'تعلیقِ میزکار',
                        'deactivated_tenant' => 'غیرفعال‌سازی',
                        'activated_tenant' => 'فعال‌سازی',
                        'changed_plan' => 'تغییر پلن',
                        'provisioned_tenant' => 'تأمینِ میزکار',
                        default => $state,
                    }),
                TextColumn::make('tenant.name')
                    ->label('مستأجرِ هدف')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('موجودیت')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->fontFamily('mono')
                    ->toggleable(),
                TextColumn::make('reason')
                    ->label('دلیل')
                    ->limit(60)
                    ->wrap()
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('نوع اقدام')
                    ->options([
                        'viewed_data' => 'مشاهدهٔ داده',
                        'impersonated' => 'Impersonation',
                        'suspended_tenant' => 'تعلیق میزکار',
                        'deactivated_tenant' => 'غیرفعال‌سازی',
                        'activated_tenant' => 'فعال‌سازی',
                        'changed_plan' => 'تغییر پلن',
                        'provisioned_tenant' => 'تأمینِ میزکار',
                    ]),
                SelectFilter::make('system_admin_id')
                    ->label('اپراتور')
                    ->relationship('systemAdmin', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('created_at')
                    ->label('بازهٔ زمانی')
                    ->schema([
                        DatePicker::make('from')->jalali()->label('از'),
                        DatePicker::make('to')->jalali()->label('تا'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                            ->when($data['to'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
