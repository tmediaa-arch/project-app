import { useEffect, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth, type User, type ImpersonationContext } from '@/lib/auth';
import { AuthShell } from '@/components/AuthShell';

interface ImpersonatePayload {
  access_token: string;
  user: User;
  impersonated_by: ImpersonationContext;
}

/**
 * صفحهٔ پذیرشِ توکنِ impersonation از پنل مدیر سامانه.
 *
 * URL: `/impersonate?token=imp_…` — توکن یک‌بارمصرف است و پس از پذیرش
 * یک session با اکانتِ مالکِ میزکار آغاز می‌شود؛ بنرِ بالای میزکار نشان
 * می‌دهد که این session توسطِ کدام اپراتور و با چه دلیلی آغاز شده.
 */
export function ImpersonatePage() {
  const navigate = useNavigate();
  const { setSession } = useAuth();
  const [params] = useSearchParams();
  const [error, setError] = useState('');
  const token = params.get('token');

  useEffect(() => {
    if (!token) {
      setError('توکنِ ورود ارائه نشده است.');
      return;
    }
    api.post<Envelope<ImpersonatePayload>>('/auth/impersonate', { token })
      .then((r) => {
        const d = r.data.data;
        if (!d?.access_token || !d.user) {
          setError('پاسخِ نامعتبر از سرور.');
          return;
        }
        setSession(d.access_token, d.user, d.impersonated_by);
        navigate('/', { replace: true });
      })
      .catch((e) => setError(apiError(e)));
  }, [token, navigate, setSession]);

  return (
    <AuthShell pre="impersonation" title="ورود به‌جای مشتری">
      <div className="abody">
        {error ? (
          <div className="anotice warn">{error}</div>
        ) : (
          <>
            <div className="anotice">در حالِ اعتبارسنجیِ توکنِ ورود…</div>
            <div className="screen-center" style={{ minHeight: 80 }}><div className="spinner" /></div>
          </>
        )}
      </div>
    </AuthShell>
  );
}
