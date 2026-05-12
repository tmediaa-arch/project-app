import { createContext, useContext, useEffect, useState, type ReactNode } from 'react';
import { api, tokenStore, type Envelope } from './api';

/** کاربرِ احرازشده — هم‌ریختِ UserResource بک‌اند. */
export interface User {
  id: number;
  mobile: string;
  first_name: string;
  last_name: string;
  full_name: string;
  email: string | null;
  role: string;
  status: string;
  avatar_path: string | null;
  birthday: string | null;
  two_factor_enabled: boolean;
  status_message: string | null;
}

export interface ImpersonationContext {
  admin_id: number | null;
  admin_name: string | null;
  reason: string | null;
  expires_at: string | null;
}

type AuthStatus = 'loading' | 'authed' | 'guest';

interface AuthContextValue {
  status: AuthStatus;
  user: User | null;
  impersonation: ImpersonationContext | null;
  setSession: (token: string, user: User, impersonation?: ImpersonationContext | null) => void;
  refreshUser: () => Promise<void>;
  logout: () => Promise<void>;
  endImpersonation: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | null>(null);
const IMPERSONATION_KEY = 'mizito_impersonation';

function loadImpersonation(): ImpersonationContext | null {
  const raw = localStorage.getItem(IMPERSONATION_KEY);
  if (!raw) return null;
  try { return JSON.parse(raw) as ImpersonationContext; } catch { return null; }
}

export function AuthProvider({ children }: { children: ReactNode }) {
  const [status, setStatus] = useState<AuthStatus>('loading');
  const [user, setUser] = useState<User | null>(null);
  const [impersonation, setImpersonation] = useState<ImpersonationContext | null>(loadImpersonation);

  useEffect(() => {
    if (!tokenStore.get()) {
      setStatus('guest');
      return;
    }
    api
      .get<Envelope<User>>('/auth/me')
      .then((res) => {
        setUser(res.data.data ?? null);
        setStatus('authed');
      })
      .catch(() => {
        tokenStore.clear();
        setStatus('guest');
      });
  }, []);

  function setSession(token: string, nextUser: User, imp: ImpersonationContext | null = null): void {
    tokenStore.set(token);
    setUser(nextUser);
    setStatus('authed');
    if (imp) {
      localStorage.setItem(IMPERSONATION_KEY, JSON.stringify(imp));
      setImpersonation(imp);
    } else {
      localStorage.removeItem(IMPERSONATION_KEY);
      setImpersonation(null);
    }
  }

  async function refreshUser(): Promise<void> {
    const res = await api.get<Envelope<User>>('/auth/me');
    setUser(res.data.data ?? null);
  }

  async function logout(): Promise<void> {
    try {
      await api.post('/auth/logout');
    } catch {
      /* توکن ممکن است از پیش باطل باشد — نادیده می‌گیریم. */
    }
    tokenStore.clear();
    localStorage.removeItem(IMPERSONATION_KEY);
    setUser(null);
    setImpersonation(null);
    setStatus('guest');
  }

  async function endImpersonation(): Promise<void> {
    await logout();
  }

  return (
    <AuthContext.Provider value={{ status, user, impersonation, setSession, refreshUser, logout, endImpersonation }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth(): AuthContextValue {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth باید درونِ AuthProvider استفاده شود.');
  }
  return ctx;
}
