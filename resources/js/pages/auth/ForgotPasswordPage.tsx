import { type FormEvent, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError } from '@/lib/api';
import { AuthShell, Stepper } from '@/components/AuthShell';
import { OtpInput } from '@/components/OtpInput';
import { Countdown } from '@/components/Countdown';

/** بازیابی رمز — سه مرحله: شماره → کد → رمز جدید. */
export function ForgotPasswordPage() {
  const navigate = useNavigate();
  const [step, setStep] = useState<1 | 2 | 3>(1);
  const [mobile, setMobile] = useState('');
  const [code, setCode] = useState('');
  const [password, setPassword] = useState('');
  const [confirm, setConfirm] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function requestCode(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/auth/forgot-password', { mobile });
      setStep(2);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function confirmCode(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/auth/verify-otp', { mobile, code, purpose: 'password_reset' });
      setStep(3);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function resendCode(): Promise<void> {
    try {
      await api.post('/auth/forgot-password', { mobile });
    } catch (err) {
      setError(apiError(err));
    }
  }

  async function resetPassword(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (password !== confirm) {
      setError('رمز جدید و تکرار آن یکسان نیستند.');
      return;
    }
    setBusy(true);
    try {
      await api.post('/auth/reset-password', {
        mobile,
        code,
        password,
        password_confirmation: confirm,
      });
      navigate('/login', { state: { reset: true } });
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <AuthShell
      pre="بازیابی رمز"
      title={step === 1 ? 'بازیابی کلمهٔ عبور' : step === 2 ? 'تأیید شمارهٔ همراه' : 'تعیین رمز عبور جدید'}
      desc={
        step === 1
          ? 'شمارهٔ همراه حساب خود را وارد کنید تا کد بازیابی پیامک شود.'
          : step === 2
            ? 'کد بازیابی پیامک‌شده را وارد کنید.'
            : 'رمز عبور تازه‌ای برای حساب خود انتخاب کنید.'
      }
      stepper={<Stepper total={3} current={step} />}
      footer={
        <button type="button" className="alink" onClick={() => navigate('/login')}>
          بازگشت به صفحهٔ ورود
        </button>
      }
    >
      {step === 1 ? (
        <form className="abody" onSubmit={requestCode}>
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="afield">
            <label>
              شماره همراه <span className="req">*</span>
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
            <div className="fhint">شماره باید متعلق به حسابی ثبت‌شده باشد.</div>
          </div>
          <button className="abtn" type="submit" disabled={busy}>
            {busy ? 'در حال ارسال…' : 'درخواست کد بازیابی'}
          </button>
        </form>
      ) : null}

      {step === 2 ? (
        <form className="abody" onSubmit={confirmCode}>
          <div className="anotice ok">کد بازیابی به شمارهٔ <b>{mobile}</b> پیامک شد.</div>
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="afield">
            <label>
              کد بازیابی <span className="req">*</span>
            </label>
            <OtpInput value={code} onChange={setCode} />
          </div>
          <Countdown seconds={120} onResend={resendCode} />
          <button className="abtn anim-press" type="submit" disabled={code.length < 6 || busy}>
            {busy ? 'در حال بررسی…' : 'تأیید کد'}
          </button>
        </form>
      ) : null}

      {step === 3 ? (
        <form className="abody" onSubmit={resetPassword}>
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="afield">
            <label>
              رمز عبور جدید <span className="req">*</span>
            </label>
            <div className="ainput">
              <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} autoFocus />
            </div>
            <div className="fhint">حداقل ۸ نویسه.</div>
          </div>
          <div className="afield">
            <label>
              تکرار رمز عبور جدید <span className="req">*</span>
            </label>
            <div className="ainput">
              <input type="password" value={confirm} onChange={(e) => setConfirm(e.target.value)} />
            </div>
          </div>
          <button className="abtn" type="submit" disabled={busy}>
            {busy ? 'در حال ثبت…' : 'ثبت رمز جدید'}
          </button>
        </form>
      ) : null}
    </AuthShell>
  );
}
