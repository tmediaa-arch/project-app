import { useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { Skeleton, SkeletonRows } from '@/components/Skeleton';
import { faNum } from '@/lib/format';

interface Overview {
  messages_30d: number;
  letters_30d: number;
  tasks_created_30d: number;
  tasks_completed_30d: number;
  active_projects: number;
}

interface ProjectRow {
  id: number; title: string; status: string; progress_percent: number; tasks_count: number;
}

export function MMonitoringPage() {
  const t = useT();
  const [data, setData] = useState<Overview | null>(null);
  const [projects, setProjects] = useState<ProjectRow[] | null>(null);
  const [denied, setDenied] = useState(false);

  useEffect(() => {
    api.get<Envelope<Overview>>('/monitoring/overview')
      .then((r) => setData(r.data.data ?? null))
      .catch((err) => { if (err?.response?.status === 403) setDenied(true); });
    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  if (denied) {
    return <div className="m-empty"><span className="ie"><Icon name="alert" size={22} /></span>برای دسترسی به مانیتورینگ مجوز ندارید.</div>;
  }

  return (
    <>
      <div className="m-kpis">
        {data === null ? (
          Array.from({ length: 4 }).map((_, i) => (
            <div className="m-kpi" key={i}>
              <Skeleton height={11} style={{ width: '60%' }} />
              <Skeleton height={20} style={{ marginTop: 8 }} />
            </div>
          ))
        ) : (
          <>
            <div className="m-kpi"><div className="k">پیام</div><div className="v">{faNum(data.messages_30d)}</div></div>
            <div className="m-kpi"><div className="k">نامه</div><div className="v">{faNum(data.letters_30d)}</div></div>
            <div className="m-kpi"><div className="k">وظایف ساخته</div><div className="v">{faNum(data.tasks_created_30d)}</div></div>
            <div className="m-kpi"><div className="k">وظایف انجام</div><div className="v">{faNum(data.tasks_completed_30d)}</div></div>
          </>
        )}
      </div>

      <div className="m-section-h">پروژه‌ها</div>
      <div className="m-list anim-stagger">
        {projects === null ? <SkeletonRows count={4} height={48} /> : projects.length === 0 ? (
          <div className="m-empty" style={{ padding: 20 }}>{t('common.empty')}</div>
        ) : projects.map((p) => (
          <div className="m-row" key={p.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 6 }}>
            <div style={{ display: 'flex', justifyContent: 'space-between' }}>
              <span style={{ fontWeight: 600 }}>{p.title}</span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{faNum(Math.round(p.progress_percent))}٪</span>
            </div>
            <div style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
              <div style={{
                position: 'absolute', inset: 0, insetInlineEnd: 'auto',
                width: `${p.progress_percent}%`,
                background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)',
              }} />
            </div>
          </div>
        ))}
      </div>

      <div style={{ height: 24 }} />
    </>
  );
}
