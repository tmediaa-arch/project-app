<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/**
 * فرمِ مستأجر — هویت، پلن/وضعیت و (در ویرایش) نامِ پایگاه‌دادهٔ اختصاصی.
 *
 * چیدمانِ ۸ + ۴: بخشِ اصلی (هویت) ۸ ستون، بخشِ کناری (پلن/وضعیت + پایگاه‌داده) ۴ ستون.
 */
class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->columnSpanFull()
                    ->components([
                        Section::make('هویت مستأجر')
                            ->description('نام سازمانِ مشتری و شناسهٔ یکتا که مبنای زیردامنه است.')
                            ->columnSpan(['default' => 12, 'lg' => 8])
                            ->columns(2)
                            ->components([
                                TextInput::make('name')
                                    ->label('نام سازمان/مشتری')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, string $operation): void {
                                        if ($operation === 'create') {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->label('شناسهٔ یکتا (slug)')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->helperText('مبنای زیردامنه و نام پایگاه‌دادهٔ اختصاصی.'),
                            ]),

                        Group::make()
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Section::make('پلن و وضعیت')
                                    ->components([
                                        Select::make('plan_id')
                                            ->label('پلن فعال')
                                            ->relationship('plan', 'name')
                                            ->searchable()
                                            ->preload(),
                                        Select::make('status')
                                            ->label('وضعیت')
                                            ->options([
                                                'provisioning' => 'در حالِ آماده‌سازی',
                                                'active' => 'فعال',
                                                'suspended' => 'معلق',
                                                'deactivated' => 'غیرفعال',
                                            ])
                                            ->default('active')
                                            ->required(),
                                    ]),

                                Section::make('پایگاه‌دادهٔ اختصاصی')
                                    ->components([
                                        TextInput::make('database_name')
                                            ->label('نام پایگاه‌داده')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->helperText('به‌صورتِ خودکار از روی شناسهٔ مستأجر ساخته می‌شود.'),
                                    ])
                                    ->visibleOn('edit'),
                            ]),
                    ]),
            ]);
    }
}
