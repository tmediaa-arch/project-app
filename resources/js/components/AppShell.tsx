import { useCallback, useEffect, useState } from 'react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { api, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative, initials } from '@/lib/format';
import '@css/components/animations.css';

interface NavItem {
  to: string;
  icon: string;
  label: string;
  end?: boolean;
  /** اگر true، برای کاربرِ مهمان مخفی می‌شود (§۶.۶ نقش‌ها و دسترسی‌ها). */
  blockedForGuests?: boolean;
}

const NAV: Array<{ section: string; items: NavItem[] }> = [
  {
    section: 'میزکار',
    items: [
      { to: '/', icon: 'dashboard', label: 'داشبورد', end: true },
      { to: '/chat', icon: 'chat', label: 'چت' },
      { to: '/projects', icon: 'projects', label: 'پروژه‌ها' },
      { to: '/tasks', icon: 'tasks', label: 'وظایف من' },
      { to: '/calendar', icon: 'clock', label: 'تقویم' },
    ],
  },
  {
    section: 'رسمی',
    items: [
      { to: '/letters', icon: 'letters', label: 'نامه‌ها', blockedForGuests: true },
      { to: '/secretariat', icon: 'archive', label: 'دبیرخانه', blockedForGuests: true },
      { to: '/meetings', icon: 'meetings', label: 'صورتجلسه‌ها' },
      { to: '/notes', icon: 'notes', label: 'یادداشت‌ها' },
    ],
  },
  {
    section: 'فروش و مدیریت',
    items: [
      { to: '/crm', icon: 'crm', label: 'پروندهٔ مشتریان', blockedForGuests: true },
      { to: '/monitoring', icon: 'monitor', label: 'مانیتورینگ', blockedForGuests: true },
    ],
  },
  {
    section: 'حساب',
    items: [
      { to: '/import', icon: 'import', label: 'ورود داده', blockedForGuests: true },
      { to: '/settings', icon: 'settings', label: 'تنظیمات' },
    ],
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

interface MentionItem {
  id: number;
  mentionable_type: string;
  mentionable_id: number;
  seen_at: string | null;
  mentioned_by?: { full_name: string };
  created_at: string;
}

const MENTION_CONTEXT: Record<string, string> = {
  Message: 'در یک پیام', Task: 'در یک وظیفه', Project: 'در یک پروژه',
  ProgressReport: 'در یک گزارش', Letter: 'در یک نامه',
};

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
  const [drawerTab, setDrawerTab] = useState<'notifs' | 'mentions'>('notifs');
  const [notifications, setNotifications] = useState<NotificationItem[] | null>(null);
  const [mentions, setMentions] = useState<MentionItem[] | null>(null);
  const [mentionFilter, setMentionFilter] = useState<'all' | 'unseen'>('all');
  const [badge, setBadge] = useState(0);
  const [workspace, setWorkspace] = useState<string>('');

  useEffect(() => {
    api
      .get<Envelope<{ display_name?: string; name?: string }>>('/workspace')
      .then((res) => setWorkspace(res.data.data?.display_name ?? res.data.data?.name ?? ''))
      .catch(() => setWorkspace(''));
  }, []);

  const refreshBadge = useCallback(() => {
    Promise.all([
      api.get<Envelope<{ unread_count?: number }>>('/notifications/unread-count')
        .then((r) => r.data.data?.unread_count ?? 0).catch(() => 0),
      api.get<Envelope<{ unseen_count?: number }>>('/mentions/unseen-count')
        .then((r) => r.data.data?.unseen_count ?? 0).catch(() => 0),
    ]).then(([n, m]) => setBadge(n + m));
  }, []);

  useEffect(refreshBadge, [refreshBadge]);

  useEffect(() => {
    if (!notifOpen || notifications !== null) return;
    api
      .get<Envelope<NotificationItem[]>>('/notifications')
      .then((res) => setNotifications(res.data.data ?? []))
      .catch(() => setNotifications([]));
  }, [notifOpen, notifications]);

  useEffect(() => {
    if (!notifOpen || drawerTab !== 'mentions') return;
    setMentions(null);
    api
      .get<Envelope<MentionItem[]>>('/mentions', { params: { filter: mentionFilter } })
      .then((res) => setMentions(res.data.data ?? []))
      .catch(() => setMentions([]));
  }, [notifOpen, drawerTab, mentionFilter]);

  async function markNotif(id: string | number): Promise<void> {
    setNotifications((list) => (list ?? []).map((n) => n.id === id ? { ...n, read_at: new Date().toISOString() } : n));
    await api.post(`/notifications/${id}/read`).catch(() => undefined);
    refreshBadge();
  }

  async function markAllNotifs(): Promise<void> {
    setNotifications((list) => (list ?? []).map((n) => ({ ...n, read_at: n.read_at ?? new Date().toISOString() })));
    await api.post('/notifications/read-all').catch(() => undefined);
    refreshBadge();
  }

  async function toggleMention(m: MentionItem): Promise<void> {
    const seen = !m.seen_at;
    setMentions((list) => (list ?? []).map((x) => x.id === m.id
      ? { ...x, seen_at: seen ? new Date().toISOString() : null } : x));
    await api.post(`/mentions/${m.id}/${seen ? 'seen' : 'unseen'}`).catch(() => undefined);
    refreshBadge();
  }

  const unread = badge;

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
                <button onClick={() => { setAccountOpen(false); navigate('/profile'); }}>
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
          {NAV.map((group) => {
            const items = user?.role === 'guest'
              ? group.items.filter((i) => !i.blockedForGuests)
              : group.items;
            if (items.length === 0) return null;
            return (
              <div className="nav-sec" key={group.section}>
                <div className="nav-label">{group.section}</div>
                {items.map((item) => (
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
            );
          })}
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
              <h3>دستیار</h3>
              <button className="drawer-x" onClick={() => setNotifOpen(false)}>
                <Icon name="close" size={14} />
              </button>
            </div>
            <div className="drawer-tabs">
              <button
                className={drawerTab === 'notifs' ? 'drawer-tab on' : 'drawer-tab'}
                onClick={() => setDrawerTab('notifs')}
              >
                اعلان‌ها
              </button>
              <button
                className={drawerTab === 'mentions' ? 'drawer-tab on' : 'drawer-tab'}
                onClick={() => setDrawerTab('mentions')}
              >
                منشن‌ها
              </button>
            </div>

            {drawerTab === 'notifs' ? (
              <div className="drawer-body">
                {notifications && notifications.some((n) => !n.read_at) ? (
                  <button className="drawer-act" onClick={markAllNotifs}>علامت‌گذاری همه به‌عنوان خوانده‌شده</button>
                ) : null}
                {notifications === null ? (
                  <div className="dcard-empty"><SkeletonRows count={3} height={36} /></div>
                ) : notifications.length === 0 ? (
                  <div className="dcard-empty">اعلانی وجود ندارد.</div>
                ) : (
                  notifications.map((n) => (
                    <div
                      key={n.id}
                      className={n.read_at ? 'nrow' : 'nrow unread'}
                      onClick={() => { if (!n.read_at) void markNotif(n.id); }}
                    >
                      <div className="nx">
                        <div className="nt">{notifText(n)}</div>
                        <div className="nw">{faRelative(n.created_at)}</div>
                      </div>
                    </div>
                  ))
                )}
              </div>
            ) : (
              <div className="drawer-body">
                <div className="drawer-seg">
                  <button
                    className={mentionFilter === 'all' ? 'on' : ''}
                    onClick={() => setMentionFilter('all')}
                  >
                    همه
                  </button>
                  <button
                    className={mentionFilter === 'unseen' ? 'on' : ''}
                    onClick={() => setMentionFilter('unseen')}
                  >
                    دیده‌نشده
                  </button>
                </div>
                {mentions === null ? (
                  <div className="dcard-empty"><SkeletonRows count={3} height={36} /></div>
                ) : mentions.length === 0 ? (
                  <div className="dcard-empty">منشنی وجود ندارد.</div>
                ) : (
                  mentions.map((m) => (
                    <div key={m.id} className={m.seen_at ? 'nrow' : 'nrow unread'}>
                      <div className="nx">
                        <div className="nt">
                          {m.mentioned_by?.full_name ?? 'کاربر'} شما را{' '}
                          {MENTION_CONTEXT[m.mentionable_type] ?? 'جایی'} منشن کرد
                        </div>
                        <div className="nw">{faRelative(m.created_at)}</div>
                      </div>
                      <button className="drawer-mini" onClick={() => void toggleMention(m)}>
                        {m.seen_at ? 'دیده‌نشده' : 'دیده‌شد'}
                      </button>
                    </div>
                  ))
                )}
              </div>
            )}
          </aside>
        </>
      ) : null}
    </div>
  );
}
