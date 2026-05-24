<?php

namespace App\Filament\Resources\SupportTickets\RelationManagers;

use App\Models\Central\SupportMessage;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * RelationManager پیام‌های یک تیکت — رشتهٔ گفت‌وگوی پشتیبانی.
 *
 * با اکشن «پاسخ اپراتور»، پیامِ تازه از طرفِ اپراتورِ جاری ثبت می‌شود و
 * وضعیتِ تیکت به‌صورتِ خودکار به `open` می‌رود (اگر `pending` بود).
 */
class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    protected static ?string $title = 'پیام‌های تیکت';

    protected static ?string $recordTitleAttribute = 'body';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('body')
                    ->label('متنِ پیام')
                    ->required()
                    ->rows(4)
                    ->maxLength(5000),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('author_type')
                    ->label('نویسنده')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'system_admin' ? 'info' : 'gray')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'system_admin' => 'اپراتور',
                        'tenant_user' => 'کاربرِ مشتری',
                        default => $state,
                    }),
                TextColumn::make('body')
                    ->label('متن')
                    ->wrap()
                    ->limit(120),
                TextColumn::make('created_at')
                    ->label('زمان')
                    ->jalaliDateTime()
                    ->since(),
            ])
            ->defaultSort('created_at', 'asc')
            ->headerActions([
                Action::make('reply')
                    ->label('پاسخِ اپراتور')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->schema([
                        Textarea::make('body')
                            ->label('متنِ پاسخ')
                            ->required()
                            ->rows(4)
                            ->maxLength(5000),
                    ])
                    ->action(function (array $data): void {
                        $ticket = $this->getOwnerRecord();
                        SupportMessage::create([
                            'support_ticket_id' => $ticket->id,
                            'author_type' => 'system_admin',
                            'author_id' => auth()->id(),
                            'body' => $data['body'],
                        ]);
                        // اگر وضعیت در انتظارِ مشتری بود، باز کن.
                        if ($ticket->status === 'pending') {
                            $ticket->update(['status' => 'open']);
                        }
                        Notification::make()->title('پاسخ ثبت شد.')->success()->send();
                    }),
            ]);
    }
}
