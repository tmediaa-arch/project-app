import { type FormEvent, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth, type User } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { AuthShell } from '@/components/AuthShell';

interface LoginPayload {
  requires_two_factor?: boolean;
  access_token?: string;
  user?: User;
}

export function LoginPage() {
  const navigate = useNavigate();
  const { setSession } = useAuth();
  const t = useT();
  const [mobile, setMobile] = useState('');
  const [password, setPassword] = useState('');
  const [remember, setRemember] = useState(true);
  const [showPass, setShowPass] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const res = await api.post<Envelope<LoginPayload>>('/auth/login', { mobile, password });
      const data = res.data.data;
      if (data?.requires_two_factor) {
        navigate('/two-factor', { state: { mobile } });
        return;
      }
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

  return (
    <AuthShell
      pre={t('auth.enter_account')}
      title={t('auth.login_title')}
      desc={t('auth.login_desc')}
      footer={
        <span style={{ fontFamily: 'var(--mono)', fontSize: '10px' }}>
          {t('auth.no_account')}
          <button type="button" className="alink" style={{ marginInlineStart: 6 }} onClick={() => navigate('/signup')}>
            {t('auth.sign_up')}
          </button>
        </span>
      }
    >
      <form className="abody" onSubmit={submit}>
        {error ? <div className="anotice warn">{error}</div> : null}
        <div className="afield">
          <label>
            {t('auth.mobile')} <span className="req">*</span>
          </label>
          <div className="ainput">
            <span className="pfx">+۹۸</span>
            <input
              value={mobile}
              onChange={(e) => setMobile(e.target.value)}
              inputMode="tel"
              placeholder="۹۱۲ ۱۱۱ ۲۲۳۳"
              autoFocus
            />
          </div>
        </div>
        <div className="afield">
          <label>
            {t('auth.password')} <span className="req">*</span>
          </label>
          <div className="ainput">
            <input
              type={showPass ? 'text' : 'password'}
              value={password}
              onChange={(e) => setPassword(e.target.value)}
            />
            <button
              type="button"
              className="eye"
              onClick={() => setShowPass((v) => !v)}
              aria-label={showPass ? 'پنهان کردنِ رمز' : 'نمایش رمز'}
            >
              {showPass ? (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.83 21.83 0 0 1 5.06-6.06" />
                  <path d="M9.9 4.24A10.93 10.93 0 0 1 12 4c7 0 11 8 11 8a21.77 21.77 0 0 1-3.17 4.19" />
                  <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                  <path d="M1 1l22 22" />
                </svg>
              ) : (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              )}
            </button>
          </div>
        </div>
        <div className="arow-between">
          <label className={remember ? 'acheck on' : 'acheck'} onClick={() => setRemember((v) => !v)}>
            <span className="cb" />
            {t('auth.remember_me')}
          </label>
          <button type="button" className="alink" onClick={() => navigate('/forgot-password')}>
            {t('auth.forgot')}
          </button>
        </div>
        <button className="abtn anim-press no-busy-icon" type="submit" disabled={busy} aria-busy={busy}>
          {busy ? t('auth.login_in_progress') : t('auth.login_btn')}
        </button>
      </form>
    </AuthShell>
  );
}
