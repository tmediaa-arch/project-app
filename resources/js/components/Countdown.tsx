import { useEffect, useState } from 'react';
import { faNum } from '@/lib/format';

/**
 * نمایشگرِ شمارش‌معکوسِ اعتبارِ کد OTP.
 *
 * در پایانِ زمان دکمهٔ «درخواست مجدد» فعال می‌شود.
 */
export function Countdown({ seconds, onExpire, onResend, label = 'اعتبار کد', resendLabel = 'درخواست مجدد کد' }: {
  seconds: number;
  onExpire?: () => void;
  onResend?: () => void;
  label?: string;
  resendLabel?: string;
}) {
  const [remaining, setRemaining] = useState(seconds);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    setRemaining(seconds);
  }, [seconds]);

  useEffect(() => {
    if (remaining <= 0) {
      onExpire?.();
      return;
    }
    const t = window.setInterval(() => setRemaining((s) => Math.max(0, s - 1)), 1000);
    return () => window.clearInterval(t);
  }, [remaining, onExpire]);

  const mm = String(Math.floor(remaining / 60)).padStart(2, '0');
  const ss = String(remaining % 60).padStart(2, '0');

  async function resend(): Promise<void> {
    if (!onResend || busy) return;
    setBusy(true);
    try {
      await onResend();
      setRemaining(seconds);
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="acount">
      <span>
        {label}: <span className="cd">{faNum(mm)}:{faNum(ss)}</span>
      </span>
      {onResend ? (
        <button
          type="button"
          className="alink"
          onClick={() => void resend()}
          disabled={remaining > 0 || busy}
          style={{ opacity: remaining > 0 ? 0.5 : 1, cursor: remaining > 0 ? 'not-allowed' : 'pointer' }}
        >
          {busy ? 'در حال ارسال…' : resendLabel}
        </button>
      ) : null}
    </div>
  );
}
