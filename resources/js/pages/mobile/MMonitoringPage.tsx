import { useEffect, useMemo, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { Skeleton, SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative, initials } from '@/lib/format';

interface Overview {
  messages_30d: number;
  letters_30d: number;
  tasks_created_30d: number;
  tasks_completed_30d: number;
  active_projects: number;
}
interface ChartBucket { date: string; count: number }
interface TasksDonut {
  completed: number; active: number; late: number; unassigned: number; completion_rate: number;
}
interface MemberRow {
  id: number; full_name: string; tasks_assigned: number; tasks_completed: number;
  presence_status: string; last_seen_at: string | null;
}
interface ProjectRow {
  id: number; title: string; status: string; progress_percent: number; tasks_count: number;
}
interface TaskRow {
  id: number; title: string; state: string;
  project: { id: number; title: string } | null;
  assignees: string[]; due_at: string | null;
}
interface MemberDetail {
  id: number; full_name: string; role: string; position: string | null; mobile: string | null;
  messages_30d: number; letters_30d: number;
  tasks_assigned: number; tasks_completed_30d: number; tasks_late: number;
  customer_files: number; notes: number;
  presence_status: string; last_seen_at: string | null;
}

type Tab = 'overview' | 'members' | 'projects' | 'tasks';

export function MMonitoringPage() {
  const [tab, setTab] = useState<Tab>('overview');
  const [denied, setDenied] = useState(false);

  if (denied) {
    return <div className="m-empty"><span className="ie"><Icon name="alert" size={22} /></span>برای دسترسی به مانیتورینگ مجوز ندارید.</div>;
  }

  return (
    <>
      <div className="m-tabs anim-fade-up">
        <button className={tab === 'overview' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('overview')}>نمای کلی</button>
        <button className={tab === 'members' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('members')}>اعضا</button>
        <button className={tab === 'projects' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('projects')}>پروژه‌ها</button>
        <button className={tab === 'tasks' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('tasks')}>وظایف</button>
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'overview' ? <OverviewTab onDenied={() => setDenied(true)} /> : null}
        {tab === 'members' ? <MembersTab /> : null}
        {tab === 'projects' ? <ProjectsTab /> : null}
        {tab === 'tasks' ? <TasksTab /> : null}
      </div>

      <div style={{ height: 24 }} />
    </>
  );
}

