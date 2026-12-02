import { useEffect, useState, type ReactNode } from 'react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { api, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { useConnectionState } from '@/lib/connection';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/components/animations.css';
import '@css/mobile.css';

/**
 * شِلِ اپلیکیشنِ موبایل — topbar + bottom nav + drawerهای حساب/اعلان/جستجو/بیشتر.
 *
 * تمامِ صفحاتِ `resources/js/pages/mobile/*` این شل را به‌عنوان wrapper به‌کار
 * می‌برند. صفحاتِ master/detail یا full-screen می‌توانند با prop ‍‍`bnav={false}`
 * نوارِ پایین را پنهان کنند.
 */

interface NotificationItem {
  id: string | number;
  read_at?: string | null;
  created_at?: string;
  title?: string;
  message?: string;
  data?: Record<string, unknown>;
}

interface SearchResults {
  q: string;
  tasks: Array<{ id: number; title: string; url: string }>;
  projects: Array<{ id: number; title: string; url: string }>;
  letters: Array<{ id: number; title: string; url: string }>;
  notes: Array<{ id: number; title: string; url: string }>;
  customer_files: Array<{ id: number; title: string; url: string }>;
  users: Array<{ id: number; title: string; url: string }>;
}

export function MobileShell() {
  const { user, logout, impersonation, endImpersonation } = useAuth();
  const t = useT();
  const navigate = useNavigate();
  const connState = useConnectionState();

  const [drawer, setDrawer] = useState<null | 'account' | 'notif' | 'search' | 'more'>(null);
  const [featureFlags, setFeatureFlags] = useState<Record<string, boolean> | null>(null);

  useEffect(() => {
    let cancelled = false;
    api
      .get<Envelope<{ feature_flags?: Record<string, boolean> }>>('/workspace/plan')
      .then((res) => {
        if (!cancelled) setFeatureFlags(res.data.data?.feature_flags ?? {});
      })
      .catch(() => {});
    return () => {
      cancelled = true;
    };
  }, []);
  const [notifications, setNotifications] = useState<NotificationItem[] | null>(null);
  const [badge, setBadge] = useState(0);
  const [searchQ, setSearchQ] = useState('');
  const [searchResults, setSearchResults] = useState<SearchResults | null>(null);

  // بارگذاریِ شمارندهٔ اعلان‌های خوانده‌نشده
  useEffect(() => {
    api.get<Envelope<{ unread_count?: number }>>('/notifications/unread-count')
      .then((r) => setBadge(r.data.data?.unread_count ?? 0))
      .catch(() => setBadge(0));
  }, []);

  // بارگذاریِ اعلان‌ها فقط با باز شدنِ drawer
  useEffect(() => {
    if (drawer !== 'notif' || notifications !== null) return;
    api.get<Envelope<NotificationItem[]>>('/notifications')
      .then((r) => setNotifications(r.data.data ?? []))
      .catch(() => setNotifications([]));
  }, [drawer, notifications]);

  // جستجوی سراسری (debounced)
  useEffect(() => {
    if (drawer !== 'search' || searchQ.trim().length < 2) {
      setSearchResults(null);
      return;
    }
    const t = window.setTimeout(() => {
      api.get<Envelope<SearchResults>>('/search', { params: { q: searchQ } })
        .then((r) => setSearchResults(r.data.data ?? null))
        .catch(() => setSearchResults(null));
    }, 300);
    return () => window.clearTimeout(t);
  }, [drawer, searchQ]);

  async function handleLogout(): Promise<void> {
    await logout();
    navigate('/login', { replace: true });
  }

  function pickResult(url: string): void {
    setDrawer(null);
    setSearchQ('');
    navigate(url);
  }

  return (
    <div className="m-app">
      {impersonation ? (
        <div className="imp-bar anim-fade-up">
          <Icon name="alert" size={12} />
          <span className="imp-lbl">{impersonation.admin_name}</span>
          <button className="imp-end" onClick={() => void endImpersonation()}>خروج</button>
        </div>
      ) : null}

      <header className="m-topbar">
        <button className="m-tb-brand" onClick={() => setDrawer('account')}>
          <span className="m-tb-logo" />
          <span className="m-tb-name">مدیریت پروژه تدبیر<span className="lt">MZ</span></span>
        </button>
        <div className="m-tb-sp" />
        <span
          aria-label={connState === 'online' ? t('common.online') : t('common.offline')}
          title={connState === 'online' ? t('common.online') : t('common.offline')}
          style={{
            display: 'inline-block', width: 8, height: 8, borderRadius: '50%',
            background: connState === 'online' ? 'var(--ok)' : 'var(--warn)',
            marginInlineEnd: 4,
            animation: connState === 'online' ? 'none' : 'recpulse 1.1s ease-in-out infinite',
          }}
        />
        <button className="m-tb-btn" onClick={() => setDrawer('search')} aria-label={t('common.search')}>
          <Icon name="search" size={18} />
        </button>
        <button className="m-tb-btn" onClick={() => setDrawer('notif')} aria-label="notifications">
          <Icon name="bell" size={18} />
          {badge > 0 ? <span className="m-tb-badge">{faNum(badge)}</span> : null}
        </button>
        <button className="m-tb-av" onClick={() => setDrawer('account')}>
          {user ? initials(user.full_name) : '·'}
        </button>
      </header>

      <main className="m-screen">
        <Outlet />
      </main>

      <nav className="m-bnav">
        <NavLink to="/" end className={({ isActive }) => (isActive ? 'on' : '')}>
          <span className="bic"><Icon name="dashboard" size={21} /></span>
          <span className="blab">{t('nav.dashboard')}</span>
        </NavLink>
        <NavLink to="/chat" className={({ isActive }) => (isActive ? 'on' : '')}>
          <span className="bic">
            <Icon name="chat" size={21} />
            {badge > 0 ? <span className="bn-badge">{faNum(Math.min(99, badge))}</span> : null}
          </span>
          <span className="blab">{t('nav.chat')}</span>
        </NavLink>
        <NavLink to="/projects" className={({ isActive }) => (isActive ? 'on' : '')}>
          <span className="bic"><Icon name="projects" size={21} /></span>
          <span className="blab">{t('nav.projects')}</span>
        </NavLink>
        <NavLink to="/tasks" className={({ isActive }) => (isActive ? 'on' : '')}>
          <span className="bic"><Icon name="tasks" size={21} /></span>
          <span className="blab">{t('nav.tasks')}</span>
        </NavLink>
        <button onClick={() => setDrawer('more')}>
          <span className="bic"><Icon name="grid" size={21} /></span>
          <span className="blab">{t('common.more')}</span>
        </button>
      </nav>

      {/* — Drawers — */}
      {drawer === 'account' ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setDrawer(null)} />
          <aside className="m-side">
            <div className="m-dhead">
              <span className="dh-pre">حساب</span>
              <h3>{user?.full_name}</h3>
              <button className="m-dclose" onClick={() => setDrawer(null)}><Icon name="close" size={14} /></button>
            </div>
            <div className="m-dbody anim-stagger">
              <button className="m-row m-list-row" onClick={() => { setDrawer(null); navigate('/profile'); }}>
                <span className="mr-ic"><Icon name="settings" size={18} /></span>
                <div className="mr-x">
                  <div className="mr-t">{t('profile.title')}</div>
                  <div className="mr-s">{user?.mobile}</div>
                </div>
              </button>
              <button className="m-row m-list-row" onClick={() => { setDrawer(null); navigate('/settings'); }}>
                <span className="mr-ic"><Icon name="workspace" size={18} /></span>
                <div className="mr-x">
                  <div className="mr-t">{t('nav.workspace')}</div>
                </div>
              </button>
              <button className="m-row m-list-row danger" onClick={() => void handleLogout()}>
                <span className="mr-ic" style={{ color: 'var(--warn)' }}><Icon name="logout" size={18} /></span>
                <div className="mr-x">
                  <div className="mr-t" style={{ color: 'var(--warn)' }}>{t('profile.logout_action')}</div>
                </div>
              </button>
            </div>
          </aside>
        </div>
      ) : null}

      {drawer === 'notif' ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setDrawer(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dhead">
              <span className="dh-pre">اعلان</span>
              <h3>اعلان‌ها</h3>
              <button className="m-dclose" onClick={() => setDrawer(null)}><Icon name="close" size={14} /></button>
            </div>
            <div className="m-dbody anim-stagger">
              {notifications === null ? (
                <div className="m-empty">در حال بارگذاری…</div>
              ) : notifications.length === 0 ? (
                <div className="m-empty">
                  <span className="ie"><Icon name="bell" size={22} /></span>
                  اعلانی وجود ندارد.
                </div>
              ) : notifications.map((n) => (
                <div className="m-row" key={n.id}>
                  <div className="mr-x">
                    <div className="mr-t">{n.title ?? n.message ?? 'اعلان'}</div>
                    <div className="mr-s">{faRelative(n.created_at ?? null)}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      ) : null}

      {drawer === 'search' ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setDrawer(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dhead">
              <Icon name="search" size={16} />
              <input
                value={searchQ}
                onChange={(e) => setSearchQ(e.target.value)}
                placeholder={t('common.search')}
                autoFocus
                style={{ flex: 1, border: 'none', outline: 'none', background: 'transparent',
                  fontFamily: 'var(--sans)', fontSize: 14, color: 'var(--ink)' }}
              />
              <button className="m-dclose" onClick={() => setDrawer(null)}><Icon name="close" size={14} /></button>
            </div>
            <div className="m-dbody">
              {!searchResults ? (
                <div className="m-empty">{searchQ.length < 2 ? 'حداقل ۲ نویسه وارد کنید…' : 'در حال جستجو…'}</div>
              ) : (
                (['projects', 'tasks', 'letters', 'notes', 'customer_files', 'users'] as const).map((key) => {
                  const items = searchResults[key];
                  if (items.length === 0) return null;
                  return (
                    <div key={key}>
                      <div className="m-section-h">{
                        key === 'projects' ? t('nav.projects')
                          : key === 'tasks' ? t('nav.tasks')
                            : key === 'letters' ? t('nav.letters')
                              : key === 'notes' ? t('nav.notes')
                                : key === 'customer_files' ? t('nav.crm')
                                  : t('workspace.tab_members')
                      }<span className="c">{faNum(items.length)}</span></div>
                      <div className="m-list">
                        {items.map((it) => (
                          <div className="m-row" key={`${key}-${it.id}`}
                            onClick={() => pickResult(it.url)}>
                            <div className="mr-x">
                              <div className="mr-t">{it.title}</div>
                            </div>
                          </div>
                        ))}
                      </div>
                    </div>
                  );
                })
              )}
            </div>
          </div>
        </div>
      ) : null}

      {drawer === 'more' ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setDrawer(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dhead">
              <h3>{t('common.more')}</h3>
              <button className="m-dclose" onClick={() => setDrawer(null)}><Icon name="close" size={14} /></button>
            </div>
            <div className="m-dbody anim-stagger">
              {([
                ['/calendar', 'calendar', t('nav.calendar'), undefined],
                ['/letters', 'letters', t('nav.letters'), undefined],
                ['/secretariat', 'archive', t('nav.secretariat'), 'secretariat'],
                ['/meetings', 'meetings', t('nav.meetings'), undefined],
                ['/notes', 'notes', t('nav.notes'), undefined],
                ['/crm', 'crm', t('nav.crm'), 'crm_finance'],
                ['/monitoring', 'monitor', t('nav.monitoring'), 'monitoring'],
                ['/import', 'import', t('nav.import'), undefined],
                ['/settings', 'settings', t('nav.workspace'), undefined],
              ] as Array<[string, string, string, string | undefined]>)
                .filter(([, , , feat]) => !feat || featureFlags === null || Boolean(featureFlags[feat]))
                .map(([url, icon, label]) => (
                <div className="m-row" key={url}
                  onClick={() => { setDrawer(null); navigate(url); }}>
                  <span className="mr-ic"><Icon name={icon} size={18} /></span>
                  <div className="mr-x">
                    <div className="mr-t">{label}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      ) : null}
    </div>
  );
}

/** نوارِ بالای صفحاتِ موبایل — برای صفحاتِ inner مثل گفتگوی یک نفره. */
export function MobileSubHeader({ title, subtitle, onBack, right, backIcon = 'arrow-back' }: {
  title: ReactNode;
  subtitle?: ReactNode;
  onBack: () => void;
  right?: ReactNode;
  backIcon?: 'arrow-back' | 'close';
}) {
  return (
    <header className="m-topbar">
      <button className="m-tb-back" onClick={onBack} aria-label="back">
        <Icon name={backIcon} size={18} />
      </button>
      <div className="m-tb-ttl">
        <b>{title}</b>
        {subtitle ? <span>{subtitle}</span> : null}
      </div>
      {right}
    </header>
  );
}
