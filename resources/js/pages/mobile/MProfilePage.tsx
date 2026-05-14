import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useI18n, useT, type Locale } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative, initials } from '@/lib/format';

export function MProfilePage() {
  const { user, refreshUser, logout } = useAuth();
  const { locale, setLocale } = useI18n();
  const t = useT();
  const navigate = useNavigate();
  const [tab, setTab] = useState<'identity' | 'security' | 'language'>('identity');
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  if (!user) {
    return <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>;
  }

  return (
    <>
      <div style={{ padding: 18, background: 'var(--paper)', borderBottom: '1px solid var(--rule)' }} className="anim-fade-up">
        <div style={{ display: 'flex', alignItems: 'center', gap: 14 }}>
          <span style={{
            width: 64, height: 64, borderRadius: '50%', background: 'var(--accent)',
            color: '#fff', display: 'grid', placeItems: 'center', fontSize: 22, fontWeight: 600,
          }}>
            {initials(user.full_name)}
          </span>
          <div style={{ flex: 1, minWidth: 0 }}>
            <div style={{ fontSize: 16, fontWeight: 600 }}>{user.full_name}</div>
            <div style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)', marginTop: 3 }}>{user.mobile}</div>
            {user.email ? <div style={{ fontSize: 11, color: 'var(--ink-3)' }}>{user.email}</div> : null}
          </div>
        </div>
      </div>

      <div className="m-tabs">
        <button className={tab === 'identity' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('identity')}>
          {t('profile.tab_general')}
        </button>
        <button className={tab === 'security' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('security')}>
          {t('profile.tab_security')}
        </button>
        <button className={tab === 'language' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('language')}>
          زبان
        </button>
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'identity' ? <IdentityTab onSaved={(msg) => { flash(msg); void refreshUser(); }} /> : null}
        {tab === 'security' ? <SecurityTab flash={flash} /> : null}
        {tab === 'language' ? (
          <div className="m-list">
            {(['fa', 'en'] as Locale[]).map((code) => (
              <div className="m-row" key={code} onClick={() => void setLocale(code)}>
                <span className="mr-ic"><Icon name="info" size={18} /></span>
                <div className="mr-x">
                  <div className="mr-t">{code === 'fa' ? 'فارسی' : 'English'}</div>
                  <div className="mr-s">{code === 'fa' ? 'راست‌چین' : 'Left-to-right'}</div>
                </div>
                {locale === code ? <Icon name="check" size={16} /> : null}
              </div>
            ))}
          </div>
        ) : null}
      </div>

      <div className="m-pad">
        <button
          className="m-btn block"
          style={{ borderColor: 'var(--warn)', color: 'var(--warn)' }}
          onClick={async () => {
            if (!window.confirm('خروج از حساب؟')) return;
            await logout();
            navigate('/login', { replace: true });
          }}
        >
          <Icon name="logout" size={14} /> {t('profile.logout_action')}
        </button>
      </div>

      <div style={{ height: 80 }} />

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

function IdentityTab({ onSaved }: { onSaved: (msg: string) => void }) {
  const { user } = useAuth();
  const [firstName, setFirstName] = useState(user?.first_name ?? '');
  const [lastName, setLastName] = useState(user?.last_name ?? '');
  const [email, setEmail] = useState(user?.email ?? '');
  const [busy, setBusy] = useState(false);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      await api.put('/profile', { first_name: firstName, last_name: lastName, email: email || null });
      onSaved('پروفایل به‌روزرسانی شد.');
    } catch (e) { onSaved(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-field">
        <label>نام</label>
        <input value={firstName} onChange={(e) => setFirstName(e.target.value)} />
      </div>
      <div className="m-field">
        <label>نام خانوادگی</label>
        <input value={lastName} onChange={(e) => setLastName(e.target.value)} />
      </div>
      <div className="m-field">
        <label>ایمیل</label>
        <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="name@example.com" />
      </div>
      <div className="m-pad">
        <button className="m-btn primary block" disabled={busy} onClick={() => void save()}>
          {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
        </button>
      </div>
    </>
  );
}

interface LoginAudit { id: number; ip_address: string | null; successful: boolean; created_at: string | null }

function SecurityTab({ flash }: { flash: (t: string) => void }) {
  const { user, refreshUser } = useAuth();
  const [history, setHistory] = useState<LoginAudit[] | null>(null);
  const [twoFactor, setTwoFactor] = useState(user?.two_factor_enabled ?? false);

  useEffect(() => {
    api.get<Envelope<LoginAudit[]>>('/profile/login-history')
      .then((r) => setHistory(r.data.data ?? []))
      .catch(() => setHistory([]));
  }, []);

  async function toggle2FA(): Promise<void> {
    const next = !twoFactor;
    setTwoFactor(next);
    try {
      await api.put('/profile/two-factor', { enabled: next });
      await refreshUser();
      flash(next ? '۲FA فعال شد.' : '۲FA غیرفعال شد.');
    } catch (e) {
      setTwoFactor(!next);
      flash(apiError(e));
    }
  }

  return (
    <>
      <div className="m-list">
        <div className="m-row">
          <span className="mr-ic"><Icon name="flag" size={18} /></span>
          <div className="mr-x">
            <div className="mr-t">احراز دومرحله‌ای</div>
            <div className="mr-s">پس از رمز، کد پیامکی</div>
          </div>
          <button
            className="m-icon-btn"
            onClick={() => void toggle2FA()}
            style={{ width: 42, height: 26, padding: 0, borderRadius: 13, background: twoFactor ? 'var(--ok)' : 'var(--rule-strong)', border: 'none', position: 'relative' }}
          >
            <span style={{
              position: 'absolute', top: 3, [twoFactor ? 'left' : 'right' as 'left']: 3,
              width: 20, height: 20, borderRadius: '50%', background: '#fff', transition: 'all 180ms',
            } as React.CSSProperties} />
          </button>
        </div>
      </div>

      <div className="m-section-h">سابقهٔ ورود</div>
      <div className="m-list anim-stagger">
        {history === null ? <SkeletonRows count={3} height={42} /> : history.length === 0 ? (
          <div className="m-empty" style={{ padding: 20 }}>سابقه‌ای یافت نشد.</div>
        ) : history.map((h) => (
          <div className="m-row" key={h.id}>
            <span style={{
              width: 8, height: 8, borderRadius: '50%',
              background: h.successful ? 'var(--ok)' : 'var(--warn)',
            }} />
            <div className="mr-x">
              <div className="mr-t" style={{ fontSize: 12 }}>{h.successful ? 'ورود موفق' : 'تلاش ناموفق'} · {h.ip_address ?? '—'}</div>
            </div>
            <span className="mr-r">{faRelative(h.created_at)}</span>
          </div>
        ))}
      </div>
    </>
  );
}
