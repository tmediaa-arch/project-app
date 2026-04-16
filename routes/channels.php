<?php

declare(strict_types=1);

use App\Models\Tenant\Conversation;
use Illuminate\Support\Facades\Broadcast;

/*
| کانالِ خصوصیِ هر گفتگوی چت.
|
| نامِ کانال با کلیدِ مستأجر فضای‌نام‌بندی می‌شود؛ درخواستِ احرازِ کانال
| روی مسیرِ مستأجر اجرا می‌شود، پس پایگاه‌دادهٔ مستأجرِ درست فعال است و
| تنها کافی است عضویتِ کاربر در گفتگو بررسی شود.
*/
Broadcast::channel('tenant.{tenantKey}.conversation.{conversation}', function ($user, string $tenantKey, int $conversation): bool {
    return Conversation::whereKey($conversation)
        ->whereHas('members', fn ($q) => $q->whereKey($user->id))
        ->exists();
});
