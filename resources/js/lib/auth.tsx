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

type AuthStatus = 'loading' | 'authed' | 'guest';

interface AuthContextValue {
  status: AuthStatus;
  user: User | null;
  setSession: (token: string, user: User) => void;
  refreshUser: () => Promise<void>;
  logout: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [status, setStatus] = useState<AuthStatus>('loading');
  const [user, setUser] = useState<User | null>(null);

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

  function setSession(token: string, nextUser: User): void {
    tokenStore.set(token);
    setUser(nextUser);
    setStatus('authed');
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
    setUser(null);
    setStatus('guest');
  }

  return (
    <AuthContext.Provider value={{ status, user, setSession, refreshUser, logout }}>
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
