import { createContext, useCallback, useContext, useEffect, useMemo, useState, type ReactNode } from 'react';
import { api, type Envelope } from './api';

/**
 * سیستمِ ترجمهٔ سبکِ React — مصرف‌کنندهٔ فایل‌های زبانِ Laravel.
 *
 * منبعِ متن: `lang/{locale}/ui.php` در بک‌اند → نقطهٔ پایانیِ
 * `GET /api/v1/translations/{locale}` → JSON تو در تو.
 *
 * استفاده:
 *   const { t, locale, setLocale } = useI18n();
 *   t('common.save')                            // → «ذخیره»
 *   t('chat.online_count', { n: 5 })            // → «۵ آنلاین» (interpolation)
 *   t('tasks.empty_list')                       // در صورت نبود کلید، خودِ کلید
 *
 * Fallback:
 *   1) متادیتای ذخیره‌شده در localStorage (پاسخ سریع پیش از fetch)
 *   2) درخواست به API و کش
 *   3) کلیدِ خام برای جلوگیری از crash
 */

export type Locale = 'fa' | 'en';

interface TranslationsPayload {
  locale: Locale;
  direction: 'rtl' | 'ltr';
  fallback: string;
  /** ساختارِ تو در تو از کلیدها و مقادیر. */
  translations: Record<string, unknown>;
}

interface I18nContextValue {
  locale: Locale;
  direction: 'rtl' | 'ltr';
  /** ترجمهٔ یک کلید با interpolation اختیاری. */
  t: (key: string, params?: Record<string, string | number>) => string;
  /** تغییرِ زبان — هم در state و هم در پروفایلِ کاربرِ احرازشده. */
  setLocale: (next: Locale) => Promise<void>;
  /** وضعیتِ بارگذاریِ ترجمه‌ها. */
  ready: boolean;
}

const I18nContext = createContext<I18nContextValue | null>(null);
const STORAGE_KEY = 'mizito_i18n';
const DEFAULT_LOCALE: Locale = 'fa';

interface CachedPayload {
  locale: Locale;
  direction: 'rtl' | 'ltr';
  translations: Record<string, unknown>;
  cachedAt: number;
}

function loadCache(): CachedPayload | null {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    return raw ? (JSON.parse(raw) as CachedPayload) : null;
  } catch {
    return null;
  }
}

function saveCache(p: CachedPayload): void {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(p));
  } catch {
    /* storage پر است — نادیده می‌گیریم */
  }
}

/** خواندنِ یک مسیرِ نقطه‌جدا از شیء تو در تو. */
function readPath(obj: Record<string, unknown>, key: string): string | null {
  const parts = key.split('.');
  let cursor: unknown = obj;
  for (const p of parts) {
    if (typeof cursor !== 'object' || cursor === null) return null;
    cursor = (cursor as Record<string, unknown>)[p];
  }
  return typeof cursor === 'string' ? cursor : null;
}

/** جایگزینیِ `:name` و `{name}` با مقادیرِ params. */
function interpolate(text: string, params?: Record<string, string | number>): string {
  if (!params) return text;
  return text
    .replace(/:(\w+)/g, (_, k) => (k in params ? String(params[k]) : `:${k}`))
    .replace(/\{(\w+)\}/g, (_, k) => (k in params ? String(params[k]) : `{${k}}`));
}

export function I18nProvider({ children }: { children: ReactNode }) {
  const cached = loadCache();
  const [locale, setLocaleState] = useState<Locale>(cached?.locale ?? DEFAULT_LOCALE);
  const [direction, setDirection] = useState<'rtl' | 'ltr'>(cached?.direction ?? 'rtl');
  const [translations, setTranslations] = useState<Record<string, unknown>>(cached?.translations ?? {});
  const [ready, setReady] = useState<boolean>(cached !== null);

  const fetchTranslations = useCallback(async (l: Locale) => {
    try {
      const res = await api.get<Envelope<TranslationsPayload>>(`/translations/${l}`);
      const data = res.data.data;
      if (!data) return;
      setTranslations(data.translations ?? {});
      setDirection(data.direction);
      saveCache({
        locale: data.locale,
        direction: data.direction,
        translations: data.translations,
        cachedAt: Date.now(),
      });
      // اعمالِ dir روی <html> برای استایلِ سراسری
      document.documentElement.setAttribute('lang', data.locale);
      document.documentElement.setAttribute('dir', data.direction);
    } finally {
      setReady(true);
    }
  }, []);

  useEffect(() => {
    void fetchTranslations(locale);
  }, [locale, fetchTranslations]);

  const setLocale = useCallback(async (next: Locale): Promise<void> => {
    if (next === locale) return;
    setLocaleState(next);
    // در صورتِ احرازشده‌بودن، ذخیره روی پروفایل
    try {
      await api.put('/profile', { locale: next });
    } catch {
      /* در صفحاتِ guest، اندپوینت ۴۰۱ می‌دهد — مهم نیست */
    }
  }, [locale]);

  const t = useCallback((key: string, params?: Record<string, string | number>): string => {
    const found = readPath(translations, key);
    if (found === null) return key;
    return interpolate(found, params);
  }, [translations]);

  const value = useMemo<I18nContextValue>(
    () => ({ locale, direction, t, setLocale, ready }),
    [locale, direction, t, setLocale, ready],
  );

  return <I18nContext.Provider value={value}>{children}</I18nContext.Provider>;
}

export function useI18n(): I18nContextValue {
  const ctx = useContext(I18nContext);
  if (!ctx) {
    throw new Error('useI18n باید درونِ I18nProvider استفاده شود.');
  }
  return ctx;
}

/**
 * Hook کوتاهِ ترجمه — جایگزینِ سریعِ متون.
 *
 *   const t = useT();
 *   <button>{t('common.save')}</button>
 */
export function useT(): I18nContextValue['t'] {
  return useI18n().t;
}
