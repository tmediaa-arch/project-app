import { useEffect, useRef, useState, type FormEvent } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useI18n, useT, type Locale } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { OtpInput } from '@/components/OtpInput';
import { faRelative, initials } from '@/lib/format';

interface LoginAudit { id: number; ip_address: string | null; successful: boolean; created_at: string | null }
interface ActiveSession {
  id: string;
  device_label: string;
  ip_address: string | null;
  location: string | null;
  last_active_at: string | null;
  is_current: boolean;
}

export function MProfilePage() {
  const { user, refreshUser, logout } = useAuth();
  const { locale, setLocale } = useI18n();
  const t = useT();
  const navigate = useNavigate();
  const [tab, setTab] = useState<'identity' | 'security' | 'sessions' | 'language'>('identity');
  const [toast, setToast] = useState('');
  const [passwordOpen, setPasswordOpen] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  if (!user) {
    return <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>;
  }

  return (
    <>
      <ProfileHeader />

      <div className="m-tabs">
        <button className={tab === 'identity' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('identity')}>
          {t('profile.tab_general')}
        </button>
        <button className={tab === 'security' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('security')}>
          {t('profile.tab_security')}
        </button>
        <button className={tab === 'sessions' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('sessions')}>
          نشست‌ها
        </button>
        <button className={tab === 'language' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('language')}>
          زبان
        </button>
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'identity' ? (
          <IdentityTab onSaved={(msg) => { flash(msg); void refreshUser(); }} />
        ) : null}
        {tab === 'security' ? (
          <SecurityTab
            flash={flash}
            onOpenPassword={() => setPasswordOpen(true)}
            onOpenMobile={() => setMobileOpen(true)}
          />
        ) : null}
        {tab === 'sessions' ? <SessionsTab flash={flash} /> : null}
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

      {passwordOpen ? (
        <MPasswordSheet onClose={() => setPasswordOpen(false)} onSaved={() => { setPasswordOpen(false); flash('رمز تغییر کرد.'); }} flash={flash} />
      ) : null}
      {mobileOpen ? (
        <MMobileChangeSheet onClose={() => setMobileOpen(false)} onSaved={() => { setMobileOpen(false); void refreshUser(); flash('شماره تغییر کرد.'); }} flash={flash} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

function ProfileHeader() {
  const { user, refreshUser } = useAuth();
  const fileRef = useRef<HTMLInputElement | null>(null);
  const [uploading, setUploading] = useState(false);

  async function uploadAvatar(file: File): Promise<void> {
    const fd = new FormData();
    fd.append('avatar', file);
    setUploading(true);
    try {
      await api.post('/profile/avatar', fd);
      await refreshUser();
    } finally { setUploading(false); }
  }

  if (!user) return null;

  return (
    <div style={{ padding: 18, background: 'var(--paper)', borderBottom: '1px solid var(--rule)' }} className="anim-fade-up">
      <div style={{ display: 'flex', alignItems: 'center', gap: 14 }}>
        <button onClick={() => fileRef.current?.click()} style={{
          position: 'relative', width: 64, height: 64, borderRadius: '50%',
          background: 'var(--accent)', color: '#fff', border: 'none', cursor: 'pointer',
          display: 'grid', placeItems: 'center', fontSize: 22, fontWeight: 600, padding: 0, overflow: 'hidden',
        }}>
          {user.avatar_path
            ? <img src={`/storage/${user.avatar_path}`} alt="" style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
            : initials(user.full_name)}
          {uploading ? <div className="sk" style={{ position: 'absolute', inset: 0 }} /> : null}
        </button>
        <input ref={fileRef} type="file" accept="image/*" style={{ display: 'none' }}
          onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadAvatar(f); e.target.value = ''; }} />
        <div style={{ flex: 1, minWidth: 0 }}>
          <div style={{ fontSize: 16, fontWeight: 600 }}>{user.full_name}</div>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)', marginTop: 3 }}>{user.mobile}</div>
          {user.email ? <div style={{ fontSize: 11, color: 'var(--ink-3)' }}>{user.email}</div> : null}
        </div>
      </div>
    </div>
  );
}

const BACKGROUNDS = [
  { key: 'bg-1', style: 'linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))' },
  { key: 'bg-2', style: 'linear-gradient(135deg,oklch(0.88 0.05 150),oklch(0.82 0.06 170))' },
  { key: 'bg-3', style: 'linear-gradient(135deg,oklch(0.90 0.05 95),oklch(0.84 0.06 70))' },
  { key: 'bg-4', style: 'linear-gradient(135deg,oklch(0.88 0.05 20),oklch(0.82 0.06 350))' },
  { key: 'bg-5', style: 'linear-gradient(135deg,oklch(0.87 0.05 300),oklch(0.81 0.06 320))' },
];

