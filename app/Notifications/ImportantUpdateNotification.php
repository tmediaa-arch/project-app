<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * نوتیفیکیشنِ نمونه برای اطلاع‌رسانیِ تغییراتِ مهم به کاربر — (آیتم #113).
 *
 * این کلاس روی هر دو کانال database و mail منتشر می‌شود. در صورتِ تنظیمِ
 * `notify_via_email=true` در پروفایلِ کاربر، ایمیل هم ارسال می‌شود.
 *
 * نمونهٔ استفاده:
 *   $user->notify(new ImportantUpdateNotification('سررسیدِ وظیفه', 'وظیفهٔ X فردا تمام می‌شود.', $url));
 */
class ImportantUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $subject,
        public readonly string $body,
        public readonly ?string $url = null,
    ) {}

    /** کانال‌های فعال — database همیشه، mail فقط در صورتِ تنظیم. */
    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if (! empty($notifiable->email) && ($notifiable->notify_via_email ?? false)) {
            $channels[] = 'mail';
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $m = (new MailMessage)
            ->subject($this->subject)
            ->greeting('سلام ' . trim(($notifiable->first_name ?? '') . ' ' . ($notifiable->last_name ?? '')))
            ->line($this->body);

        if ($this->url) {
            $m->action('مشاهده در میزکار', $this->url);
        }

        return $m->line('با تشکر — مدیریتِ پروژه تدبیر');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'subject' => $this->subject,
            'message' => $this->body,
            'url' => $this->url,
        ];
    }
}
