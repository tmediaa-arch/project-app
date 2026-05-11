import axios, { type AxiosError } from 'axios';

const TOKEN_KEY = 'mizito_token';

/** نگه‌داریِ توکنِ JWT در localStorage. */
export const tokenStore = {
  get: (): string | null => localStorage.getItem(TOKEN_KEY),
  set: (t: string): void => localStorage.setItem(TOKEN_KEY, t),
  clear: (): void => localStorage.removeItem(TOKEN_KEY),
};

/** کلاینتِ API — همهٔ درخواست‌ها به api/v1 با توکنِ Bearer. */
export const api = axios.create({
  baseURL: '/api/v1',
  headers: { Accept: 'application/json' },
});

api.interceptors.request.use((config) => {
  const token = tokenStore.get();
  if (token) {
    config.headers.set('Authorization', `Bearer ${token}`);
  }
  return config;
});

/** پوششِ استانداردِ پاسخِ API. */
export interface Envelope<T = unknown> {
  success: boolean;
  message: string;
  data?: T;
  errors?: Record<string, string[]>;
}

/** پیامِ خطای یک پاسخِ ناموفق را استخراج می‌کند. */
export function apiError(err: unknown): string {
  const e = err as AxiosError<Envelope>;
  return e.response?.data?.message ?? 'خطا در ارتباط با سرور.';
}

/** خطاهای اعتبارسنجیِ فیلدبه‌فیلد (پاسخِ ۴۲۲). */
export function fieldErrors(err: unknown): Record<string, string[]> {
  const e = err as AxiosError<Envelope>;
  return e.response?.data?.errors ?? {};
}

/**
 * بازسازیِ متادیتای محدودیتِ پلن از پاسخِ ۴۰۲.
 *
 * اندپوینت‌هایی که با کدِ ۴۰۲ پاسخ می‌دهند یک `data` ساختاریافته با کلیدِ
 * `reason` ارسال می‌کنند: `plan_feature_missing`، `plan_user_limit_reached`،
 * `plan_storage_quota_exceeded`. UI می‌تواند از این برای نمایشِ مودالِ
 * ارتقا استفاده کند.
 */
export interface PlanRestriction {
  reason: 'plan_feature_missing' | 'plan_user_limit_reached' | 'plan_storage_quota_exceeded';
  feature_key?: string;
  current_plan?: string | null;
  limit?: number;
  current?: number;
  quota_bytes?: number;
  used_bytes?: number;
}

export function planRestriction(err: unknown): PlanRestriction | null {
  const e = err as AxiosError<Envelope<PlanRestriction>>;
  if (e.response?.status !== 402) return null;
  const data = e.response.data?.data;
  if (!data || typeof data !== 'object' || !('reason' in data)) return null;
  return data;
}