function IdentityTab({ onSaved }: { onSaved: (msg: string) => void }) {
  const { user } = useAuth();
  const [firstName, setFirstName] = useState(user?.first_name ?? '');
  const [lastName, setLastName] = useState(user?.last_name ?? '');
  const [email, setEmail] = useState(user?.email ?? '');
  const [birthday, setBirthday] = useState(user?.birthday ?? '');
  const [statusMessage, setStatusMessage] = useState(user?.status_message ?? '');
  const [background, setBackground] = useState(
    (user as { background_preference?: string })?.background_preference ?? '',
  );
  const [busy, setBusy] = useState(false);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      await api.put('/profile', {
        first_name: firstName, last_name: lastName,
        email: email || null,
        birthday: birthday || null,
        status_message: statusMessage || null,
        background_preference: background || null,
      });
      onSaved('پروفایل به‌روزرسانی شد.');
    } catch (e) { onSaved(apiError(e)); }
    finally { setBusy(false); }
  }

  async function saveEmailNotification(enabled: boolean): Promise<void> {
    try {
      await api.put('/profile', { email_notifications_enabled: enabled });
      onSaved(enabled ? 'اعلانِ ایمیل فعال شد.' : 'اعلانِ ایمیل غیرفعال شد.');
    } catch (e) { onSaved(apiError(e)); }
  }

  return (
    <>
      <div className="m-field"><label>نام</label>
        <input value={firstName} onChange={(e) => setFirstName(e.target.value)} /></div>
      <div className="m-field"><label>نام خانوادگی</label>
        <input value={lastName} onChange={(e) => setLastName(e.target.value)} /></div>
      <div className="m-field"><label>ایمیل</label>
        <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="name@example.com" /></div>
      <div className="m-field"><label>تاریخ تولد</label>
        <JalaliDatePicker value={birthday} onChange={(v) => setBirthday(v ?? '')} /></div>
      <div className="m-field"><label>پیامِ وضعیت</label>
        <input value={statusMessage} onChange={(e) => setStatusMessage(e.target.value)} placeholder="مثلاً: در دسترس" /></div>

      <div className="m-section-h">پس‌زمینهٔ میزکار</div>
      <div style={{ display: 'flex', gap: 10, padding: '0 14px 14px', flexWrap: 'wrap' }}>
        {BACKGROUNDS.map((bg) => (
          <button key={bg.key} type="button" onClick={() => setBackground(bg.key)}
            style={{
              width: 56, height: 36, background: bg.style, border: 'none', cursor: 'pointer',
              outline: background === bg.key ? '2px solid var(--ink)' : 'none', outlineOffset: 2,
            }}
            aria-label={bg.key} />
        ))}
      </div>

      <div className="m-section-h">نوتیفیکیشن با ایمیل</div>
      <div className="m-list">
        <div className="m-row">
          <span className="mr-ic"><Icon name="letters" size={16} /></span>
          <div className="mr-x">
            <div className="mr-t">دریافتِ خلاصهٔ روزانه</div>
            <div className="mr-s">جایگزینِ push برای کاربرانِ iOS</div>
          </div>
          <button onClick={() => void saveEmailNotification(true)}
            className="m-btn sm">فعال</button>
        </div>
      </div>

      <div className="m-pad">
        <button className="m-btn primary block" disabled={busy} onClick={() => void save()}>
          {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
        </button>
      </div>
    </>
  );
}

