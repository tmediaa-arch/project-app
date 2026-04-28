import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative } from '@/lib/format';

interface Overview {
  messages_30d: number;
  letters_30d: number;
  tasks_created_30d: number;
  tasks_completed_30d: number;
  customer_files: number;
  notes: number;
  active_projects: number;
}
interface MemberRow {
  id: number;
  full_name: string;
  tasks_assigned: number;
  tasks_completed: number;
  presence_status: string;
  last_seen_at: string | null;
}
interface ProjectRow {
  id: number;
  title: string;
  status: string;
  progress_percent: number;
  tasks_count: number;
}
interface MonTask {
  id: number;
  title: string;
  state: string;
  progress_percent: number;
  due_at: string | null;
  project: { id: number; title: string } | null;
  creator: string | null;
  assignees: string[];
}

type Tab = 'overview' | 'members' | 'projects' | 'tasks';

const TASK_STATE_LABEL: Record<string, string> = {
  unassigned: 'بدون مسئول', active: 'در حال انجام', paused: 'متوقف',
  completed: 'تکمیل‌شده', archived: 'بایگانی',
};
const PROJECT_STATUS_LABEL: Record<string, string> = {
  active: 'فعال', archived: 'آرشیو', completed: 'تکمیل‌شده',
};

export function MonitoringPage() {
  const [tab, setTab] = useState<Tab>('overview');
  const [denied, setDenied] = useState(false);

  if (denied) {
    return (
      <div className="mon">
        <div className="mon-head"><h1>مانیتورینگ تیم</h1></div>
        <div className="mon-body">
          <div className="anotice warn">برای دسترسی به مانیتورینگ مجوز ندارید.</div>
        </div>
      </div>
    );
  }

  return (
    <div className="mon">
      <div className="mon-head">
        <h1>مانیتورینگ تیم</h1>
        <div className="sub">گزارش‌گیریِ مدیریتیِ فقط‌خواندنی از همهٔ ماژول‌ها</div>
      </div>
      <div className="mon-note">
        <Icon name="monitor" size={13} />
        مانیتورینگ فقط‌خواندنی است و داده‌ای را که جای دیگر ساخته شده رصد می‌کند.
      </div>
      <div className="modtabs">
        <button className={tab === 'overview' ? 'modtab on' : 'modtab'} onClick={() => setTab('overview')}>داشبورد کلی</button>
        <button className={tab === 'members' ? 'modtab on' : 'modtab'} onClick={() => setTab('members')}>اعضا</button>
        <button className={tab === 'projects' ? 'modtab on' : 'modtab'} onClick={() => setTab('projects')}>پروژه‌ها</button>
        <button className={tab === 'tasks' ? 'modtab on' : 'modtab'} onClick={() => setTab('tasks')}>وظایف</button>
      </div>
      {tab === 'overview' ? <OverviewTab onDenied={() => setDenied(true)} /> : null}
      {tab === 'members' ? <MembersTab /> : null}
      {tab === 'projects' ? <ProjectsTab /> : null}
      {tab === 'tasks' ? <TasksTab /> : null}
    </div>
  );
}

function OverviewTab({ onDenied }: { onDenied: () => void }) {
  const [data, setData] = useState<Overview | null>(null);

  useEffect(() => {
    api
      .get<Envelope<Overview>>('/monitoring/overview')
      .then((r) => setData(r.data.data ?? null))
      .catch((err) => { if (err?.response?.status === 403) onDenied(); });
  }, [onDenied]);

  if (!data) return <SkeletonRows count={6} height={48} />;

  const kpis: { k: string; v: number }[] = [
    { k: 'پیام (۳۰ روز)', v: data.messages_30d },
    { k: 'نامه (۳۰ روز)', v: data.letters_30d },
    { k: 'وظایف ساخته‌شده', v: data.tasks_created_30d },
    { k: 'وظایف تکمیل‌شده', v: data.tasks_completed_30d },
    { k: 'پروژه‌های فعال', v: data.active_projects },
    { k: 'پرونده‌های مشتری', v: data.customer_files },
    { k: 'یادداشت‌ها', v: data.notes },
  ];

  return (
    <div className="kpi-strip">
      {kpis.map((kpi) => (
        <div className="kpi" key={kpi.k}>
          <div className="k">{kpi.k}</div>
          <div className="v">{faNum(kpi.v)}</div>
        </div>
      ))}
    </div>
  );
}

