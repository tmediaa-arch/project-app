import { useEffect, useState } from 'react';

/**
 * هوک وضعیتِ اتصالِ شبکه — مبتنی بر navigator.onLine + رویدادهای online/offline.
 * مقدارها: 'online' | 'offline' | 'connecting' (در آغازِ بارگذاریِ بدون پاسخ).
 */
export function useConnectionState(): 'online' | 'offline' {
  const initial = typeof navigator !== 'undefined' && 'onLine' in navigator ? navigator.onLine : true;
  const [online, setOnline] = useState<boolean>(initial);

  useEffect(() => {
    function on(): void { setOnline(true); }
    function off(): void { setOnline(false); }
    window.addEventListener('online', on);
    window.addEventListener('offline', off);
    return () => {
      window.removeEventListener('online', on);
      window.removeEventListener('offline', off);
    };
  }, []);

  return online ? 'online' : 'offline';
}
