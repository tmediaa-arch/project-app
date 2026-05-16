import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { Skeleton, SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative } from '@/lib/format';

interface DashTask {
  id: number; title: string; due_at: string | null;
  project: { id: number; title: string; color: string } | null;
}
interface DashProject {
  id: number; title: string; color: string;
  status: string; progress_percent: number;
}
interface DashColleague {
  id: number; full_name: string; presence_status: string;
  last_completed_task: string | null; last_completed_at: string | null;
}
interface DashLetter {
  id: number; subject: string; kind: string;
  author: string | null; created_at: string | null;
}
interface DashBookmark { id: number; type: string; label: string }
interface DashData {
  summary: {
    tasks_today: number; tasks_overdue: number;
    tasks_active: number; projects_count: number;
    unread_notifications: number;
  };
  tasks_today: DashTask[];
  tasks_overdue: DashTask[];
  projects: DashProject[];
  colleagues: DashColleague[];
  recent_letters: DashLetter[];
  bookmarks: DashBookmark[];
}

const BM_ICON: Record<string, string> = {
  Task: 'tasks', Letter: 'letters', Message: 'chat',
};

export function MDashboardPage() {
  const { user } = useAuth();
  const navigate = useNavigate();
  const t = useT();
  const [data, setData] = useState<DashData | null>(null);
  const [error, setError] = useState('');
  const [taskScope, setTaskScope] = useState<'today' | 'week' | 'all'>('today');
  const [projectScope, setProjectScope] = useState<'mine' | 'all'>('mine');

  useEffect(() => {
    api.get<Envelope<DashData>>('/dashboard')
      .then((r) => setData(r.data.data ?? null))
      .catch((e) => setError(apiError(e)));
  }, []);

  const hour = new Date().getHours();
  const greet = hour < 12 ? t('dashboard.morning')
    : hour < 17 ? t('dashboard.noon')
      : hour < 21 ? t('dashboard.evening')
        : t('dashboard.night');

  if (error) {
    return <div className="m-empty"><span className="ie"><Icon name="alert" size={22} /></span>{error}</div>;
  }

  // فیلتر وظایف براساس scope
  const tasksForScope = (): DashTask[] => {
    if (!data) return [];
    if (taskScope === 'today') return data.tasks_today;
    if (taskScope === 'all') return [...data.tasks_overdue, ...data.tasks_today];
    // week: امروز + ۷ روز آینده
    const now = new Date(); now.setHours(0, 0, 0, 0);
    const week = new Date(); week.setDate(week.getDate() + 7);
    return [...data.tasks_today, ...data.tasks_overdue].filter((t) => {
      if (!t.due_at) return true;
      const d = new Date(t.due_at);
      return d <= week;
    });
  };

  return (
    <>
      {/* Greeting */}
      <div className="m-pad-h anim-fade-up">
        <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textTransform: 'uppercase' }}>
          {greet}
        </div>
        <h1 style={{ fontSize: 19, fontWeight: 600, marginTop: 5 }}>
          {user?.first_name ?? ''} 👋
        </h1>
      </div>

      {/* KPI strip */}
      <div className="m-kpis">
        {data === null ? (
          Array.from({ length: 4 }).map((_, i) => (
            <div className="m-kpi" key={i}>
              <Skeleton height={12} style={{ width: '60%' }} />
              <Skeleton height={22} style={{ marginTop: 8 }} />
            </div>
          ))
        ) : (
          <>
            <div className="m-kpi"><div className="k">{t('tasks.bucket_today')}</div><div className="v">{faNum(data.summary.tasks_today)}</div></div>
            <div className="m-kpi warn"><div className="k">{t('tasks.bucket_late')}</div><div className="v">{faNum(data.summary.tasks_overdue)}</div></div>
            <div className="m-kpi"><div className="k">{t('nav.projects')}</div><div className="v">{faNum(data.summary.projects_count)}</div></div>
            <div className="m-kpi"><div className="k">{t('nav.chat')}</div><div className="v">{faNum(data.summary.unread_notifications)}</div></div>
          </>
        )}
      </div>

      {/* کارهای من */}
      <div className="m-section-h">
        <span>{t('tasks.my_tasks')}</span>
        {data ? (
          <span className="c">
            {faNum(data.summary.tasks_today + data.summary.tasks_overdue)} مورد
            {data.summary.tasks_active > 0 ? ` · ${faNum(data.summary.tasks_active)} درجریان` : ''}
          </span>
        ) : null}
      </div>
      <div className="m-chips" style={{ paddingTop: 0 }}>
        <button className={taskScope === 'today' ? 'm-chip on' : 'm-chip'} onClick={() => setTaskScope('today')}>{t('common.today')}</button>
        <button className={taskScope === 'week' ? 'm-chip on' : 'm-chip'} onClick={() => setTaskScope('week')}>{t('tasks.bucket_week')}</button>
        <button className={taskScope === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setTaskScope('all')}>{t('common.all')}</button>
        <button className="m-chip" style={{ marginInlineStart: 'auto', background: 'var(--ink)', color: 'var(--paper)', borderColor: 'var(--ink)' }} onClick={() => navigate('/tasks')}>
          <Icon name="plus" size={11} /> وظیفه
        </button>
      </div>
      <div className="m-list anim-stagger">
        {data === null ? <SkeletonRows count={3} height={56} /> : tasksForScope().length === 0 ? (
          <div className="m-empty" style={{ padding: '20px 24px' }}>{t('dashboard.no_tasks_today')}</div>
        ) : tasksForScope().slice(0, 5).map((task) => (
          <div className="m-row" key={task.id} onClick={() => navigate('/tasks')}>
            <span style={{
              width: 18, height: 18, border: '1.5px solid var(--rule-strong)',
              background: 'var(--paper)', flex: '0 0 auto', marginTop: 2,
            }} />
            <div className="mr-x">
              <div className="mr-t">{task.title}</div>
              <div className="mr-s" style={{ display: 'flex', gap: 8, alignItems: 'center' }}>
                {task.project ? (
                  <>
                    <span style={{ width: 6, height: 6, borderRadius: '50%', background: task.project.color }} />
                    {task.project.title}
                  </>
                ) : null}
              </div>
            </div>
            {task.due_at ? <span className="mr-r">{faRelative(task.due_at)}</span> : null}
          </div>
        ))}
      </div>

      {/* وظایف تاخیر */}
      {data && data.tasks_overdue.length > 0 ? (
        <>
          <div className="m-section-h" style={{ color: 'var(--warn)' }}>
            {t('dashboard.late_tasks')} <span className="c">{faNum(data.tasks_overdue.length)}</span>
          </div>
          <div className="m-list anim-stagger">
            {data.tasks_overdue.slice(0, 4).map((task) => (
              <div className="m-row" key={task.id} onClick={() => navigate('/tasks')}>
                <span className="mr-ic" style={{ color: 'var(--warn)' }}><Icon name="alert" size={18} /></span>
                <div className="mr-x">
                  <div className="mr-t">{task.title}</div>
                  <div className="mr-s">{task.project?.title ?? '—'}</div>
                </div>
                <span className="mr-r" style={{ color: 'var(--warn)' }}>{faRelative(task.due_at)}</span>
              </div>
            ))}
          </div>
        </>
      ) : null}

      {/* نشان‌شده‌ها (Bookmarks) */}
      {data && data.bookmarks.length > 0 ? (
        <>
          <div className="m-section-h">
            {t('dashboard.bookmarks')} <span className="c">{faNum(data.bookmarks.length)} مورد</span>
          </div>
          <div className="m-list anim-stagger">
            {data.bookmarks.slice(0, 5).map((b) => (
              <div className="m-row" key={`${b.type}-${b.id}`} onClick={() => {
                const url = b.type === 'Task' ? '/tasks'
                  : b.type === 'Letter' ? '/letters'
                    : '/chat';
                navigate(url);
              }}>
                <span className="mr-ic" style={{
                  background: b.type === 'Task' ? 'var(--accent-soft)' : b.type === 'Letter' ? 'var(--ok-soft)' : 'var(--warn-soft)',
                  color: b.type === 'Task' ? 'var(--accent-ink)' : b.type === 'Letter' ? 'oklch(0.42 0.10 150)' : 'var(--warn)',
                  borderColor: 'transparent',
                }}>
                  <Icon name={BM_ICON[b.type] ?? 'pin'} size={14} />
                </span>
                <div className="mr-x">
                  <div className="mr-t">{b.label}</div>
                </div>
                <Icon name="star" size={14} fill />
              </div>
            ))}
          </div>
        </>
      ) : null}

      {/* آخرین نامه‌ها */}
      <div className="m-section-h">
        {t('dashboard.recent_letters')}
        <button onClick={() => navigate('/letters')} style={{ background: 'none', border: 'none', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', cursor: 'pointer' }}>
          مشاهدهٔ همه ←
        </button>
      </div>
      <div className="m-list anim-stagger">
        {data === null ? <SkeletonRows count={2} height={56} /> : data.recent_letters.length === 0 ? (
          <div className="m-empty" style={{ padding: '20px 24px' }}>{t('common.empty')}</div>
        ) : data.recent_letters.slice(0, 4).map((l) => (
          <div className="m-row" key={l.id} onClick={() => navigate('/letters')}>
            <span className="mr-ic" style={{ background: 'var(--ok-soft)', color: 'oklch(0.42 0.10 150)', borderColor: 'transparent' }}>
              <Icon name="letters" size={16} />
            </span>
            <div className="mr-x">
              <div className="mr-t">{l.subject}</div>
              <div className="mr-s">{l.author ?? '—'} · {faRelative(l.created_at)}</div>
            </div>
          </div>
        ))}
      </div>

      {/* وضعیت پروژه‌های فعال */}
      {data && data.projects.length > 0 ? (
        <>
          <div className="m-section-h">
            {t('dashboard.project_overview')} <span className="c">{faNum(data.projects.length)} پروژه</span>
          </div>
          <div className="m-chips" style={{ paddingTop: 0 }}>
            <button className={projectScope === 'mine' ? 'm-chip on' : 'm-chip'} onClick={() => setProjectScope('mine')}>پروژه‌های من</button>
            <button className={projectScope === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setProjectScope('all')}>کلِ میزکار</button>
          </div>
          <div className="m-list anim-stagger">
            {data.projects.slice(0, 4).map((p) => (
              <div className="m-row" key={p.id} onClick={() => navigate(`/projects/${p.id}`)} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 6 }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: 9 }}>
                  <span style={{ width: 4, height: 22, background: p.color }} />
                  <span style={{ flex: 1, fontWeight: 600, fontSize: 13 }}>{p.title}</span>
                  <span className="m-chip" style={{ padding: '1px 8px', height: 'auto', fontSize: 10, background: p.status === 'active' ? 'var(--accent-soft)' : 'var(--paper-2)', color: p.status === 'active' ? 'var(--accent-ink)' : 'var(--ink-3)', border: 'none' }}>
                    {p.status === 'active' ? t('projects.status_active') : t('projects.status_archived')}
                  </span>
                </div>
                <div style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                  <div style={{
                    position: 'absolute', inset: 0, insetInlineEnd: 'auto',
                    width: `${p.progress_percent}%`,
                    background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)',
                  }} />
                </div>
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textAlign: 'end' }}>
                  {faNum(Math.round(p.progress_percent))}٪
                </div>
              </div>
            ))}
          </div>
        </>
      ) : null}

      {/* همکاران · آخرین فعالیت — strip افقی */}
      {data && data.colleagues.length > 0 ? (
        <>
          <div className="m-section-h">
            {t('dashboard.team_status')}
            <button onClick={() => navigate('/monitoring')} style={{ background: 'none', border: 'none', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', cursor: 'pointer' }}>
              همهٔ اعضا ←
            </button>
          </div>
          <div style={{
            display: 'flex', gap: 0, overflowX: 'auto', background: 'var(--paper)',
            borderBlock: '1px solid var(--rule)', WebkitOverflowScrolling: 'touch',
          }} className="anim-stagger">
            {data.colleagues.slice(0, 12).map((c) => (
              <div key={c.id} style={{
                flex: '0 0 auto', width: 120, padding: 12,
                borderInlineStart: '1px solid var(--rule-soft)',
                display: 'flex', flexDirection: 'column', gap: 6, alignItems: 'center',
              }}>
                <span style={{
                  position: 'relative', width: 36, height: 36, borderRadius: '50%',
                  background: 'var(--paper-sunk)', border: '1px solid var(--rule)',
                  display: 'grid', placeItems: 'center', fontSize: 11, fontWeight: 600, color: 'var(--ink-2)',
                }}>
                  {c.full_name.charAt(0)}
                  <span style={{
                    position: 'absolute', bottom: -1, insetInlineEnd: -1, width: 9, height: 9,
                    borderRadius: '50%', background: c.presence_status === 'online' ? 'var(--ok)' : 'var(--ink-4)',
                    border: '1.5px solid var(--paper)',
                  }} />
                </span>
                <div style={{ fontSize: 11.5, fontWeight: 500, textAlign: 'center', whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis', width: '100%' }}>
                  {c.full_name}
                </div>
                {c.last_completed_task ? (
                  <div style={{
                    fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', textAlign: 'center',
                    lineHeight: 1.5, display: '-webkit-box', WebkitLineClamp: 2, WebkitBoxOrient: 'vertical', overflow: 'hidden',
                  }}>
                    {c.last_completed_task}
                  </div>
                ) : null}
              </div>
            ))}
          </div>
        </>
      ) : null}

      <div style={{ height: 24 }} />
    </>
  );
}