function MembersTab() {
  const [rows, setRows] = useState<MemberRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<MemberRow[]>>('/monitoring/members')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  return (
    <div className="mon-body">
      {rows === null ? (
        <SkeletonRows count={4} height={42} />
      ) : rows.length === 0 ? (
        <div className="dcard-empty">عضوی یافت نشد.</div>
      ) : (
        <div className="dtable">
          <div className="dth" style={{ gridTemplateColumns: '1fr 110px 110px 90px 110px' }}>
            <span>عضو</span><span>وظایف تخصیصی</span><span>تکمیل‌شده</span><span>حضور</span><span>آخرین فعالیت</span>
          </div>
          {rows.map((m) => (
            <div className="dtr" key={m.id} style={{ gridTemplateColumns: '1fr 110px 110px 90px 110px' }}>
              <span>{m.full_name}</span>
              <span>{faNum(m.tasks_assigned)}</span>
              <span>{faNum(m.tasks_completed)}</span>
              <span>
                <span className={m.presence_status === 'online' ? 'mon-presence online' : 'mon-presence'}>
                  {m.presence_status === 'online' ? 'آنلاین' : 'آفلاین'}
                </span>
              </span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                {faRelative(m.last_seen_at)}
              </span>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

function ProjectsTab() {
  const [rows, setRows] = useState<ProjectRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  return (
    <div className="mon-body">
      {rows === null ? (
        <SkeletonRows count={4} height={42} />
      ) : rows.length === 0 ? (
        <div className="dcard-empty">پروژه‌ای یافت نشد.</div>
      ) : (
        <div className="dtable">
          <div className="dth" style={{ gridTemplateColumns: '1fr 90px 80px 160px' }}>
            <span>پروژه</span><span>وضعیت</span><span>وظایف</span><span>پیشرفت</span>
          </div>
          {rows.map((p) => (
            <div className="dtr" key={p.id} style={{ gridTemplateColumns: '1fr 90px 80px 160px' }}>
              <span>{p.title}</span>
              <span>{PROJECT_STATUS_LABEL[p.status] ?? p.status}</span>
              <span>{faNum(p.tasks_count)}</span>
              <span style={{ display: 'flex', alignItems: 'center', gap: 8 }}>
                <span className="mon-bar"><span style={{ width: `${p.progress_percent}%` }} /></span>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 10 }}>{faNum(Math.round(p.progress_percent))}٪</span>
              </span>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

function TasksTab() {
  const [rows, setRows] = useState<MonTask[] | null>(null);
  const [state, setState] = useState('');

  const load = useCallback(() => {
    setRows(null);
    api.get<Envelope<MonTask[]>>('/monitoring/tasks', { params: { state: state || undefined } })
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, [state]);

  useEffect(load, [load]);

  return (
    <div className="mon-body">
      <div style={{ display: 'flex', gap: 8, marginBottom: 12, alignItems: 'center' }}>
        <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>فیلتر وضعیت:</span>
        <select
          value={state}
          onChange={(e) => setState(e.target.value)}
          style={{ border: '1px solid var(--rule)', padding: '6px 9px', fontFamily: 'var(--sans)', fontSize: 12 }}
        >
          <option value="">همه</option>
          <option value="active">در حال انجام</option>
          <option value="completed">تکمیل‌شده</option>
          <option value="unassigned">بدون مسئول</option>
        </select>
      </div>
      {rows === null ? (
        <SkeletonRows count={4} height={42} />
      ) : rows.length === 0 ? (
        <div className="dcard-empty">وظیفه‌ای یافت نشد.</div>
      ) : (
        <div className="dtable">
          <div className="dth" style={{ gridTemplateColumns: '1fr 140px 130px 100px' }}>
            <span>وظیفه</span><span>پروژه</span><span>مسئول</span><span>وضعیت</span>
          </div>
          {rows.map((t) => (
            <div className="dtr" key={t.id} style={{ gridTemplateColumns: '1fr 140px 130px 100px' }}>
              <span>{t.title}</span>
              <span style={{ color: 'var(--ink-3)' }}>{t.project?.title ?? '—'}</span>
              <span style={{ color: 'var(--ink-3)' }}>{t.assignees.join('، ') || '—'}</span>
              <span>{TASK_STATE_LABEL[t.state] ?? t.state}</span>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}
