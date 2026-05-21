import { useEffect, useRef, useState, type FormEvent } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useI18n, type Locale } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative, initials } from '@/lib/format';
import '@css/pages/profile.css';

type Tab = 'general' | 'security' | 'email';

const BACKGROUNDS = [
  { key: 'bg-1', style: 'linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))' },
  { key: 'bg-2', style: 'linear-gradient(135deg,oklch(0.88 0.05 150),oklch(0.82 0.06 170))' },
  { key: 'bg-3', style: 'linear-gradient(135deg,oklch(0.90 0.05 95),oklch(0.84 0.06 70))' },
  { key: 'bg-4', style: 'linear-gradient(135deg,oklch(0.88 0.05 20),oklch(0.82 0.06 350))' },
  { key: 'bg-5', style: 'linear-gradient(135deg,oklch(0.87 0.05 300),oklch(0.81 0.06 320))' },
];

interface LoginAudit {
  id: number;
  ip_address: string | null;
  user_agent: string | null;
  successful: boolean;
  created_at: string | null;
}

interface ActiveSession {
  id: string;
  device_label: string;
  ip_address: string | null;
  location: string | null;
  last_active_at: string | null;
  is_current: boolean;
}

export function ProfilePage() {
  const { user, refreshUser, logout } = useAuth();
  const navigate = useNavigate();
  const [tab, setTab] = useState<Tab>('general');
  const [toast, setToast] = useState<{ text: string; warn?: boolean } | null>(null);
  const [muteUntil, setMuteUntil] = useState<string | null>(
    () => window.localStorage.getItem('notifications.muted_until'),
  );
  const [sessions, setSessions] = useState<ActiveSession[] | null>(null);

  // فیلدهای فرمِ هویت
  const [firstName, setFirstName] = useState('');
  const [lastName, setLastName] = useState('');
  const [birthday, setBirthday] = useState('');
  const [statusMessage, setStatusMessage] = useState('');
  const [background, setBackground] = useState('');
  const [email, setEmail] = useState('');
  const [twoFactor, setTwoFactor] = useState(false);
  const [savingProfile, setSavingProfile] = useState(false);
  const [savingEmail, setSavingEmail] = useState(false);

  const [passwordModal, setPasswordModal] = useState(false);
  const [mobileModal, setMobileModal] = useState(false);
  const [history, setHistory] = useState<LoginAudit[] | null>(null);
  const fileRef = useRef<HTMLInputElement | null>(null);

  useEffect(() => {
    if (!user) return;
    setFirstName(user.first_name);
    setLastName(user.last_name);
    setBirthday(user.birthday ?? '');
    setStatusMessage(user.status_message ?? '');
    setBackground((user as { background_preference?: string }).background_preference ?? '');
    setEmail(user.email ?? '');
    setTwoFactor(user.two_factor_enabled);
  }, [user]);

  useEffect(() => {
    if (tab !== 'security' || history !== null) return;
    api
      .get<Envelope<LoginAudit[]>>('/profile/login-history')
      .then((res) => setHistory(res.data.data ?? []))
      .catch(() => setHistory([]));
  }, [tab, history]);

  useEffect(() => {
    if (tab !== 'security' || sessions !== null) return;
    api
      .get<Envelope<ActiveSession[]>>('/profile/sessions')
      .then((res) => setSessions(res.data.data ?? []))
      .catch(() => setSessions([]));
  }, [tab, sessions]);

  async function revokeSession(s: ActiveSession): Promise<void> {
    if (s.is_current) {
      flash('برای خروج از این نشست از گزینهٔ «خروج از حساب» استفاده کنید.', true);
      return;
    }
    try {
      await api.delete(`/profile/sessions/${s.id}`);
      setSessions((arr) => (arr ?? []).filter((x) => x.id !== s.id));
      flash('از این دستگاه خارج شد.');
    } catch (err) {
      flash(apiError(err), true);
    }
  }

  function muteNotifications(hours: number): void {
    const until = new Date(Date.now() + hours * 3600 * 1000).toISOString();
    window.localStorage.setItem('notifications.muted_until', until);
    setMuteUntil(until);
    flash(`نوتیفیکیشن‌ها برای ${hours} ساعت موقتاً قطع شد.`);
  }

  function resumeNotifications(): void {
    window.localStorage.removeItem('notifications.muted_until');
    setMuteUntil(null);
    flash('نوتیفیکیشن‌ها مجدداً فعال شد.');
  }

  async function handleLogout(): Promise<void> {
    if (!window.confirm('از حسابِ کاربری خارج می‌شوید؟')) return;
    await logout();
    navigate('/login', { replace: true });
  }

  function flash(text: string, warn = false): void {
    setToast({ text, warn });
    window.setTimeout(() => setToast(null), 3200);
  }

  async function saveProfile(): Promise<void> {
    setSavingProfile(true);
    try {
      await api.put('/profile', {
        first_name: firstName,
        last_name: lastName,
        birthday: birthday || null,
        status_message: statusMessage || null,
        background_preference: background || null,
      });
      await refreshUser();
      flash('پروفایل به‌روزرسانی شد.');
    } catch (err) {
      flash(apiError(err), true);
    } finally {
      setSavingProfile(false);
    }
  }

  async function saveEmail(): Promise<void> {
    setSavingEmail(true);
    try {
      await api.put('/profile', { email: email || null });
      await refreshUser();
      flash('نشانی ایمیل ذخیره شد.');
    } catch (err) {
      flash(apiError(err), true);
    } finally {
      setSavingEmail(false);
    }
  }

  async function uploadAvatar(file: File): Promise<void> {
    const form = new FormData();
    form.append('avatar', file);
    try {
      await api.post('/profile/avatar', form);
      await refreshUser();
      flash('عکس پروفایل به‌روزرسانی شد.');
    } catch (err) {
      flash(apiError(err), true);
    }
  }

  async function toggleTwoFactor(): Promise<void> {
    const next = !twoFactor;
    setTwoFactor(next);
    try {
      await api.put('/profile/two-factor', { enabled: next });
      await refreshUser();
      flash(next ? 'احراز دومرحله‌ای فعال شد.' : 'احراز دومرحله‌ای غیرفعال شد.');
    } catch (err) {
      setTwoFactor(!next);
      flash(apiError(err), true);
    }
  }

  if (!user) {
    return <div className="screen-center"><div className="spinner" /></div>;
  }

  return (
    <div className="pg">
      <div className="pg-head">
        <h1>تنظیمات پروفایل</h1>
        <div className="sub">{user.full_name} · {user.mobile}</div>
      </div>

      <div className="ptile-row anim-stagger">
        {muteUntil && new Date(muteUntil) > new Date() ? (
          <button className="ptile anim-press" onClick={resumeNotifications}>
            <span className="pt-ic"><Icon name="bell" size={16} /></span>
            <div className="pt-t">
              <b>ازسرگیریِ نوتیفیکیشن</b>
              <span>تا {faRelative(muteUntil)} قطع است</span>
            </div>
          </button>
        ) : (
          <div className="ptile-group">
            <button className="ptile anim-press" onClick={() => muteNotifications(1)}>
              <span className="pt-ic"><Icon name="bell" size={16} /></span>
              <div className="pt-t">
                <b>توقفِ نوتیفیکیشن</b>
                <span>یک ساعت</span>
              </div>
            </button>
            <button className="ptile anim-press" onClick={() => muteNotifications(8)}>
              <span className="pt-ic"><Icon name="clock" size={16} /></span>
              <div className="pt-t">
                <b>سکوتِ امروز</b>
                <span>۸ ساعت</span>
              </div>
            </button>
          </div>
        )}
        <button className="ptile danger anim-press" onClick={() => void handleLogout()}>
          <span className="pt-ic"><Icon name="logout" size={16} /></span>
          <div className="pt-t">
            <b>خروج از حساب</b>
            <span>پایانِ نشستِ فعلی</span>
          </div>
        </button>
      </div>

      <div className="tabs">
        <button className={tab === 'general' ? 'tab on' : 'tab'} onClick={() => setTab('general')}>عمومی</button>
        <button className={tab === 'security' ? 'tab on' : 'tab'} onClick={() => setTab('security')}>امنیت</button>
        <button className={tab === 'email' ? 'tab on' : 'tab'} onClick={() => setTab('email')}>نوتیفیکیشن ایمیل</button>
      </div>

      {tab === 'general' ? (
        <>
          <div className="scard">
            <h3>تصویر و هویت</h3>
            <div className="sc-in">
              <div className="fld">
                <label>تصویر پروفایل</label>
                <div className="avset">
                  <span className="abig">
                    {user.avatar_path
                      ? <img src={`/storage/${user.avatar_path}`} alt="" />
                      : initials(user.full_name)}
                  </span>
                  <button className="btn" onClick={() => fileRef.current?.click()}>تغییر عکس</button>
                  <input
                    ref={fileRef}
                    type="file"
                    accept="image/*"
                    style={{ display: 'none' }}
                    onChange={(e) => {
                      const f = e.target.files?.[0];
                      if (f) void uploadAvatar(f);
                    }}
                  />
                </div>
              </div>
              <div className="fld fld-grid">
                <div>
                  <label>نام</label>
                  <input type="text" value={firstName} onChange={(e) => setFirstName(e.target.value)} />
                </div>
                <div>
                  <label>نام خانوادگی</label>
                  <input type="text" value={lastName} onChange={(e) => setLastName(e.target.value)} />
                </div>
              </div>
              <div className="fld fld-grid">
                <div>
                  <label>تاریخ تولد</label>
                  <JalaliDatePicker value={birthday} onChange={(v) => setBirthday(v ?? '')} placeholder="۱۳۷۰/۰۱/۰۱" />
                </div>
                <div>
                  <label>پیام وضعیت</label>
                  <input type="text" value={statusMessage} onChange={(e) => setStatusMessage(e.target.value)} />
                </div>
              </div>
            </div>
          </div>

          <div className="scard">
            <h3>اعتبارنامه</h3>
            <div className="sc-in">
              <div className="fld">
                <label>کلمهٔ عبور</label>
                <button className="btn" onClick={() => setPasswordModal(true)}>
                  <Icon name="settings" size={12} />تنظیم رمز جدید
                </button>
              </div>
              <div className="fld">
                <label>شمارهٔ موبایل</label>
                <div className="rowedit">
                  <input type="text" value={user.mobile} readOnly />
                  <button className="btn" onClick={() => setMobileModal(true)}>ویرایش</button>
                </div>
                <div className="hint">شمارهٔ جدید نباید از پیش حسابی در میزکار داشته باشد.</div>
              </div>
            </div>
          </div>

          <div className="scard">
            <h3>پس‌زمینهٔ میزکار</h3>
            <div className="sc-in">
              <div className="swrow">
                {BACKGROUNDS.map((bg) => (
                  <button
                    key={bg.key}
                    className={background === bg.key ? 'swatch on' : 'swatch'}
                    style={{ background: bg.style }}
                    onClick={() => setBackground(bg.key)}
                    aria-label={bg.key}
                  />
                ))}
              </div>
            </div>
          </div>

          <LocaleSection />

          <div className="pg-foot">
            <button className="btn primary" onClick={() => void saveProfile()} disabled={savingProfile}>
              {savingProfile ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
            </button>
          </div>
        </>
      ) : null}

      {tab === 'security' ? (
        <>
          <div className="scard">
            <h3>ورود دومرحله‌ای</h3>
            <div className="set-row">
              <div className="sx">
                <b>احراز هویت دومرحله‌ای (۲FA)</b>
                <span>پس از رمز، کد پیامکی هنگام هر ورود</span>
              </div>
              <button className={twoFactor ? 'tgl on' : 'tgl'} onClick={() => void toggleTwoFactor()} />
            </div>
          </div>
          <div className="scard">
            <h3>نشست‌های فعال</h3>
            {sessions === null ? (
              <SkeletonRows count={3} height={48} />
            ) : sessions.length === 0 ? (
              <div className="dcard-empty">نشستِ فعالی شناسایی نشد.</div>
            ) : (
              <div className="anim-stagger">
                {sessions.map((s) => (
                  <div className="sess-row" key={s.id}>
                    <span className="si"><Icon name={s.device_label.toLowerCase().includes('android') || s.device_label.toLowerCase().includes('ios') ? 'phone' : 'monitor'} size={14} /></span>
                    <div className="sx">
                      <div className="sn">{s.device_label}</div>
                      <div className="sm">{s.location ?? '—'} · {s.is_current ? 'هم‌اکنون فعال' : faRelative(s.last_active_at)}</div>
                    </div>
                    {s.is_current ? (
                      <span className="cur">این نشست</span>
                    ) : (
                      <button className="btn anim-press" onClick={() => void revokeSession(s)}>خروج</button>
                    )}
                  </div>
                ))}
              </div>
            )}
          </div>

          <div className="scard">
            <h3>سابقهٔ ورود</h3>
            {history === null ? (
              <SkeletonRows count={4} height={40} />
            ) : history.length === 0 ? (
              <div className="dcard-empty">سابقه‌ای ثبت نشده است.</div>
            ) : (
              <div className="anim-stagger">
                {history.map((h) => (
                  <div className="hist-row" key={h.id}>
                    <span className={h.successful ? 'hi' : 'hi fail'} />
                    <span>{h.successful ? 'ورود موفق' : 'تلاش ناموفق'} · {h.ip_address ?? '—'}</span>
                    <span className="hm">{faRelative(h.created_at)}</span>
                  </div>
                ))}
              </div>
            )}
          </div>
        </>
      ) : null}

      {tab === 'email' ? (
        <>
          <div className="scard">
            <h3>نوتیفیکیشن با ایمیل</h3>
            <div className="sc-in">
              <div className="fld">
                <label>نشانی ایمیل</label>
                <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="name@example.com" />
                <div className="hint">برای دریافت اعلان‌های مهم — به‌ویژه برای کاربران iOS.</div>
                {!user.email ? <span className="estatus">ایمیلی ثبت نشده است</span> : null}
              </div>
            </div>
          </div>
          <div className="pg-foot">
            <button className="btn primary" onClick={() => void saveEmail()} disabled={savingEmail}>
              {savingEmail ? 'در حال ذخیره…' : 'ذخیرهٔ ایمیل'}
            </button>
          </div>
        </>
      ) : null}

      {passwordModal ? (
        <PasswordModal onClose={() => setPasswordModal(false)} onDone={() => flash('رمز با موفقیت تغییر کرد.')} />
      ) : null}
      {mobileModal ? (
        <MobileModal
          onClose={() => setMobileModal(false)}
          onDone={() => { void refreshUser(); flash('شمارهٔ موبایل تغییر کرد.'); }}
        />
      ) : null}

      {toast ? <div className={toast.warn ? 'toast warn' : 'toast'}>{toast.text}</div> : null}
    </div>
  );
}

function PasswordModal({ onClose, onDone }: { onClose: () => void; onDone: () => void }) {
  const [current, setCurrent] = useState('');
  const [next, setNext] = useState('');
  const [confirm, setConfirm] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (next !== confirm) {
      setError('رمز جدید و تکرار آن یکسان نیستند.');
      return;
    }
    setBusy(true);
    try {
      await api.put('/profile/password', {
        current_password: current,
        password: next,
        password_confirmation: confirm,
      });
      onDone();
      onClose();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>تغییر کلمهٔ عبور</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>رمز فعلی</label>
            <input type="password" value={current} onChange={(e) => setCurrent(e.target.value)} /></div>
          <div className="fld"><label>رمز جدید</label>
            <input type="password" value={next} onChange={(e) => setNext(e.target.value)} /></div>
          <div className="fld"><label>تکرار رمز جدید</label>
            <input type="password" value={confirm} onChange={(e) => setConfirm(e.target.value)} /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy} aria-busy={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ رمز'}
          </button>
        </div>
      </form>
    </div>
  );
}

function MobileModal({ onClose, onDone }: { onClose: () => void; onDone: () => void }) {
  const [step, setStep] = useState<1 | 2>(1);
  const [mobile, setMobile] = useState('');
  const [code, setCode] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function request(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/profile/mobile/request', { mobile });
      setStep(2);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function confirm(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/profile/mobile/confirm', { mobile, code });
      onDone();
      onClose();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={step === 1 ? request : confirm}>
        <div className="mbox-h"><h3>تغییر شمارهٔ موبایل</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          {step === 1 ? (
            <div className="fld">
              <label>شمارهٔ موبایل جدید</label>
              <input type="text" value={mobile} onChange={(e) => setMobile(e.target.value)} placeholder="۰۹…" />
              <div className="hint">کد تأیید به شمارهٔ جدید پیامک می‌شود.</div>
            </div>
          ) : (
            <div className="fld">
              <label>کد تأیید</label>
              <input type="text" value={code} onChange={(e) => setCode(e.target.value)} placeholder="------" />
              <div className="hint">کد به {mobile} پیامک شد.</div>
            </div>
          )}
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy} aria-busy={busy}>
            {step === 1 ? (busy ? 'در حال ارسال…' : 'ارسال کد') : (busy ? 'در حال تأیید…' : 'تغییر شماره')}
          </button>
        </div>
      </form>
    </div>
  );
}

interface LocaleOption { code: Locale; native: string }

/**
 * بخشِ انتخابِ زبانِ کاربر — در تبِ «عمومی» پروفایل.
 *
 * زبان‌های پشتیبانی‌شده از `/api/v1/locales` خوانده می‌شوند تا اگر در آینده
 * زبانِ جدیدی اضافه شود، نیازی به تغییرِ فرانت نباشد.
 */
function LocaleSection() {
  const { t, locale, setLocale } = useI18n();
  const [options, setOptions] = useState<LocaleOption[]>([]);

  useEffect(() => {
    api.get<Envelope<LocaleOption[]>>('/locales')
      .then((r) => setOptions(r.data.data ?? []))
      .catch(() => setOptions([
        { code: 'fa', native: 'فارسی' },
        { code: 'en', native: 'English' },
      ]));
  }, []);

  return (
    <div className="scard">
      <h3>{t('profile.title')} — {t('common.select')} زبان</h3>
      <div className="sc-in">
        <div className="rseg">
          {options.map((o) => (
            <button
              key={o.code}
              type="button"
              className={locale === o.code ? 'on' : ''}
              onClick={() => void setLocale(o.code)}
            >
              {o.native}
            </button>
          ))}
        </div>
        <div className="hint">{t('common.apply')} پس از انتخاب، رابطِ کاربری بلافاصله به‌روز می‌شود.</div>
      </div>
    </div>
  );
}
