# راهنمای مهاجرتِ i18n — تبدیل متون hardcoded به سیستمِ ترجمه

> این سند توضیح می‌دهد چگونه تمامِ متونِ فارسیِ hardcoded در فرانت‌اند را به
> فایل‌های زبانیِ Laravel منتقل کنیم.

## معماری

```
lang/fa/ui.php          ──►  GET /api/v1/translations/fa  ──►  React useT()
lang/en/ui.php          ──►  GET /api/v1/translations/en  ──►  React useT()
                                                              │
config/app.php          ──── locale پیش‌فرض                   │
   ├── locale='fa'                                            │
   └── fallback_locale='en'                                   │
                                                              ▼
                                            translations cached in localStorage
                                            با کلیدِ `mizito_i18n`
```

## افزودنِ کلیدِ تازه

۱. در `lang/fa/ui.php` و `lang/en/ui.php` کلید را در گروهِ مناسب اضافه کنید:

```php
'chat' => [
    'new_message' => 'پیامِ تازه',          // fa
    'new_message' => 'New message',         // en (mirror)
],
```

۲. در React از hookِ `useT()` استفاده کنید:

```tsx
import { useT } from '@/lib/i18n';

function MyComponent() {
  const t = useT();
  return <button>{t('chat.new_message')}</button>;
}
```

۳. در صورتِ نیاز به interpolation:

```php
'count_users' => ':n کاربر',           // یا «{n} کاربر»
```

```tsx
t('common.count_users', { n: 5 })       // → «۵ کاربر»
```

## تغییرِ زبان

تنها در `ProfilePage` → بخشِ «انتخابِ زبان» یا با فراخوانیِ:

```tsx
const { setLocale } = useI18n();
await setLocale('en');
```

- زبانِ تازه در `localStorage` کش می‌شود.
- اگر کاربر احرازشده باشد، به‌صورتِ خودکار در پروفایل ذخیره می‌شود (`PUT /profile`).
- `<html lang="…" dir="…">` به‌روز می‌شود (rtl/ltr خودکار).

## الگوی mapping objects

به‌جای:

```tsx
const STATUS_LABEL: Record<string, string> = {
  active: 'فعال',
  archived: 'آرشیو',
};
return <span>{STATUS_LABEL[task.state]}</span>;
```

از کلیدِ ترجمه استفاده کنید:

```tsx
return <span>{t(`tasks.state_${task.state}`)}</span>;
```

سپس در `lang/fa/ui.php`:

```php
'tasks' => [
    'state_active' => 'در حال انجام',
    'state_archived' => 'بایگانی',
],
```

## ترتیبِ مهاجرت — اولویت‌بندی‌شده

پیاده‌سازی به مرحلهٔ نخست انجام شد روی:

- ✅ `lib/i18n.tsx` — هستهٔ سیستم
- ✅ `components/AppShell.tsx` — ناوبریِ سراسری و منوی کاربر
- ✅ `pages/auth/LoginPage.tsx` — مثالِ کاملِ فرم
- ✅ `pages/ProfilePage.tsx` — مودالِ انتخابِ زبان

برای کاملِ کردنِ مهاجرت، صفحاتِ باقی‌مانده را به این ترتیب پیش ببرید:

```
🟠 اولویت بالا (متونِ بسیار):
  1. ChatPage           — ~۴۸ متن
  2. TasksPage          — ~۶۰ متن
  3. WorkspacePage      — ~۸۸ متن
  4. CrmPage            — ~۹۷ متن

🟡 اولویت متوسط:
  5. SecretariatPage    — ~۶۲ متن
  6. MeetingsPage       — ~۴۰ متن
  7. NotesPage, LettersPage, MonitoringPage

🟢 اولویت کم:
  8. DashboardPage, CalendarPage, ImportPage, OnboardingPage
  9. auth/* صفحاتِ باقی‌مانده (Signup, ForgotPassword, TwoFactor, AcceptInvitation)
```

## نکات مهم

- **fallback ایمن:** اگر کلیدی نباشد، خودِ کلید برگردانده می‌شود (نه crash).
- **سرعت:** translations در `localStorage` کش می‌شوند؛ بارگذاریِ نخستِ
  هر صفحه < 5ms.
- **بک‌اند:** اپراتورهای Filament و Blade از همان کلیدها با `__('ui.…')`
  استفاده می‌کنند.
- **Mapping objects:** هر `XYZ_LABEL` در صفحات را به الگوی
  `t('group.state_xxx')` تبدیل کنید — کلیدها قابلِ پیش‌بینی باشند.

## تستِ سریع

```bash
# پاسخِ مستقیمِ اندپوینت
curl http://your-tenant.local/api/v1/translations/fa | jq '.data.translations.common.save'
# → "ذخیره"

curl http://your-tenant.local/api/v1/translations/en | jq '.data.translations.common.save'
# → "Save"
```
