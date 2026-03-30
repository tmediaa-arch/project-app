const FA_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

/** ارقام لاتین را به فارسی تبدیل می‌کند. */
export function faNum(input: number | string): string {
  return String(input).replace(/\d/g, (d) => FA_DIGITS[Number(d)]);
}

/** فاصلهٔ زمانیِ نسبی به فارسی. */
export function faRelative(iso: string | null | undefined): string {
  if (!iso) return '—';
  const diff = Date.now() - new Date(iso).getTime();
  const min = Math.floor(diff / 60000);
  if (min < 1) return 'هم‌اکنون';
  if (min < 60) return `${faNum(min)} دقیقه پیش`;
  const hr = Math.floor(min / 60);
  if (hr < 24) return `${faNum(hr)} ساعت پیش`;
  const day = Math.floor(hr / 24);
  if (day < 30) return `${faNum(day)} روز پیش`;
  return `${faNum(Math.floor(day / 30))} ماه پیش`;
}

/** برچسبِ سررسید — «امروز»، «۳ روز تأخیر»، … */
export function faDueLabel(iso: string | null | undefined): string {
  if (!iso) return 'بدون سررسید';
  const diffDays = Math.floor((new Date(iso).getTime() - Date.now()) / 86400000);
  if (diffDays < -1) return `${faNum(Math.abs(diffDays))} روز تأخیر`;
  if (diffDays < 0) return 'دیروز';
  if (diffDays === 0) return 'امروز';
  if (diffDays === 1) return 'فردا';
  return `${faNum(diffDays)} روز دیگر`;
}

/** آیا امروز سالروزِ تولدِ این تاریخ است؟ (F-DASH-7) */
export function isBirthdayToday(birthday: string | null | undefined): boolean {
  if (!birthday) return false;
  const b = new Date(birthday);
  const now = new Date();
  return b.getMonth() === now.getMonth() && b.getDate() === now.getDate();
}

/** سرواژهٔ نام — برای آواتار. */
export function initials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean);
  if (parts.length === 0) return '؟';
  if (parts.length === 1) return parts[0].slice(0, 2);
  return parts[0].charAt(0) + '.' + parts[1].charAt(0);
}
