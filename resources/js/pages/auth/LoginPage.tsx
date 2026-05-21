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
            <button type="button" className="eye" onClick={() => setShowPass((v) => !v)}>
              {showPass ? 'پنهان' : 'نمایش'}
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