function OverviewTab({ onDenied }: { onDenied: () => void }) {
  const [data, setData] = useState<Overview | null>(null);
  const [conv, setConv] = useState<ChartBucket[] | null>(null);
  const [letters, setLetters] = useState<ChartBucket[] | null>(null);
  const [donut, setDonut] = useState<TasksDonut | null>(null);
  const [projects, setProjects] = useState<ProjectRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<Overview>>('/monitoring/overview')
      .then((r) => setData(r.data.data ?? null))
      .catch((err) => { if (err?.response?.status === 403) onDenied(); });
    api.get<Envelope<{ buckets: ChartBucket[] }>>('/monitoring/chart', { params: { metric: 'messages' } })
      .then((r) => setConv(r.data.data?.buckets ?? []))
      .catch(() => setConv([]));
    api.get<Envelope<{ buckets: ChartBucket[] }>>('/monitoring/chart', { params: { metric: 'letters' } })
      .then((r) => setLetters(r.data.data?.buckets ?? []))
      .catch(() => setLetters([]));
    api.get<Envelope<TasksDonut>>('/monitoring/tasks-donut')
      .then((r) => setDonut(r.data.data ?? null))
      .catch(() => setDonut(null));
    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, [onDenied]);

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
            <div className="m-kpi"><div className="k">پیام (۳۰ روز)</div><div className="v">{faNum(data.messages_30d)}</div></div>
            <div className="m-kpi"><div className="k">نامه (۳۰ روز)</div><div className="v">{faNum(data.letters_30d)}</div></div>
            <div className="m-kpi"><div className="k">وظایف ساخته</div><div className="v">{faNum(data.tasks_created_30d)}</div></div>
            <div className="m-kpi"><div className="k">وظایف انجام</div><div className="v">{faNum(data.tasks_completed_30d)}</div></div>
          </>
        )}
      </div>

      <div className="m-section-h">گفتگوها <span style={{ fontWeight: 400, color: 'var(--ink-4)' }}>(۳۰ روز گذشته)</span></div>
      <div className="m-pad"><BarChartMobile buckets={conv} color="var(--accent)" /></div>

      <div className="m-section-h">نامه‌ها <span style={{ fontWeight: 400, color: 'var(--ink-4)' }}>(۳۰ روز گذشته)</span></div>
      <div className="m-pad"><BarChartMobile buckets={letters} color="var(--ink)" /></div>

      <div className="m-section-h">میزانِ تکمیلِ وظایف</div>
      <div className="m-pad">
        <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14, display: 'flex', alignItems: 'center', gap: 16 }}>
          {donut === null ? (
            <div className="sk-chart" style={{ width: 90, height: 90, borderRadius: '50%' }} />
          ) : (
            <>
              <DonutMobile data={donut} />
              <div style={{ flex: 1 }}>
                <Legend color="var(--ok)" label="تکمیل" value={donut.completed} />
                <Legend color="var(--accent)" label="در جریان" value={donut.active} />
                <Legend color="var(--warn)" label="تأخیر" value={donut.late} />
                <Legend color="var(--paper-sunk)" label="بدون مسئول" value={donut.unassigned} />
              </div>
            </>
          )}
        </div>
      </div>

      <div className="m-section-h">وضعیتِ پروژه‌ها</div>
      <div className="m-pad">
        <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14 }}>
          {projects === null ? (
            <SkeletonRows count={4} height={18} />
          ) : projects.length === 0 ? (
            <div style={{ fontSize: 12, color: 'var(--ink-3)', textAlign: 'center' }}>پروژه‌ای یافت نشد.</div>
          ) : (
            <div style={{ display: 'flex', flexDirection: 'column', gap: 8 }}>
              {projects.slice(0, 6).map((p) => (
                <div key={p.id} style={{ display: 'grid', gridTemplateColumns: '1fr 80px 36px', gap: 8, alignItems: 'center', fontSize: 11.5 }}>
                  <span style={{ overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>{p.title}</span>
                  <span style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                    <span style={{
                      position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${p.progress_percent}%`,
                      background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)',
                    }} />
                  </span>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 10, textAlign: 'end' }}>{faNum(Math.round(p.progress_percent))}٪</span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </>
  );
}

function BarChartMobile({ buckets, color }: { buckets: ChartBucket[] | null; color: string }) {
  const max = useMemo(() => Math.max(1, ...(buckets ?? []).map((b) => b.count)), [buckets]);
  return (
    <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14 }}>
      {buckets === null ? (
        <div className="sk-chart" style={{ height: 96 }} />
      ) : (
        <>
          <div style={{ display: 'flex', alignItems: 'flex-end', gap: 2, height: 96 }}>
            {buckets.map((b, i) => (
              <div key={i} title={`${b.date}: ${faNum(b.count)}`} style={{
                flex: 1, background: color,
                height: `${Math.max(3, (b.count / max) * 100)}%`,
                minHeight: 3,
                animation: `bar-grow 600ms cubic-bezier(.2,.85,.4,1) both`,
                animationDelay: `${i * 14}ms`,
                transformOrigin: 'bottom',
              } as React.CSSProperties} />
            ))}
          </div>
          <div style={{ display: 'flex', justifyContent: 'space-between', fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-4)', marginTop: 7 }}>
            <span>۴ هفته پیش</span>
            <span>این هفته</span>
          </div>
        </>
      )}
    </div>
  );
}

function DonutMobile({ data }: { data: TasksDonut }) {
  const total = Math.max(1, data.completed + data.active + data.late + data.unassigned);
  const c1 = (data.completed / total) * 100;
  const c2 = c1 + (data.active / total) * 100;
  const c3 = c2 + (data.late / total) * 100;
  const gradient = `conic-gradient(var(--ok) 0 ${c1}%, var(--accent) ${c1}% ${c2}%, var(--warn) ${c2}% ${c3}%, var(--paper-sunk) ${c3}% 100%)`;
  return (
    <div style={{ width: 90, height: 90, borderRadius: '50%', background: gradient, position: 'relative', flex: '0 0 auto' }}>
      <div style={{
        position: 'absolute', inset: 18, background: 'var(--paper)', borderRadius: '50%',
        display: 'grid', placeItems: 'center', fontFamily: 'var(--mono)', fontWeight: 600, fontSize: 16,
      }}>
        {faNum(data.completion_rate)}٪
      </div>
    </div>
  );
}

function Legend({ color, label, value }: { color: string; label: string; value: number }) {
  return (
    <div style={{ display: 'flex', alignItems: 'center', gap: 7, fontSize: 12, marginBottom: 5 }}>
      <span style={{ width: 11, height: 11, background: color, flex: '0 0 auto' }} />
      <span>{label}</span>
      <span style={{ marginInlineStart: 'auto', fontFamily: 'var(--mono)', fontSize: 11 }}>{faNum(value)}</span>
    </div>
  );
}

function MembersTab() {
  const [rows, setRows] = useState<MemberRow[] | null>(null);
  const [selected, setSelected] = useState<number | null>(null);

  useEffect(() => {
    api.get<Envelope<MemberRow[]>>('/monitoring/members')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  if (rows === null) return <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>;

  return (
    <>
      <div className="m-list anim-stagger">
        {rows.map((m) => (
          <div className="m-row" key={m.id} onClick={() => setSelected(m.id)}>
            <span className="mr-ic" style={{ borderRadius: '50%', position: 'relative' }}>
              {initials(m.full_name)}
              <span style={{
                position: 'absolute', bottom: -1, insetInlineEnd: -1, width: 9, height: 9,
                borderRadius: '50%', background: m.presence_status === 'online' ? 'var(--ok)' : 'var(--ink-4)',
                border: '1.5px solid var(--paper)',
              }} />
            </span>
            <div className="mr-x">
              <div className="mr-t">{m.full_name}</div>
              <div className="mr-s">
                {faNum(m.tasks_assigned)} وظیفه · {faNum(m.tasks_completed)} انجام · {faRelative(m.last_seen_at)}
              </div>
            </div>
            <Icon name="caret" size={14} />
          </div>
        ))}
      </div>
      {selected !== null ? (
        <MemberDetailSheet id={selected} onClose={() => setSelected(null)} />
      ) : null}
    </>
  );
}

function MemberDetailSheet({ id, onClose }: { id: number; onClose: () => void }) {
  const [data, setData] = useState<MemberDetail | null>(null);

  useEffect(() => {
    api.get<Envelope<MemberDetail>>(`/monitoring/members/${id}`)
      .then((r) => setData(r.data.data ?? null))
      .catch(() => setData(null));
  }, [id]);

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{data ? data.full_name : 'پروفایلِ عضو'}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          {data === null ? (
            <div style={{ padding: 14 }}><SkeletonRows count={5} height={42} /></div>
          ) : (
            <>
              <div style={{ display: 'flex', alignItems: 'center', gap: 12, padding: 14 }}>
                <span className="mr-ic" style={{ width: 56, height: 56, borderRadius: '50%', fontSize: 18, fontWeight: 700 }}>
                  {initials(data.full_name)}
                </span>
                <div style={{ flex: 1 }}>
                  <div style={{ fontWeight: 600, fontSize: 14 }}>{data.full_name}</div>
                  <div style={{ fontSize: 11, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>
                    {data.position ?? '—'} · {data.mobile ?? '—'}
                  </div>
                  <div style={{ marginTop: 4, fontSize: 11 }}>
                    <span style={{
                      display: 'inline-block', padding: '2px 8px',
                      background: data.presence_status === 'online' ? 'var(--ok-soft, #e6f7e6)' : 'var(--paper-sunk)',
                      color: data.presence_status === 'online' ? 'var(--ok)' : 'var(--ink-3)',
                      fontFamily: 'var(--mono)', fontSize: 9.5,
                    }}>
                      {data.presence_status === 'online' ? 'آنلاین' : 'آفلاین'}
                    </span>
                    <span style={{ marginInlineStart: 8, color: 'var(--ink-3)', fontSize: 10 }}>{faRelative(data.last_seen_at)}</span>
                  </div>
                </div>
              </div>

              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 8, padding: '0 14px' }}>
                <div className="m-kpi"><div className="k">پیام</div><div className="v">{faNum(data.messages_30d)}</div></div>
                <div className="m-kpi"><div className="k">نامه</div><div className="v">{faNum(data.letters_30d)}</div></div>
                <div className="m-kpi"><div className="k">وظیفه‌های من</div><div className="v">{faNum(data.tasks_assigned)}</div></div>
                <div className="m-kpi"><div className="k">تکمیل</div><div className="v">{faNum(data.tasks_completed_30d)}</div></div>
                <div className="m-kpi"><div className="k">تأخیر</div><div className="v" style={{ color: 'var(--warn)' }}>{faNum(data.tasks_late)}</div></div>
                <div className="m-kpi"><div className="k">پرونده‌های مشتری</div><div className="v">{faNum(data.customer_files)}</div></div>
              </div>

              <div className="m-section-h">نقش و سمت</div>
              <div className="m-list">
                <div className="m-row"><div className="mr-x"><div className="mr-t">نقش</div><div className="mr-s">{data.role}</div></div></div>
                <div className="m-row"><div className="mr-x"><div className="mr-t">سمت</div><div className="mr-s">{data.position ?? '—'}</div></div></div>
                <div className="m-row"><div className="mr-x"><div className="mr-t">یادداشت‌ها</div><div className="mr-s">{faNum(data.notes)}</div></div></div>
              </div>
            </>
          )}
        </div>
      </div>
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

  if (rows === null) return <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>;

  const maxTasks = Math.max(1, ...rows.map((p) => p.tasks_count));

  return (
    <>
      <div className="m-section-h">مقایسهٔ تعدادِ وظایف</div>
      <div className="m-pad">
        <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14 }}>
          {rows.length === 0 ? (
            <div style={{ fontSize: 12, color: 'var(--ink-3)', textAlign: 'center' }}>پروژه‌ای یافت نشد.</div>
          ) : (
            <div style={{ display: 'flex', alignItems: 'flex-end', gap: 4, height: 110 }}>
              {rows.slice(0, 8).map((p, i) => (
                <div key={p.id} style={{ flex: 1, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 4 }}>
                  <div style={{
                    width: '100%',
                    background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)',
                    height: `${Math.max(6, (p.tasks_count / maxTasks) * 88)}px`,
                    animation: `bar-grow 600ms cubic-bezier(.2,.85,.4,1) both`,
                    animationDelay: `${i * 30}ms`,
                    transformOrigin: 'bottom',
                  } as React.CSSProperties} title={`${p.title}: ${p.tasks_count}`} />
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 8.5, color: 'var(--ink-3)', textAlign: 'center', overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap', width: '100%' }}>
                    {p.title.length > 6 ? `${p.title.slice(0, 6)}…` : p.title}
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>

      <div className="m-section-h">فهرستِ پروژه‌ها</div>
      <div className="m-list anim-stagger">
        {rows.map((p) => (
          <div className="m-row" key={p.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 6 }}>
            <div style={{ display: 'flex', justifyContent: 'space-between' }}>
              <span style={{ fontWeight: 600 }}>{p.title}</span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{faNum(Math.round(p.progress_percent))}٪</span>
            </div>
            <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
              {faNum(p.tasks_count)} وظیفه · {p.status}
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
    </>
  );
}

function TasksTab() {
  const [rows, setRows] = useState<TaskRow[] | null>(null);
  const [state, setState] = useState('');

  useEffect(() => {
    setRows(null);
    api.get<Envelope<TaskRow[]>>('/monitoring/tasks', { params: { state: state || undefined } })
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, [state]);

  const STATE_LABEL: Record<string, string> = {
    unassigned: 'بدون مسئول', active: 'در حال انجام', paused: 'متوقف', completed: 'تکمیل', archived: 'بایگانی',
  };

  return (
    <>
      <div className="m-chips">
        <button className={state === '' ? 'm-chip on' : 'm-chip'} onClick={() => setState('')}>همه</button>
        <button className={state === 'active' ? 'm-chip on' : 'm-chip'} onClick={() => setState('active')}>در جریان</button>
        <button className={state === 'completed' ? 'm-chip on' : 'm-chip'} onClick={() => setState('completed')}>تکمیل</button>
        <button className={state === 'unassigned' ? 'm-chip on' : 'm-chip'} onClick={() => setState('unassigned')}>بدون مسئول</button>
      </div>

      {rows === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>
      ) : rows.length === 0 ? (
        <div className="m-empty">وظیفه‌ای یافت نشد.</div>
      ) : (
        <div className="m-list anim-stagger">
          {rows.map((t) => (
            <div className="m-row" key={t.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
              <div style={{ fontWeight: 600, fontSize: 13 }}>{t.title}</div>
              <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', display: 'flex', gap: 9 }}>
                {t.project ? <span>{t.project.title}</span> : null}
                <span>· {t.assignees.join('، ') || '—'}</span>
                <span style={{ marginInlineStart: 'auto' }}>{STATE_LABEL[t.state] ?? t.state}</span>
              </div>
            </div>
          ))}
        </div>
      )}
    </>
  );
}
