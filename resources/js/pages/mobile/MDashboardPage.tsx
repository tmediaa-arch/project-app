import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { Skeleton, SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative } from '@/lib/format';

/** ساختارِ دادهٔ داشبورد — یکسان با نسخهٔ دکستاپ. */
interface DashTask { id: number; title: string; due_at: string | null; project?: { title: string; color: string } | null }
interface DashLetter { id: number; subject: string; created_at: string | null }
interface DashColleague { id: number; full_name: string; presence_status: string; last_seen_at: string | null }
interface DashData {
  today_tasks: DashTask[];
  late_tasks: DashTask[];
  recent_letters: DashLetter[];
  colleagues: DashColleague[];
  active_projects: number;
  pending_tasks: number;
  unread_messages: number;
  bookmarks_count: number;
}

export function MDashboardPage() {
  const { user } = useAuth();
  const navigate = useNavigate();
  const t = useT();
  const [data, setData] = useState<DashData | null>(null);
  const [error, setError] = useState('');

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

  return (
    <>
      <div className="m-pad-h anim-fade-up">
        <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textTransform: 'uppercase' }}>
          {greet}
        </div>
        <h1 style={{ fontSize: 19, fontWeight: 600, marginTop: 5 }}>
          {user?.first_name ?? ''} 👋
        </h1>
      </div>

      <div className="m-kpis">
        {data === null ? (
          <>
            <div className="m-kpi"><Skeleton height={12} style={{ width: '60%' }} /><Skeleton height={22} style={{ marginTop: 8 }} /></div>
            <div className="m-kpi"><Skeleton height={12} style={{ width: '60%' }} /><Skeleton height={22} style={{ marginTop: 8 }} /></div>
            <div className="m-kpi"><Skeleton height={12} style={{ width: '60%' }} /><Skeleton height={22} style={{ marginTop: 8 }} /></div>
            <div className="m-kpi"><Skeleton height={12} style={{ width: '60%' }} /><Skeleton height={22} style={{ marginTop: 8 }} /></div>
          </>
        ) : (
          <>
            <div className="m-kpi"><div className="k">{t('tasks.bucket_today')}</div><div className="v">{faNum(data.today_tasks.length)}</div></div>
            <div className="m-kpi warn"><div className="k">{t('tasks.bucket_late')}</div><div className="v">{faNum(data.late_tasks.length)}</div></div>
            <div className="m-kpi"><div className="k">{t('nav.projects')}</div><div className="v">{faNum(data.active_projects)}</div></div>
            <div className="m-kpi"><div className="k">{t('nav.chat')}</div><div className="v">{faNum(data.unread_messages)}</div></div>
          </>
        )}
      </div>

      <div className="m-section-h">
        {t('dashboard.today_tasks')}
        <span className="c">{data ? faNum(data.today_tasks.length) : ''}</span>
      </div>
      <div className="m-list anim-stagger">
        {data === null ? <SkeletonRows count={3} height={56} /> : data.today_tasks.length === 0 ? (
          <div className="m-empty" style={{ padding: '20px 24px' }}>{t('dashboard.no_tasks_today')}</div>
        ) : data.today_tasks.slice(0, 5).map((task) => (
          <div className="m-row" key={task.id} onClick={() => navigate(`/tasks`)}>
            <span className="mr-ic"><Icon name="tasks" size={18} /></span>
            <div className="mr-x">
              <div className="mr-t">{task.title}</div>
              <div className="mr-s">{task.project?.title ?? '—'}</div>
            </div>
            {task.due_at ? <span className="mr-r">{faRelative(task.due_at)}</span> : null}
          </div>
        ))}
      </div>

      {data && data.late_tasks.length > 0 ? (
        <>
          <div className="m-section-h" style={{ color: 'var(--warn)' }}>
            {t('dashboard.late_tasks')} <span className="c">{faNum(data.late_tasks.length)}</span>
          </div>
          <div className="m-list anim-stagger">
            {data.late_tasks.slice(0, 4).map((task) => (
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

      <div className="m-section-h">
        {t('dashboard.recent_letters')}
        {data ? <span className="c">{faNum(data.recent_letters.length)}</span> : null}
      </div>
      <div className="m-list anim-stagger">
        {data === null ? <SkeletonRows count={2} height={56} /> : data.recent_letters.length === 0 ? (
          <div className="m-empty" style={{ padding: '20px 24px' }}>{t('common.empty')}</div>
        ) : data.recent_letters.slice(0, 4).map((l) => (
          <div className="m-row" key={l.id} onClick={() => navigate(`/letters`)}>
            <span className="mr-ic"><Icon name="letters" size={18} /></span>
            <div className="mr-x">
              <div className="mr-t">{l.subject}</div>
              <div className="mr-s">{faRelative(l.created_at)}</div>
            </div>
          </div>
        ))}
      </div>

      <div className="m-section-h">{t('dashboard.team_status')}</div>
      <div className="m-list anim-stagger">
        {data === null ? <SkeletonRows count={3} height={48} /> : data.colleagues.slice(0, 6).map((c) => (
          <div className="m-row" key={c.id}>
            <span className="mr-ic" style={{ position: 'relative' }}>
              {c.full_name.charAt(0)}
              <span style={{
                position: 'absolute', bottom: -1, insetInlineEnd: -1,
                width: 9, height: 9, borderRadius: '50%',
                background: c.presence_status === 'online' ? 'var(--ok)' : 'var(--ink-4)',
                border: '1.5px solid var(--paper)',
              }} />
            </span>
            <div className="mr-x">
              <div className="mr-t">{c.full_name}</div>
              <div className="mr-s">
                {c.presence_status === 'online' ? 'آنلاین' : faRelative(c.last_seen_at)}
              </div>
            </div>
          </div>
        ))}
      </div>

      <div style={{ height: 24 }} />
    </>
  );
}
