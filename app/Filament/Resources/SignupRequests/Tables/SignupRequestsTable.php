<?php

namespace App\Filament\Resources\SignupRequests\Tables;

use App\Models\Central\Plan;
use App\Models\Central\SignupRequest;
use App\Services\TenantProvisioner;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * جدولِ درخواست‌های ثبت‌نام — با اکشنِ provisioning و رد.
 */
class SignupRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('workspace_name')
                    ->label('نام میزکار')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('first_name')
                    ->label('نامِ مالک')
                    ->formatStateUsing(fn ($state, SignupRequest $r) => "{$r->first_name} {$r->last_name}"),
                TextColumn::make('mobile')
                    ->label('موبایل')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'provisioned' => 'success',
                        'rejected' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'provisioned' => 'تأمین‌شده',
                        'rejected' => 'ردشده',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime()
                    ->sortable(),
                TextColumn::make('processed_at')
                    ->label('زمان تأمین')
                    ->jalaliDateTime()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار',
                        'provisioned' => 'تأمین‌شده',
                        'rejected' => 'ردشده',
                    ])
                    ->default('pending'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('provision')
                    ->label('تأمین میزکار')
                    ->icon('heroicon-o-rocket-launch')
                    ->color('success')
                    ->visible(fn (SignupRequest $r) => $r->status === 'pending')
                    ->schema([
                        Select::make('plan_id')
                            ->label('پلنِ اولیه')
                            ->options(fn () => Plan::where('is_active', true)->orderBy('tier')->pluck('name', 'id'))
                            ->required()
                            ->default(fn () => Plan::where('is_active', true)->orderBy('tier')->value('id')),
                    ])
                    ->requiresConfirmation()
                    ->modalDescription('با تأمین، یک مستأجرِ تازه، پایگاه‌دادهٔ اختصاصی و اکانتِ مالک ساخته می‌شود و پیامکِ اعتبارنامه به مالک ارسال خواهد شد.')
                    ->action(function (SignupRequest $r, array $data): void {
                        $plan = Plan::findOrFail($data['plan_id']);

                        try {
                            app(TenantProvisioner::class)->provisionFromSignup(
                                $r,
                                $plan,
                                auth()->id(),
                            );

                            Notification::make()
                                ->title('میزکار با موفقیت تأمین شد')
                                ->body('پیامکِ اعتبارنامه به مالک ارسال گردید.')
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            report($e);
                            Notification::make()
                                ->title('تأمینِ میزکار ناموفق بود')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('reject')
                    ->label('رد')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (SignupRequest $r) => $r->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (SignupRequest $r): void {
                        $r->update([
                            'status' => 'rejected',
                            'processed_by_admin_id' => auth()->id(),
                            'processed_at' => now(),
                        ]);
                        Notification::make()->title('درخواست ردّ شد.')->warning()->send();
                    }),
            ]);
    }
}
