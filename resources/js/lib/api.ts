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
