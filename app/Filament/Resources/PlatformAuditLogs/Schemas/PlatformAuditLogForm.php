<?php

namespace App\Filament\Resources\PlatformAuditLogs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * فرمِ نمایشِ لاگِ ممیزی — تمامِ فیلدها فقط‌خواندنی.
 */
class PlatformAuditLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('اقدام')
                    ->columns(2)
                    ->components([
                        TextInput::make('action')->label('اقدام')->disabled(),
                        TextInput::make('created_at')->label('زمان')->disabled(),
                        TextInput::make('systemAdmin.name')->label('اپراتور')->disabled(),
                        TextInput::make('tenant.name')->label('مستأجرِ هدف')->disabled(),
                    ]),

                Section::make('جزئیات')
                    ->components([
                        TextInput::make('subject_type')->label('نوعِ موجودیتِ هدف')->disabled(),
                        TextInput::make('subject_id')->label('شناسهٔ موجودیتِ هدف')->disabled(),
                        TextInput::make('ip_address')->label('IP اپراتور')->disabled(),
                        Textarea::make('reason')->label('دلیلِ اقدام')->disabled()->rows(3),
                        Textarea::make('metadata')
                            ->label('متادیتای زمینه‌ای (JSON)')
                            ->disabled()
                            ->rows(4)
                            ->formatStateUsing(fn ($state) => is_array($state)
                                ? json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                                : (string) $state),
                    ]),
            ]);
    }
}
