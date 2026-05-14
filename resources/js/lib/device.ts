import { useEffect, useState } from 'react';

/**
 * تشخیصِ کلاسِ دستگاه براساس عرضِ نمایش.
 *
 * نقاطِ شکست:
 *  - mobile  : < 760px   (موبایل و تبلت در حالتِ portrait کوچک)
 *  - tablet  : 760–1024  (تبلت و دکستاپِ کوچک — همان دکستاپ با drawer)
 *  - desktop : ≥ 1024px  (دکستاپ تمام‌اندازه)
 *
 * تنها mobile به اپلیکیشنِ موبایلیِ مجزا هدایت می‌شود. tablet و desktop
 * هر دو نسخهٔ دکستاپ را با تطبیق‌های CSS می‌گیرند.
 */
export type DeviceClass = 'mobile' | 'tablet' | 'desktop';

const MOBILE_MAX = 760;
const TABLET_MAX = 1024;

function detect(): DeviceClass {
  if (typeof window === 'undefined') return 'desktop';
  const w = window.innerWidth;
  if (w < MOBILE_MAX) return 'mobile';
  if (w < TABLET_MAX) return 'tablet';
  return 'desktop';
}

/**
 * Hook با subscriptionِ resize — به‌محضِ تغییرِ اندازه، صفحه بازرندر می‌شود.
 * برای جلوگیری از flicker اولیه، با مقدارِ واقعی initialize می‌شود.
 */
export function useDeviceClass(): DeviceClass {
  const [device, setDevice] = useState<DeviceClass>(detect);

  useEffect(() => {
    const onResize = (): void => {
      const next = detect();
      setDevice((prev) => (prev === next ? prev : next));
    };
    window.addEventListener('resize', onResize, { passive: true });
    window.addEventListener('orientationchange', onResize, { passive: true });
    return () => {
      window.removeEventListener('resize', onResize);
      window.removeEventListener('orientationchange', onResize);
    };
  }, []);

  return device;
}

/** میان‌بر — آیا کاربر روی موبایل است؟ */
export function useIsMobile(): boolean {
  return useDeviceClass() === 'mobile';
}
