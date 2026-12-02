import { useCallback, useEffect, useState } from 'react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { api, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { useConnectionState } from '@/lib/connection';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/components/animations.css';

interface NavItem {
  to: string;
  icon: string;
  /** کلیدِ ترجمه — در زمانِ render با t() حل می‌شود. */
  labelKey: string;
  end?: boolean;
  /** اگر true، برای کاربرِ مهمان مخفی می‌شود (§۶.۶ نقش‌ها و دسترسی‌ها). */
  blockedForGuests?: boolean;
  /** کلیدِ ویژگیِ پلن — در صورتِ غیرفعالیِ آن در پلن، آیتم مخفی می‌شود. */
  requiredFeature?: string;
}

const NAV: Array<{ sectionKey: string; items: NavItem[] }> = [
  {
    sectionKey: 'nav.section_workspace',
    items: [
      { to: '/', icon: 'dashboard', labelKey: 'nav.dashboard', end: true },
      { to: '/chat', icon: 'chat', labelKey: 'nav.chat' },
      { to: '/projects', icon: 'projects', labelKey: 'nav.projects' },
      { to: '/tasks', icon: 'tasks', labelKey: 'nav.tasks' },
      { to: '/calendar', icon: 'clock', labelKey: 'nav.calendar' },
    ],
  },
  {
    sectionKey: 'nav.section_formal',
    items: [
      { to: '/letters', icon: 'letters', labelKey: 'nav.letters', blockedForGuests: true },
      { to: '/secretariat', icon: 'archive', labelKey: 'nav.secretariat', blockedForGuests: true, requiredFeature: 'secretariat' },
      { to: '/meetings', icon: 'meetings', labelKey: 'nav.meetings' },
      { to: '/notes', icon: 'notes', labelKey: 'nav.notes' },
    ],
  },
  {
    sectionKey: 'nav.section_sales',
    items: [
      { to: '/crm', icon: 'crm', labelKey: 'nav.crm', blockedForGuests: true, requiredFeature: 'crm_finance' },
      { to: '/monitoring', icon: 'monitor', labelKey: 'nav.monitoring', blockedForGuests: true, requiredFeature: 'monitoring' },
    ],
  },
  {
    sectionKey: 'nav.section_account',
    items: [
      { to: '/import', icon: 'import', labelKey: 'nav.import', blockedForGuests: true },
      { to: '/settings', icon: 'settings', labelKey: 'nav.workspace' },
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

interface SearchHit {
  id: number;
  title: string;
  snippet?: string;
  url: string;
  project?: { id: number; title: string; color: string | null } | null;
  color?: string | null;
}
interface SearchResults {
  q: string;
  tasks: SearchHit[];
  projects: SearchHit[];
  letters: SearchHit[];
  notes: SearchHit[];
  customer_files: SearchHit[];
  users: SearchHit[];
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

interface NavCounts {
  tasks_active?: number;
  tasks_done_today?: number;
  letters_unread?: number;
  meetings_upcoming?: number;
  chat_unread?: number;
}

/** Badge mapping for nav items — returns null if no counts to show. */
function navBadgeFor(to: string, c: NavCounts): { done?: number; todo?: number } | null {
  if (to === '/tasks') {
    const out: { done?: number; todo?: number } = {};
    if (c.tasks_done_today && c.tasks_done_today > 0) out.done = c.tasks_done_today;
    if (c.tasks_active && c.tasks_active > 0) out.todo = c.tasks_active;
    return Object.keys(out).length ? out : null;
  }
  if (to === '/letters' && c.letters_unread && c.letters_unread > 0) {
    return { todo: c.letters_unread };
  }
  if (to === '/meetings' && c.meetings_upcoming && c.meetings_upcoming > 0) {
    return { todo: c.meetings_upcoming };
  }
  if (to === '/chat' && c.chat_unread && c.chat_unread > 0) {
    return { todo: c.chat_unread };
  }
  return null;
}

export function AppShell() {
  const { user, logout, impersonation, endImpersonation } = useAuth();
  const t = useT();
  const navigate = useNavigate();
  const connState = useConnectionState();
  const [navOpen, setNavOpen] = useState(false);
  const [accountOpen, setAccountOpen] = useState(false);
  const [notifOpen, setNotifOpen] = useState(false);
  const [drawerTab, setDrawerTab] = useState<'notifs' | 'mentions'>('notifs');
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
  const [mentions, setMentions] = useState<MentionItem[] | null>(null);
  const [mentionFilter, setMentionFilter] = useState<'all' | 'unseen'>('all');
  const [badge, setBadge] = useState(0);
  const [navCounts, setNavCounts] = useState<{ tasks_active?: number; tasks_done_today?: number; letters_unread?: number; meetings_upcoming?: number }>({});
  const [workspace, setWorkspace] = useState<string>('');
  const [searchQ, setSearchQ] = useState('');
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchResults, setSearchResults] = useState<SearchResults | null>(null);
  const [searching, setSearching] = useState(false);

  useEffect(() => {
    api
      .get<Envelope<{ display_name?: string; name?: string }>>('/workspace')
      .then((res) => setWorkspace(res.data.data?.display_name ?? res.data.data?.name ?? ''))
      .catch(() => setWorkspace(''));
  }, []);

  // جستجوی سراسری — با debounce ۳۰۰ms.
  useEffect(() => {
    if (searchQ.trim().length < 2) {
      setSearchResults(null);
      return;
    }
    setSearching(true);
    const t = window.setTimeout(() => {
      api.get<Envelope<SearchResults>>('/search', { params: { q: searchQ } })
        .then((r) => setSearchResults(r.data.data ?? null))
        .catch(() => setSearchResults(null))
        .finally(() => setSearching(false));
    }, 300);
    return () => window.clearTimeout(t);
  }, [searchQ]);

  const refreshBadge = useCallback(() => {
    Promise.all([
      api.get<Envelope<{ unread_count?: number }>>('/notifications/unread-count')
        .then((r) => r.data.data?.unread_count ?? 0).catch(() => 0),
      api.get<Envelope<{ unseen_count?: number }>>('/mentions/unseen-count')
        .then((r) => r.data.data?.unseen_count ?? 0).catch(() => 0),
    ]).then(([n, m]) => setBadge(n + m));

    // شمارنده‌های ناوبری
    api.get<Envelope<typeof navCounts>>('/dashboard/nav-counts')
      .then((r) => setNavCounts(r.data.data ?? {}))
      .catch(() => undefined);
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
      {impersonation ? (
        <div className="imp-bar anim-fade-up">
          <Icon name="alert" size={14} />
          <span className="imp-lbl">
            ورود به‌جای مشتری توسطِ <b>{impersonation.admin_name ?? 'مدیر سامانه'}</b>
            {impersonation.reason ? <> · دلیل: {impersonation.reason}</> : null}
          </span>
          <button className="imp-end anim-press" onClick={() => void endImpersonation()}>
            <Icon name="logout" size={12} /> خروج از impersonation
          </button>
        </div>
      ) : null}
      <header className="topbar">
        <button className="tbtn tmenu" onClick={() => setNavOpen((v) => !v)} aria-label="منو">
          <Icon name="menu" size={17} />
        </button>
        <div className="brand">
          <span className="lg" />
          <span className="nm">مدیریت پروژه تدبیر</span>
        </div>
        {workspace ? (
          <span className="ws">
            <span className="dot" />
            {workspace}
          </span>
        ) : null}
        <div className="tsearch" onBlur={(e) => {
          // پنل را فقط در صورت کلیک بیرونی ببند
          if (!e.currentTarget.contains(e.relatedTarget as Node)) {
            window.setTimeout(() => setSearchOpen(false), 150);
          }
        }}>
          <Icon name="search" size={14} />
          <input
            placeholder={t('common.search')}
            value={searchQ}
            onChange={(e) => setSearchQ(e.target.value)}
            onFocus={() => setSearchOpen(true)}
            onKeyDown={(e) => { if (e.key === 'Escape') { setSearchOpen(false); e.currentTarget.blur(); } }}
          />
          {searching ? <span className="kbd">…</span> : <span className="kbd">ESC</span>}
          {searchOpen && searchQ.length >= 2 ? (
            <SearchDropdown
              results={searchResults}
              onPick={(url) => { setSearchOpen(false); setSearchQ(''); navigate(url); }}
            />
          ) : null}
        </div>
        <div className="tact">
          <span
            className={connState === 'online' ? 'conn-pill on' : 'conn-pill off'}
            title={connState === 'online' ? t('common.online') : t('common.offline')}
            aria-label={connState === 'online' ? t('common.online') : t('common.offline')}
            style={{
              display: 'inline-flex', alignItems: 'center', gap: 6,
              padding: '4px 9px',
              border: '1px solid ' + (connState === 'online' ? 'var(--ok)' : 'var(--warn)'),
              background: connState === 'online' ? 'color-mix(in oklab, var(--ok) 12%, transparent)' : 'color-mix(in oklab, var(--warn) 12%, transparent)',
              color: connState === 'online' ? 'var(--ok)' : 'var(--warn)',
              fontSize: 10.5, fontFamily: 'var(--sans)', borderRadius: 999,
              transition: 'all 220ms ease',
            }}>
            <span style={{
              width: 7, height: 7, borderRadius: '50%',
              background: connState === 'online' ? 'var(--ok)' : 'var(--warn)',
              animation: connState === 'online' ? 'none' : 'recpulse 1.1s ease-in-out infinite',
            }} />
            {connState === 'online' ? t('common.online') : t('common.offline')}
          </span>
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
                <WorkspaceSwitcherMenu onClose={() => setAccountOpen(false)} />
                <button onClick={() => { setAccountOpen(false); navigate('/profile'); }}>
                  {t('profile.title')}
                </button>
                <button className="danger" onClick={() => void logout()}>
                  {t('profile.logout_action')}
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
            const items = group.items.filter((i) => {
              if (user?.role === 'guest' && i.blockedForGuests) return false;
              if (i.requiredFeature && featureFlags !== null && !featureFlags[i.requiredFeature]) return false;
              return true;
            });
            if (items.length === 0) return null;
            return (
              <div className="nav-sec" key={group.sectionKey}>
                <div className="nav-label">{t(group.sectionKey)}</div>
                {items.map((item) => {
                  const badgeInfo = navBadgeFor(item.to, navCounts);
                  return (
                    <NavLink
                      key={item.to}
                      to={item.to}
                      end={item.end}
                      className={({ isActive }) => (isActive ? 'nav-item on' : 'nav-item')}
                      onClick={() => setNavOpen(false)}
                    >
                      <Icon name={item.icon} size={16} />
                      <span style={{ flex: 1 }}>{t(item.labelKey)}</span>
                      {badgeInfo ? (
                        <span style={{
                          display: 'inline-flex', gap: 4, alignItems: 'center',
                          fontFamily: 'var(--sans)', fontSize: 10.5,
                        }}>
                          {badgeInfo.done != null ? (
                            <span style={{
                              padding: '1px 6px', borderRadius: 8,
                              background: 'color-mix(in oklab, var(--ok) 18%, transparent)',
                              color: 'var(--ok)', fontWeight: 600,
                            }} title="انجام‌شده">{faNum(badgeInfo.done)}</span>
                          ) : null}
                          {badgeInfo.todo != null ? (
                            <span style={{
                              padding: '1px 6px', borderRadius: 8,
                              background: 'color-mix(in oklab, var(--warn) 18%, transparent)',
                              color: 'var(--warn)', fontWeight: 600,
                            }} title="باز / نیازمندِ توجه">{faNum(badgeInfo.todo)}</span>
                          ) : null}
                        </span>
                      ) : null}
                    </NavLink>
                  );
                })}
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

interface SearchDropdownProps {
  results: SearchResults | null;
  onPick: (url: string) => void;
}

function SearchDropdown({ results, onPick }: SearchDropdownProps) {
  const t = useT();
  if (!results) {
    return (
      <div className="tsearch-pop">
        <div className="ts-empty">{t('common.loading')}</div>
      </div>
    );
  }
  const total = results.tasks.length + results.projects.length + results.letters.length
    + results.notes.length + results.customer_files.length + results.users.length;
  if (total === 0) {
    return (
      <div className="tsearch-pop">
        <div className="ts-empty">{t('common.empty')}</div>
      </div>
    );
  }
  const groups: Array<[string, SearchHit[], string]> = [
    [t('nav.projects'), results.projects, 'projects'],
    [t('nav.tasks'), results.tasks, 'tasks'],
    [t('nav.letters'), results.letters, 'letters'],
    [t('nav.notes'), results.notes, 'notes'],
    [t('nav.crm'), results.customer_files, 'crm'],
    [t('workspace.tab_members'), results.users, 'users'],
  ];
  return (
    <div className="tsearch-pop anim-scale-in">
      {groups.map(([label, items, key]) => items.length === 0 ? null : (
        <div className="ts-group" key={key}>
          <div className="ts-h">{label} <span className="ts-c">{items.length}</span></div>
          {items.map((h) => (
            <div className="ts-hit" key={`${key}-${h.id}`} tabIndex={0}
              onMouseDown={(e) => { e.preventDefault(); onPick(h.url); }}>
              <div className="ts-t">
                {h.project ? (
                  <span className="ts-pd" style={{ background: h.project.color ?? 'var(--ink-4)' }} />
                ) : h.color ? (
                  <span className="ts-pd" style={{ background: h.color }} />
                ) : null}
                {h.title}
              </div>
              {h.snippet ? <div className="ts-s">{h.snippet}</div> : null}
            </div>
          ))}
        </div>
      ))}
    </div>
  );
}

/* ───────── Workspace switcher (#1) ───────── */

interface WorkspaceMembership {
  tenant_id: string;
  tenant_name: string;
  tenant_slug: string;
  role: string;
  is_current: boolean;
}

function WorkspaceSwitcherMenu({ onClose }: { onClose: () => void }) {
  const [list, setList] = useState<WorkspaceMembership[] | null>(null);

  useEffect(() => {
    api.get<Envelope<WorkspaceMembership[]>>('/workspaces/mine')
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, []);

  async function pick(tenantId: string): Promise<void> {
    try {
      const r = await api.post<Envelope<{ redirect_url: string }>>('/workspaces/switch', { tenant_id: tenantId });
      const url = r.data.data?.redirect_url;
      if (url) window.location.href = url;
    } catch { /* ignore */ }
    onClose();
  }

  if (list === null || list.length <= 1) return null; // فقط وقتی چند میزکار هست نمایش بده

  return (
    <div style={{ borderBottom: '1px solid var(--rule-soft)', padding: '4px 0 6px', marginBottom: 4 }}>
      <div style={{ padding: '4px 12px', fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', textTransform: 'uppercase', letterSpacing: '.05em' }}>
        میزکارها
      </div>
      {list.map((w) => (
        <button key={w.tenant_id} onClick={() => void pick(w.tenant_id)} disabled={w.is_current}
          style={{
            width: '100%', padding: '7px 12px', textAlign: 'start', fontSize: 12.5,
            background: w.is_current ? 'var(--accent-soft)' : 'transparent',
            color: w.is_current ? 'var(--accent-ink)' : 'var(--ink-2)',
            border: 'none', cursor: w.is_current ? 'default' : 'pointer',
            display: 'flex', alignItems: 'center', gap: 7,
          }}>
          <Icon name="workspace" size={12} />
          <span style={{ flex: 1 }}>{w.tenant_name}</span>
          {w.is_current ? <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ok)' }}>فعال</span> : null}
        </button>
      ))}
    </div>
  );
}
