import { type FormEvent, useState } from 'react';
import { Navigate, useLocation, useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth, type User } from '@/lib/auth';
import { AuthShell } from '@/components/AuthShell';
import { OtpInput } from '@/components/OtpInput';
import { Countdown } from '@/components/Countdown';

interface TokenPayload {
  access_token: string;
  user: User;
}

export function TwoFactorPage() {
  const navigate = useNavigate();
  const location = useLocation();
  const { setSession } = useAuth();
  const mobile = (location.state as { mobile?: string } | null)?.mobile;
  const [code, setCode] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  if (!mobile) {
    return <Navigate to="/login" replace />;
  }

  const masked = mobile.replace(/(\d{4})\d+(\d{4})/, '$1•••$2');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const res = await api.post<Envelope<TokenPayload>>('/auth/two-factor', { mobile, code });
      const data = res.data.data;
      if (data?.access_token && data.user) {
        setSession(data.access_token, data.user);
        navigate('/', { replace: true });
      }
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function resend(): Promise<void> {
    try {
      await api.post('/auth/resend-otp', { mobile, purpose: 'two_factor' });
    } catch (err) {
      setError(apiError(err));
    }
  }

  return (
    <AuthShell
      pre="امنیت"
      title="تأیید دومرحله‌ای"
      desc="برای این حساب ورود دومرحله‌ای فعال است. کد یک‌بارمصرف پیامک‌شده را وارد کنید."
      footer={
        <button type="button" className="alink" onClick={() => navigate('/login')}>
          بازگشت به صفحهٔ ورود
        </button>
      }
    >
      <form className="abody" onSubmit={submit}>
        <div className="anotice ok">
          کد ۶ رقمی به شمارهٔ <b>{masked}</b> پیامک شد.
        </div>
        {error ? <div className="anotice warn">{error}</div> : null}
        <div className="afield">
          <label>
            کد تأیید <span className="req">*</span>
          </label>
          <OtpInput value={code} onChange={setCode} />
        </div>
        <Countdown seconds={120} onResend={resend} />
        <button className="abtn anim-press" type="submit" disabled={busy || code.length < 6}>
          {busy ? 'در حال بررسی…' : 'ورود به داشبورد'}
        </button>
      </form>
    </AuthShell>
  );
}
