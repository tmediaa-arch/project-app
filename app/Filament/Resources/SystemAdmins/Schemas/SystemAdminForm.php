<?php

namespace App\Filament\Resources\SystemAdmins\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

/**
 * فرمِ اپراتور — چیدمانِ ۸ + ۴: هویت+رمز (۸) / نقش و وضعیت (۴).
 */
class SystemAdminForm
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
                                Section::make('هویت')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('name')
                                            ->label('نام و نام خانوادگی')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('email')
                                            ->label('ایمیل')
                                            ->email()
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                    ]),

                                Section::make('رمز عبور')
                                    ->description('در ویرایش، خالی بگذارید تا تغییر نکند.')
                                    ->components([
                                        TextInput::make('password')
                                            ->label('رمز')
                                            ->password()
                                            ->revealable()
                                            ->required(fn (string $operation): bool => $operation === 'create')
                                            ->dehydrated(fn ($state): bool => filled($state))
                                            ->dehydrateStateUsing(fn ($state): string => Hash::make((string) $state))
                                            ->minLength(8)
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Section::make('نقش و وضعیت')
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Select::make('role')
                                    ->label('نقشِ داخلی')
                                    ->options([
                                        'super_admin' => 'مدیرِ کل',
                                        'support' => 'پشتیبانی',
                                        'billing' => 'مالی',
                                        'read_only' => 'فقط‌خواندنی',
                                    ])
                                    ->default('support')
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('فعال')
                                    ->default(true),
                                Toggle::make('two_factor_enabled')
                                    ->label('احراز دومرحله‌ای'),
                            ]),
                    ]),
            ]);
    }
}
