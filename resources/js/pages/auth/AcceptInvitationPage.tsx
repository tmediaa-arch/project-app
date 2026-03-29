import { type FormEvent, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth, type User } from '@/lib/auth';
import { AuthShell } from '@/components/AuthShell';

interface Invitation {
  mobile: string;
  type: string;
  status: string;
}

interface TokenPayload {
  access_token: string;
  user: User;
}

/** ثبت‌نام از طریق دعوت‌نامه — تنها مسیرِ ساختِ اکانتِ عضو. */
export function AcceptInvitationPage() {
  const { token } = useParams<{ token: string }>();
  const navigate = useNavigate();
  const { setSession } = useAuth();
  const [phase, setPhase] = useState<'loading' | 'ready' | 'invalid'>('loading');
  const [invitation, setInvitation] = useState<Invitation | null>(null);
  const [firstName, setFirstName] = useState('');
  const [lastName, setLastName] = useState('');
  const [password, setPassword] = useState('');
  const [confirm, setConfirm] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    if (!token) {
      setPhase('invalid');
      return;
    }
    api
      .get<Envelope<Invitation>>(`/auth/invitations/${token}`)
      .then((res) => {
        setInvitation(res.data.data ?? null);
        setPhase('ready');
      })
      .catch(() => setPhase('invalid'));
  }, [token]);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (password !== confirm) {
      setError('رمز عبور و تکرار آن یکسان نیستند.');
      return;
    }
    setBusy(true);
    try {
      const res = await api.post<Envelope<TokenPayload>>(`/auth/invitations/${token}/accept`, {
        first_name: firstName,
        last_name: lastName,
        password,
        password_confirmation: confirm,
      });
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

  if (phase === 'loading') {
    return (
      <div className="screen-center">
        <div className="spinner" />
      </div>
    );
  }

  if (phase === 'invalid') {
    return (
      <AuthShell
        pre="دعوت‌نامه"
        title="دعوت‌نامه نامعتبر است"
        desc="این پیوند دعوت معتبر نیست یا پیش‌تر استفاده شده است."
        footer={
          <button type="button" className="alink" onClick={() => navigate('/login')}>
            رفتن به صفحهٔ ورود
          </button>
        }
      >
        <div className="abody">
          <div className="anotice warn">برای دریافت دعوت‌نامهٔ تازه با مدیر میزکار خود تماس بگیرید.</div>
        </div>
      </AuthShell>
    );
  }

  return (
    <AuthShell
      pre="دعوت‌نامه"
      title="پیوستن به تیم"
      desc="شما از طریق پیوند دعوت به میزکار دعوت شده‌اید. اطلاعات شخصی و رمز خود را وارد کنید."
    >
      <form className="abody" onSubmit={submit}>
        <div className="anotice">
          دعوت برای شمارهٔ <b>{invitation?.mobile}</b> — نقش:{' '}
          {invitation?.type === 'guest' ? 'کاربر مهمان' : 'عضو عادی'}
        </div>
        {error ? <div className="anotice warn">{error}</div> : null}
        <div className="afgrid">
          <div className="afield">
            <label>
              نام <span className="req">*</span>
            </label>
            <div className="ainput">
              <input value={firstName} onChange={(e) => setFirstName(e.target.value)} autoFocus />
            </div>
          </div>
          <div className="afield">
            <label>
              نام خانوادگی <span className="req">*</span>
            </label>
            <div className="ainput">
              <input value={lastName} onChange={(e) => setLastName(e.target.value)} />
            </div>
          </div>
        </div>
        <div className="afield">
          <label>
            کلمهٔ عبور <span className="req">*</span>
          </label>
          <div className="ainput">
            <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} />
          </div>
          <div className="fhint">حداقل ۸ نویسه.</div>
        </div>
        <div className="afield">
          <label>
            تکرار کلمهٔ عبور <span className="req">*</span>
          </label>
          <div className="ainput">
            <input type="password" value={confirm} onChange={(e) => setConfirm(e.target.value)} />
          </div>
        </div>
        <button className="abtn" type="submit" disabled={busy}>
          {busy ? 'در حال ساخت حساب…' : 'ساخت حساب و ورود به میزکار'}
        </button>
      </form>
    </AuthShell>
  );
}
