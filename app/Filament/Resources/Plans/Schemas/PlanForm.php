<?php

namespace App\Filament\Resources\Plans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/**
 * فرمِ پلن — چیدمانِ ۸ + ۴:
 *  - ستونِ اصلی (۸): اطلاعات + قیمت‌گذاری + دسترسی‌ها
 *  - ستونِ کناری (۴): محدودیت‌ها + وضعیت
 */
class PlanForm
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
                                Section::make('اطلاعات پلن')
                                    ->description('نام و شناسهٔ پلن و رتبهٔ آن برای قاعدهٔ ارتقا.')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('name')
                                            ->label('نام پلن')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),
                                        TextInput::make('slug')
                                            ->label('شناسهٔ یکتا (slug)')
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        TextInput::make('tier')
                                            ->label('رتبه (tier)')
                                            ->helperText('عددِ صعودی؛ ارتقا فقط به پلنِ با رتبهٔ بالاتر مجاز است.')
                                            ->required()
                                            ->numeric()
                                            ->default(1),
                                        Textarea::make('description')
                                            ->label('توضیحات')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('قیمت‌گذاری')
                                    ->columns(3)
                                    ->components([
                                        TextInput::make('price')
                                            ->label('قیمت')
                                            ->required()
                                            ->numeric()
                                            ->default(0),
                                        Select::make('currency')
                                            ->label('واحد پول')
                                            ->options(['IRR' => 'ریال', 'USD' => 'دلار', 'EUR' => 'یورو'])
                                            ->default('IRR')
                                            ->required(),
                                        Select::make('billing_cycle')
                                            ->label('دورهٔ صورت‌حساب')
                                            ->options(['monthly' => 'ماهانه', 'yearly' => 'سالانه'])
                                            ->default('monthly')
                                            ->required(),
                                    ]),

                                Section::make('دسترسی‌ها و ویژگی‌ها (feature flags)')
                                    ->description('ویژگی‌هایی که میزکارِ دارای این پلن به آن‌ها دسترسی دارد.')
                                    ->columns(3)
                                    ->components([
                                        Toggle::make('feature_flags.gantt')->label('گانت‌چارت'),
                                        Toggle::make('feature_flags.secretariat')->label('دبیرخانه'),
                                        Toggle::make('feature_flags.online_meeting')->label('جلسهٔ آنلاین'),
                                        Toggle::make('feature_flags.crm_finance')->label('CRM پیشرفته (فروش و مالی)'),
                                        Toggle::make('feature_flags.advanced_meeting')->label('صورتجلسهٔ پیشرفته'),
                                        Toggle::make('feature_flags.guests')->label('کاربرانِ مهمان'),
                                        Toggle::make('feature_flags.monitoring')->label('مانیتورینگ تیم'),
                                        Toggle::make('feature_flags.project_chat')->label('گفتگوی پروژه'),
                                        Toggle::make('feature_flags.weighted_progress')->label('وزنِ وظیفه (پیشرفت وزنی)'),
                                        Toggle::make('feature_flags.white_label')->label('سفیدبرچسب (White-Label)'),
                                        Toggle::make('feature_flags.custom_domain')->label('دامنهٔ سفارشی'),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['default' => 12, 'lg' => 4])
                            ->components([
                                Section::make('محدودیت‌ها')
                                    ->description('سقفِ منابعِ مجاز.')
                                    ->components([
                                        TextInput::make('user_limit')
                                            ->label('سقفِ تعداد کاربر')
                                            ->required()
                                            ->numeric()
                                            ->default(5),
                                        TextInput::make('storage_quota_bytes')
                                            ->label('سهمیهٔ ذخیره‌سازی (بایت)')
                                            ->helperText('۱ گیگابایت ≈ ۱٬۰۷۳٬۷۴۱٬۸۲۴ بایت.')
                                            ->required()
                                            ->numeric()
                                            ->default(1073741824),
                                    ]),

                                Section::make('وضعیت')
                                    ->components([
                                        Toggle::make('is_active')
                                            ->label('فعال برای تخصیص')
                                            ->default(true),
                                        Toggle::make('is_public')
                                            ->label('نمایش در فهرستِ عمومی')
                                            ->default(true),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
