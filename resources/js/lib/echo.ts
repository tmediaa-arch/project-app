import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { api } from '@/lib/api';

/**
 * کلاینتِ WebSocket برای چتِ بی‌درنگ (Laravel Reverb).
 *
 * احرازِ کانال از مسیرِ مستأجرِ /api/v1/broadcasting/auth انجام می‌شود؛
 * چون از همان نمونهٔ axios استفاده می‌کنیم، توکنِ JWT خودکار افزوده می‌شود.
 * اگر کلیدِ Reverb تنظیم نشده باشد، realtime غیرفعال می‌ماند و چت بدون
 * بی‌درنگ‌بودن کار می‌کند.
 */

(window as unknown as { Pusher: typeof Pusher }).Pusher = Pusher;

const KEY = import.meta.env.VITE_REVERB_APP_KEY as string | undefined;

export const realtimeEnabled = Boolean(KEY);

export const echo: Echo<'reverb'> | null = realtimeEnabled
  ? new Echo({
      broadcaster: 'reverb',
      key: KEY,
      wsHost: import.meta.env.VITE_REVERB_HOST as string | undefined,
      wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 80),
      wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 443),
      forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
      enabledTransports: ['ws', 'wss'],
      authorizer: (channel) => ({
        authorize: (socketId, callback) => {
          api
            .post<{ auth: string; channel_data?: string }>(
              '/broadcasting/auth',
              { socket_id: socketId, channel_name: channel.name },
            )
            .then((r) => callback(null, r.data))
            .catch((e) => callback(e instanceof Error ? e : new Error('احرازِ کانال ناموفق بود.'), null));
        },
      }),
    })
  : null;
