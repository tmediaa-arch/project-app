import { type FormEvent, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { AuthShell, Stepper } from '@/components/AuthShell';
import { OtpInput } from '@/components/OtpInput';
import { Countdown } from '@/components/Countdown';
import { Icon } from '@/components/Icon';

interface SignupCompleteResponse {
  access_token?: string;
  user?: { id: number; full_name: string };
  pending?: boolean;
}

interface Invitee {
  name: string;
  mobile: string;
}

type Step = 1 | 2 | 3 | 4;

/** ثبت‌نام چهار مرحله‌ای: شماره → کد فعال‌سازی → اطلاعات و میزکار → دعوت همکار. */
export function SignupPage() {
  const navigate = useNavigate();
  const [step, setStep] = useState<Step>(1);
  const [mobile, setMobile] = useState('');
  const [code, setCode] = useState('');
  const [firstName, setFirstName] = useState('');
  const [lastName, setLastName] = useState('');
  const [workspace, setWorkspace] = useState('');
  const [password, setPassword] = useState('');
  const [confirm, setConfirm] = useState('');
  const [showPass, setShowPass] = useState(false);
  const [invitees, setInvitees] = useState<Invitee[]>([{ name: '', mobile: '' }]);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function requestActivation(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/auth/signup/start', { mobile });
      setStep(2);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function verifyActivation(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/auth/signup/verify', { mobile, code });
      setStep(3);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function completeProfile(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (password !== confirm) {
      setError('رمز عبور و تکرار آن یکسان نیستند.');
      return;
    }
    setBusy(true);
    try {
      await api.post<Envelope<SignupCompleteResponse>>('/auth/signup/complete', {
        mobile,
        code,
        first_name: firstName,
        last_name: lastName,
        workspace_name: workspace,
        password,
        password_confirmation: confirm,
      });
      setStep(4);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function sendInvitations(): Promise<void> {
    const valid = invitees.filter((i) => i.mobile.trim().length > 0);
    setBusy(true);
    try {
      if (valid.length > 0) {
        await api.post('/auth/signup/invite-coworkers', { mobile, invitees: valid });
      }
      navigate('/login', { state: { signedUp: true, mobile } });
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  function addInvitee(): void {
    setInvitees((arr) => [...arr, { name: '', mobile: '' }]);
  }
  function removeInvitee(i: number): void {
    setInvitees((arr) => arr.filter((_, idx) => idx !== i));
  }
  function updateInvitee(i: number, key: keyof Invitee, value: string): void {
    setInvitees((arr) => arr.map((inv, idx) => idx === i ? { ...inv, [key]: value } : inv));
  }

  return (
    <AuthShell
      pre="ثبت‌نام"
      wide={step === 3}
      title={
        step === 1 ? 'ساختِ حسابِ کاربری'
          : step === 2 ? 'بررسیِ کدِ فعال‌سازی'
            : step === 3 ? 'تکمیل اطلاعات و ساخت میزکار'
              : 'دعوت همکاران'
      }
      desc={
        step === 1 ? 'برای آغاز ثبت‌نام، شمارهٔ همراه خود را وارد کنید.'
          : step === 2 ? 'کد پیامک‌شده را برای تأیید شمارهٔ همراه وارد کنید.'
            : step === 3 ? 'پروفایل خود را کامل کنید؛ هم‌زمان نخستین میزکار شما ساخته می‌شود.'
              : `میزکار «${workspace}» آمادهٔ کار است. همکاران خود را دعوت کنید — این مرحله اختیاری است.`
      }
      stepper={<Stepper total={4} current={step} />}
      footer={
        step === 1 ? (
          <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>
            قبلاً ثبت‌نام کرده‌اید؟
            <button type="button" className="alink" style={{ marginInlineStart: 6 }} onClick={() => navigate('/login')}>
              ورود به حساب
            </button>
          </span>
        ) : step === 4 ? (
          <span>برای هر همکار یک پیامکِ دعوت ارسال می‌شود.</span>
        ) : (
          <button type="button" className="alink" onClick={() => setStep((s) => (s > 1 ? ((s - 1) as Step) : s))}>
            <Icon name="caret" size={11} /> مرحلهٔ قبل
          </button>
        )
      }
    >
      {/* مرحلهٔ ۱ — شماره */}
      {step === 1 ? (
        <form className="abody anim-tab" onSubmit={requestActivation}>
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="afield">
            <label>شمارهٔ همراه <span className="req">*</span></label>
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
            <div className="fhint">این شماره نباید قبلاً ثبت‌نام شده باشد.</div>
          </div>
          <button className="abtn anim-press" type="submit" disabled={busy || !mobile.trim()}>
            {busy ? 'در حال ارسال…' : 'درخواست کد فعال‌سازی'}
          </button>
        </form>
      ) : null}

      {/* مرحلهٔ ۲ — تأیید کد */}
      {step === 2 ? (
        <form className="abody anim-tab" onSubmit={verifyActivation}>
          <div className="anotice ok">
            کد فعال‌سازی به شمارهٔ <b>{mobile}</b> پیامک شد.
          </div>
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="afield">
            <label>کد فعال‌سازی <span className="req">*</span></label>
            <OtpInput value={code} onChange={setCode} />
          </div>
          <Countdown seconds={120} onResend={async () => {
            try { await api.post('/auth/signup/start', { mobile }); } catch (err) { setError(apiError(err)); }
          }} />
          <button className="abtn anim-press" type="submit" disabled={busy || code.length < 6}>
            {busy ? 'در حال بررسی…' : 'بررسی کد فعال‌سازی'}
          </button>
        </form>
      ) : null}

      {/* مرحلهٔ ۳ — اطلاعات و میزکار */}
      {step === 3 ? (
        <form className="abody anim-tab" onSubmit={completeProfile}>
          {error ? <div className="anotice warn">{error}</div> : null}

          <div className="agroup">اطلاعات شخصی</div>
          <div className="afgrid">
            <div className="afield">
              <label>نام <span className="req">*</span></label>
              <div className="ainput">
                <input value={firstName} onChange={(e) => setFirstName(e.target.value)} placeholder="نیما" autoFocus />
              </div>
            </div>
            <div className="afield">
              <label>نام خانوادگی <span className="req">*</span></label>
              <div className="ainput">
                <input value={lastName} onChange={(e) => setLastName(e.target.value)} placeholder="کاظمی" />
              </div>
            </div>
          </div>

          <div className="agroup">میزکار</div>
          <div className="afield">
            <label>نام تیم یا شرکت <span className="req">*</span></label>
            <div className="ainput">
              <input value={workspace} onChange={(e) => setWorkspace(e.target.value)} placeholder="آژانس تجریش" />
            </div>
            <div className="fhint">این نام به‌عنوان میزکار شما در مدیریت پروژه تدبیر ثبت می‌شود.</div>
          </div>

          <div className="agroup">امنیت</div>
          <div className="afgrid">
            <div className="afield">
              <label>کلمهٔ عبور <span className="req">*</span></label>
              <div className="ainput">
                <input type={showPass ? 'text' : 'password'} value={password} onChange={(e) => setPassword(e.target.value)} />
                <button type="button" className="eye" onClick={() => setShowPass((v) => !v)}>
                  {showPass ? 'پنهان' : 'نمایش'}
                </button>
              </div>
            </div>
            <div className="afield">
              <label>تکرار کلمهٔ عبور <span className="req">*</span></label>
              <div className="ainput">
                <input type={showPass ? 'text' : 'password'} value={confirm} onChange={(e) => setConfirm(e.target.value)} />
              </div>
            </div>
          </div>

          <button className="abtn anim-press" type="submit" disabled={busy || !firstName || !lastName || !workspace || password.length < 8}>
            {busy ? 'در حال ساخت…' : 'تأیید و ادامه'}
          </button>
        </form>
      ) : null}

      {/* مرحلهٔ ۴ — دعوتِ همکار */}
      {step === 4 ? (
        <div className="abody anim-tab">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="agroup">فهرستِ دعوت</div>
          <div className="anim-stagger">
            {invitees.map((inv, i) => (
              <div key={i} className="invrow">
                <div className="ainput" style={{ flex: 1 }}>
                  <input value={inv.name} onChange={(e) => updateInvitee(i, 'name', e.target.value)} placeholder="نام همکار" />
                </div>
                <div className="ainput" style={{ flex: 1 }}>
                  <input value={inv.mobile} onChange={(e) => updateInvitee(i, 'mobile', e.target.value)} placeholder="شمارهٔ همراه" inputMode="tel" />
                </div>
                {invitees.length > 1 ? (
                  <button type="button" className="invdel anim-press" onClick={() => removeInvitee(i)} title="حذف">
                    <Icon name="trash" size={13} />
                  </button>
                ) : null}
              </div>
            ))}
          </div>
          <button type="button" className="addinv anim-press" onClick={addInvitee}>
            <Icon name="plus" size={12} /> افزودنِ همکارِ دیگر
          </button>

          <button className="abtn anim-press" type="button" disabled={busy} onClick={() => void sendInvitations()}>
            <Icon name="logout" size={14} /> ورود به مدیریت پروژه تدبیر و ارسالِ دعوت‌ها
          </button>
          <button className="abtn ghost anim-press" type="button" disabled={busy}
            onClick={() => navigate('/login', { state: { signedUp: true, mobile } })}>
            بعداً همکارانم را معرفی می‌کنم
          </button>
        </div>
      ) : null}
    </AuthShell>
  );
}
