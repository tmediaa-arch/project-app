import { useEffect, useState } from 'react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { api, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { Icon } from '@/components/Icon';
import { faRelative, initials } from '@/lib/format';

interface NavItem {
  to: string;
  icon: string;
  label: string;
  end?: boolean;
}

const NAV: Array<{ section: string; items: NavItem[] }> = [
  {
    section: 'میزکار',
    items: [
      { to: '/', icon: 'dashboard', label: 'داشبورد', end: true },
      { to: '/chat', icon: 'chat', label: 'چت' },
      { to: '/projects', icon: 'projects', label: 'پروژه‌ها' },
      { to: '/tasks', icon: 'tasks', label: 'وظایف من' },
    ],
  },
  {
    section: 'رسمی',
    items: [
      { to: '/letters', icon: 'letters', label: 'نامه‌ها' },
      { to: '/meetings', icon: 'meetings', label: 'صورتجلسه‌ها' },
      { to: '/notes', icon: 'notes', label: 'یادداشت‌ها' },
    ],
  },
  {
    section: 'فروش و مدیریت',
    items: [
      { to: '/crm', icon: 'crm', label: 'پروندهٔ مشتریان' },
      { to: '/monitoring', icon: 'monitor', label: 'مانیتورینگ' },
    ],
  },
  {
    section: 'حساب',
    items: [{ to: '/settings', icon: 'settings', label: 'تنظیمات' }],
  },
];

interface NotificationItem {
  id: string | number;
  read_at?: string | null;
  created_at?: string;
  title?: string;
  message?: string;
  data?: Record<string, unknown>;
}

function notifText(item: NotificationItem): string {
  return (
    item.title ??
    item.message ??
    (item.data?.title as string | undefined) ??
    (item.data?.message as string | undefined) ??
    'اعلان جدید'
  );
}

export function AppShell() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();
  const [navOpen, setNavOpen] = useState(false);
  const [accountOpen, setAccountOpen] = useState(false);
  const [notifOpen, setNotifOpen] = useState(false);
  const [notifications, setNotifications] = useState<NotificationItem[] | null>(null);
  const [workspace, setWorkspace] = useState<string>('');

  useEffect(() => {
    api
      .get<Envelope<{ display_name?: string; name?: string }>>('/workspace')
      .then((res) => setWorkspace(res.data.data?.display_name ?? res.data.data?.name ?? ''))
      .catch(() => setWorkspace(''));
  }, []);

  useEffect(() => {
    if (!notifOpen || notifications !== null) return;
    api
      .get<Envelope<NotificationItem[]>>('/notifications')
      .then((res) => setNotifications(res.data.data ?? []))
      .catch(() => setNotifications([]));
  }, [notifOpen, notifications]);

  const unread = notifications?.filter((n) => !n.read_at).length ?? 0;

  return (
    <div className="shell">
      <header className="topbar">
        <button className="tbtn tmenu" onClick={() => setNavOpen((v) => !v)} aria-label="منو">
          <Icon name="menu" size={17} />
        </button>
        <div className="brand">
          <span className="lg" />
          <span className="nm">میزیتو</span>
        </div>
        {workspace ? (
          <span className="ws">
            <span className="dot" />
            {workspace}
          </span>
        ) : null}
        <div className="tsearch">
          <Icon name="search" size={14} />
          <input placeholder="جستجوی سراسری در میزکار…" />
          <span className="kbd">⌘ K</span>
        </div>
        <div className="tact">
          <button className="tbtn" onClick={() => setNotifOpen(true)} aria-label="اعلان‌ها">
            <Icon name="bell" size={17} />
            {unread > 0 ? <span className="bdg">{unread}</span> : null}
          </button>
          <div style={{ position: 'relative' }}>
            <button className="tav" onClick={() => setAccountOpen((v) => !v)}>
              {user ? initials(user.full_name) : '؟'}
            </button>
            {accountOpen ? (
              <div className="acct-menu">
                <button onClick={() => { setAccountOpen(false); navigate('/settings'); }}>
                  تنظیمات پروفایل
                </button>
                <button className="danger" onClick={() => void logout()}>
                  خروج از حساب
                </button>
              </div>
            ) : null}
          </div>
        </div>
      </header>

      <div className="shell-body">
        <div className={navOpen ? 'sn-scrim show' : 'sn-scrim'} onClick={() => setNavOpen(false)} />
        <nav className={navOpen ? 'sidenav open' : 'sidenav'}>
          {NAV.map((group) => (
            <div className="nav-sec" key={group.section}>
              <div className="nav-label">{group.section}</div>
              {group.items.map((item) => (
                <NavLink
                  key={item.to}
                  to={item.to}
                  end={item.end}
                  className={({ isActive }) => (isActive ? 'nav-item on' : 'nav-item')}
                  onClick={() => setNavOpen(false)}
                >
                  <Icon name={item.icon} size={16} />
                  <span>{item.label}</span>
                </NavLink>
              ))}
            </div>
          ))}
        </nav>
        <main className="main">
          <Outlet />
        </main>
      </div>

      {notifOpen ? (
        <>
          <div className="drawer-scrim" onClick={() => setNotifOpen(false)} />
          <aside className="drawer">
            <div className="drawer-h">
              <h3>اعلان‌ها</h3>
              <button className="drawer-x" onClick={() => setNotifOpen(false)}>
                <Icon name="close" size={14} />
              </button>
            </div>
            <div className="drawer-body">
              {notifications === null ? (
                <div className="dcard-empty">در حال بارگذاری…</div>
              ) : notifications.length === 0 ? (
                <div className="dcard-empty">اعلانی وجود ندارد.</div>
              ) : (
                notifications.map((n) => (
                  <div key={n.id} className={n.read_at ? 'nrow' : 'nrow unread'}>
                    <div className="nx">
                      <div className="nt">{notifText(n)}</div>
                      <div className="nw">{faRelative(n.created_at)}</div>
                    </div>
                  </div>
                ))
              )}
            </div>
          </aside>
        </>
      ) : null}
    </div>
  );
}