function SecurityTab({ flash, onOpenPassword, onOpenMobile }: {
  flash: (t: string) => void;
  onOpenPassword: () => void;
  onOpenMobile: () => void;
}) {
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
          <button onClick={() => void toggle2FA()}
            style={{ width: 42, height: 26, padding: 0, borderRadius: 13, background: twoFactor ? 'var(--ok)' : 'var(--rule-strong)', border: 'none', position: 'relative', cursor: 'pointer' }}>
            <span style={{
              position: 'absolute', top: 3, [twoFactor ? 'left' : 'right' as 'left']: 3,
              width: 20, height: 20, borderRadius: '50%', background: '#fff', transition: 'all 180ms',
            } as React.CSSProperties} />
          </button>
        </div>
        <div className="m-row" onClick={onOpenPassword}>
          <span className="mr-ic"><Icon name="settings" size={18} /></span>
          <div className="mr-x"><div className="mr-t">تغییر رمز عبور</div></div>
          <Icon name="caret" size={14} />
        </div>
        <div className="m-row" onClick={onOpenMobile}>
          <span className="mr-ic"><Icon name="phone" size={18} /></span>
          <div className="mr-x">
            <div className="mr-t">تغییر شمارهٔ همراه</div>
            <div className="mr-s">{user?.mobile}</div>
          </div>
          <Icon name="caret" size={14} />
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

function SessionsTab({ flash }: { flash: (t: string) => void }) {
  const [sessions, setSessions] = useState<ActiveSession[] | null>(null);

  useEffect(() => {
    api.get<Envelope<ActiveSession[]>>('/profile/sessions')
      .then((r) => setSessions(r.data.data ?? []))
      .catch(() => setSessions([]));
  }, []);

  async function revoke(s: ActiveSession): Promise<void> {
    if (s.is_current) { flash('برای خروج از این نشست از خروج استفاده کنید.'); return; }
    try {
      await api.delete(`/profile/sessions/${s.id}`);
      setSessions((arr) => (arr ?? []).filter((x) => x.id !== s.id));
      flash('خروج انجام شد.');
    } catch (e) { flash(apiError(e)); }
  }

  if (sessions === null) return <div style={{ padding: 14 }}><SkeletonRows count={3} height={56} /></div>;
  if (sessions.length === 0) return <div className="m-empty">نشستِ فعالی نیست.</div>;

  return (
    <div className="m-list anim-stagger">
      {sessions.map((s) => (
        <div className="m-row" key={s.id}>
          <span className="mr-ic"><Icon name={s.device_label.toLowerCase().includes('android') || s.device_label.toLowerCase().includes('ios') ? 'phone' : 'monitor'} size={16} /></span>
          <div className="mr-x">
            <div className="mr-t">{s.device_label}</div>
            <div className="mr-s">{s.location ?? '—'} · {s.is_current ? 'هم‌اکنون' : faRelative(s.last_active_at)}</div>
          </div>
          {s.is_current ? (
            <span style={{ fontFamily: 'var(--mono)', fontSize: 10, background: 'var(--accent-soft)', color: 'var(--accent-ink)', padding: '3px 9px' }}>این نشست</span>
          ) : (
            <button className="m-btn sm" onClick={() => void revoke(s)}>خروج</button>
          )}
        </div>
      ))}
    </div>
  );
}

function MPasswordSheet({ onClose, onSaved, flash }: { onClose: () => void; onSaved: () => void; flash: (t: string) => void }) {
  const [current, setCurrent] = useState('');
  const [pwd, setPwd] = useState('');
  const [pwd2, setPwd2] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (pwd !== pwd2) { flash('رمز و تکرارش یکسان نیست.'); return; }
    setBusy(true);
    try {
      await api.put('/profile/password', { current_password: current, password: pwd, password_confirmation: pwd2 });
      onSaved();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>تغییر رمز</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>رمز فعلی</label>
            <input type="password" value={current} onChange={(e) => setCurrent(e.target.value)} /></div>
          <div className="m-field"><label>رمز جدید</label>
            <input type="password" value={pwd} onChange={(e) => setPwd(e.target.value)} /></div>
          <div className="m-field"><label>تکرار رمز جدید</label>
            <input type="password" value={pwd2} onChange={(e) => setPwd2(e.target.value)} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !current || pwd.length < 8 || pwd !== pwd2}>
              {busy ? '…' : 'تغییر رمز'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

function MMobileChangeSheet({ onClose, onSaved, flash }: { onClose: () => void; onSaved: () => void; flash: (t: string) => void }) {
  const [step, setStep] = useState<1 | 2>(1);
  const [newMobile, setNewMobile] = useState('');
  const [code, setCode] = useState('');
  const [busy, setBusy] = useState(false);

  async function request(): Promise<void> {
    if (!newMobile.trim()) return;
    setBusy(true);
    try {
      await api.post('/profile/mobile/request', { new_mobile: newMobile });
      setStep(2);
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function confirm(): Promise<void> {
    if (code.length < 6) return;
    setBusy(true);
    try {
      await api.post('/profile/mobile/confirm', { new_mobile: newMobile, code });
      onSaved();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>تغییر شمارهٔ همراه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <div className="m-dbody">
          {step === 1 ? (
            <>
              <div className="m-field"><label>شمارهٔ تازه</label>
                <input value={newMobile} onChange={(e) => setNewMobile(e.target.value)} inputMode="tel" placeholder="۰۹..." /></div>
              <div style={{ padding: 14 }}>
                <button className="m-btn primary block" disabled={busy || !newMobile.trim()} onClick={() => void request()}>
                  {busy ? '…' : 'درخواست کد'}
                </button>
              </div>
            </>
          ) : (
            <>
              <div className="m-pad"><div className="anotice ok">کد به <b>{newMobile}</b> ارسال شد.</div></div>
              <div className="m-field"><label>کد ۶ رقمی</label>
                <OtpInput value={code} onChange={setCode} /></div>
              <div style={{ padding: 14 }}>
                <button className="m-btn primary block" disabled={busy || code.length < 6} onClick={() => void confirm()}>
                  {busy ? '…' : 'تغییر شماره'}
                </button>
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}
