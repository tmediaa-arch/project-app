<?php

namespace App\Filament\Resources\Tenants\Tables;

use App\Models\Central\Tenant;
use App\Services\PlatformAuditService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

/**
 * جدولِ مستأجرها — نمایشِ پلن، وضعیت، شمارنده‌های denormalized، و اکشن‌های
 * مدیریتی (Impersonation، تعلیق، فعال‌سازی) با ثبتِ ممیزی.
 */
class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('نام مستأجر')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record): string => $record->slug),
                TextColumn::make('plan.name')
                    ->label('پلن')
                    ->badge()
                    ->placeholder('بدون پلن'),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'provisioning' => 'در حالِ آماده‌سازی',
                        'active' => 'فعال',
                        'suspended' => 'معلق',
                        'deactivated' => 'غیرفعال',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'deactivated' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('domains_count')
                    ->label('دامنه‌ها')
                    ->counts('domains')
                    ->badge(),
                TextColumn::make('user_count')
                    ->label('کاربران')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('storage_used_bytes')
                    ->label('ذخیره‌سازی')
                    ->formatStateUsing(fn ($state): string => number_format(((int) $state) / 1048576, 1) . ' MB')
                    ->sortable(),
                TextColumn::make('last_activity_at')
                    ->label('آخرین فعالیت')
                    ->jalaliDateTime()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('تاریخ ساخت')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'provisioning' => 'در حالِ آماده‌سازی',
                        'active' => 'فعال',
                        'suspended' => 'معلق',
                        'deactivated' => 'غیرفعال',
                    ]),
                SelectFilter::make('plan_id')
                    ->label('پلن')
                    ->relationship('plan', 'name'),
            ])
            ->recordActions([
                Action::make('impersonate')
                    ->label('ورود به‌جای مشتری')
                    ->icon('heroicon-o-user-circle')
                    ->color('warning')
                    ->visible(fn (Tenant $r): bool => $r->status === 'active')
                    ->schema([
                        Textarea::make('reason')
                            ->label('دلیلِ ورود — الزامی برای ممیزی')
                            ->required()
                            ->rows(2)
                            ->maxLength(500),
                    ])
                    ->requiresConfirmation()
                    ->modalDescription('ورود به‌جای مشتری ثبتِ ممیزی می‌شود و در نوار بالای میزکار قابلِ مشاهده است. لطفاً دلیل را با دقت بنویسید.')
                    ->action(function (Tenant $r, array $data): void {
                        // ساختِ یک توکنِ impersonation با TTL ۱۵ دقیقه‌ای.
                        // در جدولِ central ذخیره می‌شود تا CacheTenancyBootstrapper
                        // در زمانِ مصرف اختلال ایجاد نکند.
                        $token = 'imp_' . Str::random(48);
                        \App\Models\Central\ImpersonationToken::create([
                            'token' => $token,
                            'tenant_id' => $r->id,
                            'admin_id' => auth()->id(),
                            'admin_name' => auth()->user()?->name,
                            'reason' => $data['reason'],
                            'expires_at' => now()->addMinutes(15),
                        ]);

                        app(PlatformAuditService::class)->log(
                            'impersonated',
                            $r->id,
                            $data['reason'],
                            metadata: ['token_prefix' => substr($token, 0, 12) . '…'],
                        );

                        $domain = $r->domains()->first()?->domain;
                        if (! $domain) {
                            Notification::make()
                                ->title('این مستأجر دامنه‌ای ندارد')
                                ->danger()->send();
                            return;
                        }

                        // پنجرهٔ جدید با توکنِ impersonation.
                        $url = 'https://' . $domain . '/impersonate?token=' . $token;
                        Notification::make()
                            ->title('توکنِ ورود ساخته شد')
                            ->body('در ۱۵ دقیقهٔ آینده معتبر است.')
                            ->success()
                            ->actions([
                                Action::make('open')
                                    ->label('بازکردن میزکار در تب تازه')
                                    ->url($url, shouldOpenInNewTab: true),
                            ])
                            ->persistent()
                            ->send();
                    }),

                Action::make('suspend')
                    ->label('تعلیق')
                    ->icon('heroicon-o-pause-circle')
                    ->color('warning')
                    ->visible(fn (Tenant $r): bool => $r->status === 'active')
                    ->schema([
                        Textarea::make('reason')->label('دلیل')->required()->rows(2)->maxLength(500),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Tenant $r, array $data): void {
                        $r->update(['status' => 'suspended']);
                        app(PlatformAuditService::class)->log('suspended_tenant', $r->id, $data['reason']);
                        Notification::make()->title('میزکار معلق شد.')->warning()->send();
                    }),

                Action::make('activate')
                    ->label('فعال‌سازی')
                    ->icon('heroicon-o-play-circle')
                    ->color('success')
                    ->visible(fn (Tenant $r): bool => in_array($r->status, ['suspended', 'deactivated'], true))
                    ->requiresConfirmation()
                    ->action(function (Tenant $r): void {
                        $r->update(['status' => 'active']);
                        app(PlatformAuditService::class)->log('activated_tenant', $r->id);
                        Notification::make()->title('میزکار فعال شد.')->success()->send();
                    }),

                ActionGroup::make([
                    EditAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
