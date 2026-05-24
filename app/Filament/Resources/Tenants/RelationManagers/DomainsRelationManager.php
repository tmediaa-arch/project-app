<?php

namespace App\Filament\Resources\Tenants\RelationManagers;

use App\Models\Central\Domain;
use App\Services\DomainVerificationService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * مدیریتِ دامنه‌های یک مستأجر — «سیستمِ دامنه».
 *
 * هر مستأجر می‌تواند از زیردامنهٔ پلتفرم استفاده کند یا دامنهٔ سفارشیِ
 * خود را وصل کند. برای دامنهٔ سفارشی، اقدامِ «بررسی تأیید» با سرویسِ
 * تأییدِ DNS سرورِ ما رکوردِ TXT را راستی‌آزمایی می‌کند و اقدامِ
 * «راهنمای DNS» رکوردهای موردنیاز را به مشتری نشان می‌دهد.
 */
class DomainsRelationManager extends RelationManager
{
    protected static string $relationship = 'domains';

    protected static ?string $title = 'دامنه‌ها';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('domain')
                    ->label('دامنه (میزبانِ کامل)')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('مثلاً acme.example.com برای زیردامنه یا panel.acme.com برای دامنهٔ سفارشی.'),
                Select::make('type')
                    ->label('نوع دامنه')
                    ->options([
                        'subdomain' => 'زیردامنهٔ پلتفرم',
                        'custom' => 'دامنهٔ سفارشیِ مشتری',
                    ])
                    ->default('subdomain')
                    ->required(),
                Toggle::make('is_primary')
                    ->label('دامنهٔ اصلی/متعارف')
                    ->helperText('دامنه‌ای که آدرس‌های متعارفِ مستأجر با آن ساخته می‌شود.'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('domain')
            ->columns([
                TextColumn::make('domain')
                    ->label('دامنه')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono'),
                TextColumn::make('type')
                    ->label('نوع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'custom' ? 'سفارشی' : 'زیردامنه')
                    ->color(fn (string $state): string => $state === 'custom' ? 'warning' : 'gray'),
                IconColumn::make('is_primary')
                    ->label('اصلی')
                    ->boolean(),
                TextColumn::make('verification_status')
                    ->label('وضعیتِ تأیید')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'verified' => 'تأییدشده',
                        'pending' => 'در انتظارِ تأیید',
                        'failed' => 'ناموفق',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('verified_at')
                    ->label('زمانِ تأیید')
                    ->jalaliDateTime()
                    ->placeholder('—'),
                TextColumn::make('verification_checked_at')
                    ->label('آخرین بررسی')
                    ->jalaliDateTime()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('افزودنِ دامنه'),
            ])
            ->recordActions([
                Action::make('dnsInstructions')
                    ->label('راهنمای DNS')
                    ->icon('heroicon-o-globe-alt')
                    ->color('gray')
                    ->visible(fn (Domain $record): bool => $record->type === 'custom')
                    ->modalHeading('رکوردهای DNS موردنیاز')
                    ->modalDescription('این رکوردها را در پنلِ DNS دامنهٔ خود بسازید، سپس «بررسی تأیید» را بزنید.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('بستن')
                    ->modalContent(fn (Domain $record) => view('filament.domain-dns-instructions', [
                        'instructions' => app(DomainVerificationService::class)->dnsInstructions($record),
                    ])),
                Action::make('verify')
                    ->label('بررسی تأیید')
                    ->icon('heroicon-o-shield-check')
                    ->color('success')
                    ->visible(fn (Domain $record): bool => $record->type === 'custom' && $record->verification_status !== 'verified')
                    ->action(function (Domain $record): void {
                        $verified = app(DomainVerificationService::class)->verify($record);

                        if ($verified) {
                            Notification::make()
                                ->title('دامنه با موفقیت تأیید شد')
                                ->success()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('تأیید ناموفق بود')
                            ->body('رکوردِ TXT موردنظر در DNS یافت نشد. ممکن است انتشارِ DNS هنوز کامل نشده باشد؛ کمی بعد دوباره تلاش کنید.')
                            ->danger()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
