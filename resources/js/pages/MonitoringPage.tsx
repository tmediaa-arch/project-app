import { useCallback, useEffect, useMemo, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { SkeletonRows, Skeleton } from '@/components/Skeleton';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/pages/monitoring.css';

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
interface MonCustomer {
  id: number;
  title: string;
  owner: string | null;
  members_count: number;
  interactions_count: number;
  opportunities_count: number;
  created_at: string | null;
}
interface MonMeeting {
  id: number;
  title: string;
  type: string;
  state: string;
  held_at: string | null;
  creator: string | null;
  project: { id: number; title: string } | null;
}
interface ChartBucket { date: string; count: number }
interface TasksDonut {
  completed: number;
  active: number;
  late: number;
  unassigned: number;
  completion_rate: number;
}
interface MemberDetail {
  id: number;
  full_name: string;
  mobile: string;
  role: string;
  position: string | null;
  presence_status: string;
  last_seen_at: string | null;
  messages_30d: number;
  letters_30d: number;
  tasks_assigned: number;
  tasks_completed_30d: number;
  tasks_late: number;
  customer_files: number;
  notes: number;
}

type Tab = 'overview' | 'members' | 'projects' | 'tasks' | 'customers' | 'meetings' | 'analyzer';

const TASK_STATE_LABEL: Record<string, string> = {
  unassigned: 'بدون مسئول', active: 'در حال انجام', paused: 'متوقف',
  completed: 'تکمیل‌شده', archived: 'بایگانی',
};
const MEETING_STATE_LABEL: Record<string, string> = {
  draft: 'پیش‌نویس', signing: 'در حال امضا', signed: 'امضا شده',
  operational: 'عملیاتی', archived: 'بایگانی',
};

export function MonitoringPage() {
  const [tab, setTab] = useState<Tab>('overview');
  const [denied, setDenied] = useState(false);
  const [selectedMember, setSelectedMember] = useState<number | null>(null);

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
        <div className="sub">گزارش‌گیریِ مدیریتیِ فقط‌خواندنی · ۳۰ روز گذشته</div>
      </div>
      <div className="mon-note">
        <Icon name="monitor" size={13} />
        مانیتورینگ فقط‌خواندنی است — داده‌ای را که جای دیگر ساخته شده رصد می‌کند. دسترسی نیازمندِ مجوز مانیتورینگ است.
      </div>
      <div className="modtabs">
        {([
          ['overview', 'نمای کلی', 'monitor'],
          ['members', 'اعضا', 'crm'],
          ['projects', 'پروژه‌ها', 'projects'],
          ['tasks', 'وظایف', 'tasks'],
          ['customers', 'پروندهٔ مشتریان', 'user'],
          ['meetings', 'صورت‌جلسات', 'meetings'],
          ['analyzer', 'تحلیلگر', 'monitor'],
        ] as Array<[Tab, string, string]>).map(([key, label, icon]) => (
          <button key={key} className={tab === key ? 'modtab on' : 'modtab'} onClick={() => setTab(key)}>
            <Icon name={icon} size={14} />
            {label}
          </button>
        ))}
      </div>

      <div className="mon-body anim-tab" key={tab}>
        {tab === 'overview' ? <OverviewTab onDenied={() => setDenied(true)} /> : null}
        {tab === 'members' ? <MembersTab onSelect={setSelectedMember} /> : null}
        {tab === 'projects' ? <ProjectsTab /> : null}
        {tab === 'tasks' ? <TasksTab /> : null}
        {tab === 'customers' ? <CustomersTab /> : null}
        {tab === 'meetings' ? <MeetingsTab /> : null}
        {tab === 'analyzer' ? <AnalyzerTab /> : null}
      </div>

      {selectedMember ? (
        <MemberDetailDrawer id={selectedMember} onClose={() => setSelectedMember(null)} />
      ) : null}
    </div>
  );
}

/* ───────────────── Overview ───────────────── */

function OverviewTab({ onDenied }: { onDenied: () => void }) {
  const [data, setData] = useState<Overview | null>(null);
  const [convChart, setConvChart] = useState<ChartBucket[] | null>(null);
  const [lettersChart, setLettersChart] = useState<ChartBucket[] | null>(null);
  const [donut, setDonut] = useState<TasksDonut | null>(null);
  const [projects, setProjects] = useState<ProjectRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<Overview>>('/monitoring/overview')
      .then((r) => setData(r.data.data ?? null))
      .catch((err) => { if (err?.response?.status === 403) onDenied(); });

    api.get<Envelope<{ buckets: ChartBucket[] }>>('/monitoring/chart', { params: { metric: 'messages' } })
      .then((r) => setConvChart(r.data.data?.buckets ?? []))
      .catch(() => setConvChart([]));

    api.get<Envelope<{ buckets: ChartBucket[] }>>('/monitoring/chart', { params: { metric: 'letters' } })
      .then((r) => setLettersChart(r.data.data?.buckets ?? []))
      .catch(() => setLettersChart([]));

    api.get<Envelope<TasksDonut>>('/monitoring/tasks-donut')
      .then((r) => setDonut(r.data.data ?? null))
      .catch(() => setDonut(null));

    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, [onDenied]);

  const kpis = data ? [
    { k: 'پیام (۳۰ روز)', v: data.messages_30d },
    { k: 'نامه (۳۰ روز)', v: data.letters_30d },
    { k: 'وظایفِ ساخته‌شده', v: data.tasks_created_30d },
    { k: 'وظایفِ تکمیل‌شده', v: data.tasks_completed_30d },
  ] : null;

  return (
    <>
      <div className="kpi-strip">
        {kpis === null ? (
          Array.from({ length: 4 }).map((_, i) => (
            <div className="kpi" key={i}>
              <Skeleton height={10} style={{ width: '50%' }} />
              <Skeleton height={26} style={{ marginTop: 8 }} />
            </div>
          ))
        ) : kpis.map((kpi) => (
          <div className="kpi anim-fade-up" key={kpi.k}>
            <div className="k">{kpi.k}</div>
            <div className="v">{faNum(kpi.v)}</div>
          </div>
        ))}
      </div>

      <div className="mon-grid">
        <BarChartCard title="گفتگوها" rng="۳۰ روز گذشته" buckets={convChart} variant="accent" />
        <BarChartCard title="نامه‌ها" rng="۳۰ روز گذشته" buckets={lettersChart} variant="alt" />

        <div className="chartc">
          <h3>میزان انجام کارها<span className="rng">۳۰ روز گذشته</span></h3>
          <div className="ch-in">
            {donut === null ? (
              <div className="sk-chart" style={{ height: 120 }} />
            ) : (
              <TasksDonutChart data={donut} />
            )}
          </div>
        </div>

        <div className="chartc">
          <h3>وضعیتِ پروژه‌ها<span className="rng">{faNum(projects?.length ?? 0)} پروژه</span></h3>
          <div className="ch-in">
            {projects === null ? (
              <SkeletonRows count={4} height={16} />
            ) : projects.length === 0 ? (
              <div className="dcard-empty">پروژه‌ای یافت نشد.</div>
            ) : (
              <div className="pbar-list">
                {projects.slice(0, 6).map((p) => (
                  <div className="pbl" key={p.id}>
                    <span className="pn">{p.title}</span>
                    <span className="pt"><i
                      className={p.progress_percent >= 80 ? 'ok' : p.progress_percent < 30 ? 'late' : ''}
                      style={{ width: `${p.progress_percent}%` }}
                    /></span>
                    <span className="pp">{faNum(Math.round(p.progress_percent))}٪</span>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>
    </>
  );
}

function BarChartCard({ title, rng, buckets, variant }: {
  title: string; rng: string; buckets: ChartBucket[] | null; variant: 'accent' | 'alt' | 'ok';
}) {
  const max = useMemo(() => {
    if (!buckets) return 1;
    return Math.max(1, ...buckets.map((b) => b.count));
  }, [buckets]);

  return (
    <div className="chartc">
      <h3>{title}<span className="rng">{rng}</span></h3>
      <div className="ch-in">
        {buckets === null ? (
          <div className="sk-chart" style={{ height: 96 }} />
        ) : (
          <>
            <div className="bars">
              {buckets.map((b, i) => (
                <div
                  className={variant === 'alt' ? 'b alt' : variant === 'ok' ? 'b ok' : 'b'}
                  key={i}
                  style={{ height: `${Math.max(3, (b.count / max) * 100)}%`, animationDelay: `${i * 12}ms` }}
                  title={`${b.date}: ${faNum(b.count)}`}
                />
              ))}
            </div>
            <div className="bars-x">
              <span>۴ هفته پیش</span>
              <span>این هفته</span>
            </div>
          </>
        )}
      </div>
    </div>
  );
}

function TasksDonutChart({ data }: { data: TasksDonut }) {
  const total = Math.max(1, data.completed + data.active + data.late + data.unassigned);
  const pctC = (data.completed / total) * 100;
  const pctA = (data.active / total) * 100;
  const pctL = (data.late / total) * 100;
  const c1 = pctC;
  const c2 = c1 + pctA;
  const c3 = c2 + pctL;
  const gradient = `conic-gradient(var(--ok) 0 ${c1}%, var(--accent) ${c1}% ${c2}%, var(--warn) ${c2}% ${c3}%, var(--paper-sunk) ${c3}% 100%)`;

  return (
    <div className="donut-row">
      <div className="donut" style={{ background: gradient }}>
        <div className="dc">{faNum(data.completion_rate)}٪</div>
      </div>
      <div className="legend">
        <div className="li">
          <span className="sw" style={{ background: 'var(--ok)' }} />تکمیل‌شده
          <span className="lv">{faNum(data.completed)}</span>
        </div>
        <div className="li">
          <span className="sw" style={{ background: 'var(--accent)' }} />در جریان
          <span className="lv">{faNum(data.active)}</span>
        </div>
        <div className="li">
          <span className="sw" style={{ background: 'var(--warn)' }} />دارای تأخیر
          <span className="lv">{faNum(data.late)}</span>
        </div>
        <div className="li">
          <span className="sw" style={{ background: 'var(--paper-sunk)', border: '1px solid var(--rule)' }} />بدون مسئول
          <span className="lv">{faNum(data.unassigned)}</span>
        </div>
      </div>
    </div>
  );
}

/* ───────────────── Members ───────────────── */

function MembersTab({ onSelect }: { onSelect: (id: number) => void }) {
  const [rows, setRows] = useState<MemberRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<MemberRow[]>>('/monitoring/members')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  if (rows === null) return <SkeletonRows count={5} height={56} />;
  if (rows.length === 0) return <div className="dcard-empty">عضوی یافت نشد.</div>;

  return (
    <div className="mlist anim-stagger">
      <div className="mrow2 head">
        <span />
        <span>عضو</span>
        <span style={{ textAlign: 'center' }}>وظایف من</span>
        <span style={{ textAlign: 'center' }}>انجام‌شده</span>
        <span style={{ textAlign: 'center' }}>حضور</span>
        <span style={{ textAlign: 'center' }}>آخرین فعالیت</span>
        <span />
      </div>
      {rows.map((m) => (
        <div className="mrow2" key={m.id} onClick={() => onSelect(m.id)}>
          <span className="mav2">{initials(m.full_name)}</span>
          <div>
            <div className="mn2">
              <span className={m.presence_status === 'online' ? 'pres-dot on' : 'pres-dot off'} />
              {m.full_name}
            </div>
            <div className="mp2">{TASK_STATE_LABEL[m.presence_status] ?? ''}</div>
          </div>
          <span className="mc2">{faNum(m.tasks_assigned)}</span>
          <span className="mc2">{faNum(m.tasks_completed)}</span>
          <span style={{ textAlign: 'center' }}>
            <span className={m.presence_status === 'online' ? 'mon-presence online' : 'mon-presence'}>
              {m.presence_status === 'online' ? 'آنلاین' : 'آفلاین'}
            </span>
          </span>
          <span className="mp2" style={{ textAlign: 'center' }}>{faRelative(m.last_seen_at)}</span>
          <span style={{ color: 'var(--ink-3)' }}><Icon name="caret" size={14} /></span>
        </div>
      ))}
    </div>
  );
}

/* ───────────────── Projects ───────────────── */

function ProjectsTab() {
  const [rows, setRows] = useState<ProjectRow[] | null>(null);
  const [donut, setDonut] = useState<TasksDonut | null>(null);

  useEffect(() => {
    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
    api.get<Envelope<TasksDonut>>('/monitoring/tasks-donut')
      .then((r) => setDonut(r.data.data ?? null))
      .catch(() => setDonut(null));
  }, []);

  return (
    <div className="mon-grid">
      <div className="chartc">
        <h3>وضعیتِ کلیِ پروژه‌ها</h3>
        <div className="ch-in">
          {donut === null ? (
            <div className="sk-chart" style={{ height: 120 }} />
          ) : (
            <TasksDonutChart data={donut} />
          )}
        </div>
      </div>

      <div className="chartc">
        <h3>نرخِ پیشرفتِ پروژه‌ها<span className="rng">{rows ? faNum(rows.length) : ''} پروژه</span></h3>
        <div className="ch-in">
          {rows === null ? (
            <SkeletonRows count={4} height={16} />
          ) : rows.length === 0 ? (
            <div className="dcard-empty">پروژه‌ای یافت نشد.</div>
          ) : (
            <div className="pbar-list">
              {rows.map((p) => (
                <div className="pbl" key={p.id}>
                  <span className="pn">{p.title}</span>
                  <span className="pt"><i
                    className={p.progress_percent >= 80 ? 'ok' : p.progress_percent < 30 ? 'late' : ''}
                    style={{ width: `${p.progress_percent}%` }}
                  /></span>
                  <span className="pp">{faNum(Math.round(p.progress_percent))}٪</span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>

      <div className="chartc wide">
        <h3>وضعیتِ پروژه‌ها به‌تفکیک</h3>
        <div className="ch-in">
          {rows === null ? (
            <div className="sk-chart" style={{ height: 130 }} />
          ) : rows.length === 0 ? (
            <div className="dcard-empty">پروژه‌ای یافت نشد.</div>
          ) : (
            <>
              <div className="bars tall">
                {rows.map((p, i) => (
                  <div
                    className={p.progress_percent >= 80 ? 'b ok' : p.progress_percent < 30 ? 'b alt' : 'b'}
                    key={p.id}
                    style={{ height: `${Math.max(3, p.progress_percent)}%`, animationDelay: `${i * 30}ms` }}
                    title={`${p.title}: ${faNum(Math.round(p.progress_percent))}٪`}
                  />
                ))}
              </div>
              <div className="bars-x">
                {rows.length > 0 ? <span>{rows[0].title}</span> : null}
                {rows.length > 1 ? <span>{rows[rows.length - 1].title}</span> : null}
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}

/* ───────────────── Tasks ───────────────── */

function TasksTab() {
  const [rows, setRows] = useState<MonTask[] | null>(null);
  const [state, setState] = useState('');
  const [creator, setCreator] = useState('');
  const [assignee, setAssignee] = useState('');

  const load = useCallback(() => {
    setRows(null);
    api.get<Envelope<MonTask[]>>('/monitoring/tasks', {
      params: { state: state || undefined, creator: creator || undefined, assignee: assignee || undefined },
    })
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, [state, creator, assignee]);

  useEffect(load, [load]);

  return (
    <>
      <div className="fbar">
        <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>فیلتر:</span>

        <FilterSelect label="ایجادکننده" value={creator} onChange={setCreator}
          options={[['', 'همه'], ['me', 'من']]} />
        <FilterSelect label="مسئول" value={assignee} onChange={setAssignee}
          options={[['', 'همه'], ['me', 'من'], ['none', 'بدون مسئول']]} />
        <FilterSelect label="وضعیت" value={state} onChange={setState}
          options={[['', 'همه'], ['active', 'در جریان'], ['completed', 'تکمیل‌شده'],
            ['paused', 'متوقف'], ['unassigned', 'بدون مسئول']]} />

        <span className="fcount">{rows ? `${faNum(rows.length)} وظیفه` : ''}</span>
      </div>

      {rows === null ? (
        <SkeletonRows count={5} height={48} />
      ) : rows.length === 0 ? (
        <div className="dcard-empty">وظیفه‌ای یافت نشد.</div>
      ) : (
        <div className="dtable anim-stagger">
          <div className="dth" style={{ gridTemplateColumns: '1fr 140px 130px 110px 90px' }}>
            <span>عنوانِ وظیفه</span>
            <span>پروژه</span>
            <span>مسئول</span>
            <span>وضعیت</span>
            <span>سررسید</span>
          </div>
          {rows.map((t) => (
            <div className="dtr" key={t.id} style={{ gridTemplateColumns: '1fr 140px 130px 110px 90px' }}>
              <span><b style={{ fontWeight: 600 }}>{t.title}</b></span>
              <span style={{ color: 'var(--ink-3)' }}>{t.project?.title ?? '—'}</span>
              <span style={{ color: 'var(--ink-3)' }}>{t.assignees.join('، ') || '—'}</span>
              <span>
                <span className={`spill ${stateSpill(t.state, t.due_at)}`}>
                  <span className="d" />
                  {TASK_STATE_LABEL[t.state] ?? t.state}
                </span>
              </span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                {t.due_at ? faRelative(t.due_at) : '—'}
              </span>
            </div>
          ))}
        </div>
      )}
    </>
  );
}

function stateSpill(state: string, due: string | null): string {
  if (state === 'completed') return 'done';
  if (due && new Date(due) < new Date()) return 'late';
  if (state === 'active') return 'prog';
  return 'wait';
}

function FilterSelect({ label, value, onChange, options }: {
  label: string;
  value: string;
  onChange: (v: string) => void;
  options: Array<[string, string]>;
}) {
  const current = options.find(([k]) => k === value)?.[1] ?? options[0][1];
  return (
    <label className={value ? 'fsel on anim-press' : 'fsel anim-press'}>
      <span className="fk">{label}</span>
      <b>{current}</b>
      <Icon name="caret" size={11} />
      <select
        value={value}
        onChange={(e) => onChange(e.target.value)}
        style={{
          position: 'absolute', inset: 0, opacity: 0, cursor: 'pointer',
          border: 'none', background: 'transparent',
        }}
      >
        {options.map(([k, lbl]) => <option key={k} value={k}>{lbl}</option>)}
      </select>
    </label>
  );
}

/* ───────────────── Customers ───────────────── */

function CustomersTab() {
  const [rows, setRows] = useState<MonCustomer[] | null>(null);

  useEffect(() => {
    api.get<Envelope<MonCustomer[]>>('/monitoring/customers')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  if (rows === null) return <SkeletonRows count={5} height={42} />;
  if (rows.length === 0) return <div className="dcard-empty">پرونده‌ای یافت نشد.</div>;

  return (
    <div className="dtable anim-stagger">
      <div className="dth" style={{ gridTemplateColumns: '1fr 130px 80px 80px 100px' }}>
        <span>پرونده</span>
        <span>مالک</span>
        <span style={{ textAlign: 'center' }}>اعضا</span>
        <span style={{ textAlign: 'center' }}>تماس</span>
        <span style={{ textAlign: 'center' }}>فرصت</span>
      </div>
      {rows.map((c) => (
        <div className="dtr" key={c.id} style={{ gridTemplateColumns: '1fr 130px 80px 80px 100px' }}>
          <span><b style={{ fontWeight: 600 }}>{c.title}</b></span>
          <span style={{ color: 'var(--ink-3)' }}>{c.owner ?? '—'}</span>
          <span style={{ textAlign: 'center', fontFamily: 'var(--mono)' }}>{faNum(c.members_count)}</span>
          <span style={{ textAlign: 'center', fontFamily: 'var(--mono)' }}>{faNum(c.interactions_count)}</span>
          <span style={{ textAlign: 'center', fontFamily: 'var(--mono)' }}>{faNum(c.opportunities_count)}</span>
        </div>
      ))}
    </div>
  );
}

/* ───────────────── Meetings ───────────────── */

function MeetingsTab() {
  const [rows, setRows] = useState<MonMeeting[] | null>(null);

  useEffect(() => {
    api.get<Envelope<MonMeeting[]>>('/monitoring/meetings')
      .then((r) => setRows(r.data.data ?? []))
      .catch(() => setRows([]));
  }, []);

  if (rows === null) return <SkeletonRows count={5} height={42} />;
  if (rows.length === 0) return <div className="dcard-empty">صورت‌جلسه‌ای یافت نشد.</div>;

  return (
    <div className="dtable anim-stagger">
      <div className="dth" style={{ gridTemplateColumns: '1fr 130px 90px 100px 100px' }}>
        <span>صورت‌جلسه</span>
        <span>پروژه</span>
        <span>نوع</span>
        <span>وضعیت</span>
        <span>تاریخ</span>
      </div>
      {rows.map((m) => (
        <div className="dtr" key={m.id} style={{ gridTemplateColumns: '1fr 130px 90px 100px 100px' }}>
          <span><b style={{ fontWeight: 600 }}>{m.title}</b></span>
          <span style={{ color: 'var(--ink-3)' }}>{m.project?.title ?? '—'}</span>
          <span>{m.type === 'advanced' ? 'پیشرفته' : 'ساده'}</span>
          <span>{MEETING_STATE_LABEL[m.state] ?? m.state}</span>
          <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
            {faRelative(m.held_at)}
          </span>
        </div>
      ))}
    </div>
  );
}

/* ───────────────── Member Detail Drawer ───────────────── */

function MemberDetailDrawer({ id, onClose }: { id: number; onClose: () => void }) {
  const [data, setData] = useState<MemberDetail | null>(null);

  useEffect(() => {
    api.get<Envelope<MemberDetail>>(`/monitoring/members/${id}`)
      .then((r) => setData(r.data.data ?? null))
      .catch(() => setData(null));
  }, [id]);

  return (
    <>
      <div className="um-overlay" onClick={onClose} />
      <aside className="um-card">
        <div className="um-head">
          <span className="av-big">{data ? initials(data.full_name) : '–'}</span>
          <div>
            <div className="un">{data?.full_name ?? <Skeleton width={120} height={16} />}</div>
            <div className="ur">{data?.position ?? '—'} · {data?.mobile ?? '—'}</div>
          </div>
          <button className="um-x anim-press" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>

        {data === null ? (
          <div style={{ padding: 18 }}><SkeletonRows count={5} height={42} /></div>
        ) : (
          <>
            <div className="um-grid">
              <div className="um-cell"><div className="k">پیام</div><div className="v">{faNum(data.messages_30d)}</div></div>
              <div className="um-cell"><div className="k">نامه</div><div className="v">{faNum(data.letters_30d)}</div></div>
              <div className="um-cell"><div className="k">وظیفه‌های من</div><div className="v">{faNum(data.tasks_assigned)}</div></div>
              <div className="um-cell"><div className="k">تکمیل‌شده</div><div className="v">{faNum(data.tasks_completed_30d)}</div></div>
              <div className="um-cell"><div className="k">دارای تأخیر</div><div className="v">{faNum(data.tasks_late)}</div></div>
              <div className="um-cell"><div className="k">پرونده‌های مشتری</div><div className="v">{faNum(data.customer_files)}</div></div>
            </div>

            <div className="um-sec">
              <h4>حضور هفتگی</h4>
              <div className="legend">
                <div className="li">
                  <span className={data.presence_status === 'online' ? 'mon-presence online' : 'mon-presence'}>
                    {data.presence_status === 'online' ? 'آنلاین' : 'آفلاین'}
                  </span>
                  <span className="lv">{faRelative(data.last_seen_at)}</span>
                </div>
              </div>
            </div>

            <div className="um-sec">
              <h4>نقش و سمت</h4>
              <div className="legend">
                <div className="li"><b style={{ fontWeight: 600 }}>نقش:</b><span className="lv">{data.role}</span></div>
                <div className="li"><b style={{ fontWeight: 600 }}>سمت:</b><span className="lv">{data.position ?? '—'}</span></div>
                <div className="li"><b style={{ fontWeight: 600 }}>یادداشت‌ها:</b><span className="lv">{faNum(data.notes)}</span></div>
              </div>
            </div>
          </>
        )}
      </aside>
    </>
  );
}

/* ───────────────── Analyzer ───────────────── */

interface DrillRow {
  id: number; title: string; state: string;
  project_title: string | null; assignees: string[];
  due_at: string | null; completed_at: string | null; created_at: string | null;
  progress_percent: number;
}
interface WorkProgressBucket { date: string; completed: number; created: number }
interface DeadlineRow {
  id: number; title: string; state: string;
  project_title: string | null; assignees: string[];
  due_at: string | null; days_overdue: number;
}
interface TimeToResolveRow {
  id: number; full_name: string; tasks_resolved: number; avg_hours: number; avg_days: number;
}

type AnalyzerView = 'drill' | 'progress' | 'deadlines' | 'time';

function AnalyzerTab() {
  const [view, setView] = useState<AnalyzerView>('drill');

  return (
    <>
      <div style={{ display: 'flex', gap: 8, marginBottom: 14, flexWrap: 'wrap' }}>
        {([
          ['drill', 'Drill-Down', 'flag'],
          ['progress', 'روند پیشرفت', 'monitor'],
          ['deadlines', 'سررسیدها', 'clock'],
          ['time', 'زمانِ حلِ مسئله', 'check'],
        ] as Array<[AnalyzerView, string, string]>).map(([k, l, ic]) => (
          <button
            key={k}
            onClick={() => setView(k)}
            className={view === k ? 'btn primary' : 'btn'}
            style={{ display: 'inline-flex', alignItems: 'center', gap: 6 }}>
            <Icon name={ic} size={13} />
            {l}
          </button>
        ))}
      </div>

      <div className="anim-tab" key={view}>
        {view === 'drill' ? <DrillDownReport /> : null}
        {view === 'progress' ? <WorkProgressReport /> : null}
        {view === 'deadlines' ? <DeadlinesReport /> : null}
        {view === 'time' ? <TimeToResolveReport /> : null}
      </div>
    </>
  );
}

function DrillDownReport() {
  const [rows, setRows] = useState<DrillRow[] | null>(null);
  const [projects, setProjects] = useState<ProjectRow[]>([]);
  const [members, setMembers] = useState<MemberRow[]>([]);
  const [projectId, setProjectId] = useState('');
  const [memberId, setMemberId] = useState('');
  const [state, setState] = useState('');
  const [from, setFrom] = useState('');
  const [to, setTo] = useState('');
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<ProjectRow[]>>('/monitoring/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => undefined);
    api.get<Envelope<MemberRow[]>>('/monitoring/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => undefined);
  }, []);

  const run = useCallback(() => {
    setBusy(true);
    api.get<Envelope<{ total: number; rows: DrillRow[] }>>('/monitoring/analyzer/drill-down', {
      params: {
        project_id: projectId || undefined,
        member_id: memberId || undefined,
        state: state || undefined,
        from: from || undefined,
        to: to || undefined,
      },
    })
      .then((r) => setRows(r.data.data?.rows ?? []))
      .catch(() => setRows([]))
      .finally(() => setBusy(false));
  }, [projectId, memberId, state, from, to]);

  useEffect(() => { run(); }, [run]);

  return (
    <div className="chartc wide">
      <h3>گزارشِ Drill-Down — فیلترِ ترکیبیِ وظایف</h3>
      <div className="ch-in">
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(5, 1fr) auto', gap: 8, alignItems: 'end', marginBottom: 12 }}>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>پروژه</label>
            <select value={projectId} onChange={(e) => setProjectId(e.target.value)}>
              <option value="">همه</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>عضو</label>
            <select value={memberId} onChange={(e) => setMemberId(e.target.value)}>
              <option value="">همه</option>
              {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
            </select>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>وضعیت</label>
            <select value={state} onChange={(e) => setState(e.target.value)}>
              <option value="">همه</option>
              <option value="active">در حال انجام</option>
              <option value="awaiting_approval">منتظر تأیید</option>
              <option value="completed">تکمیل</option>
              <option value="paused">متوقف</option>
              <option value="unassigned">بدون مسئول</option>
            </select>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>از تاریخ</label>
            <input type="date" value={from} onChange={(e) => setFrom(e.target.value)} />
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>تا تاریخ</label>
            <input type="date" value={to} onChange={(e) => setTo(e.target.value)} />
          </div>
          <button className={busy ? 'btn primary is-loading' : 'btn primary'} disabled={busy} onClick={run}>
            {busy ? <><span className="btn-spinner" />اجرا…</> : 'اجرای گزارش'}
          </button>
        </div>

        {rows === null ? (
          <SkeletonRows count={5} height={36} />
        ) : rows.length === 0 ? (
          <div className="dcard-empty">نتیجه‌ای با این فیلترها یافت نشد.</div>
        ) : (
          <div style={{ overflowX: 'auto' }}>
            <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: 12.5 }}>
              <thead>
                <tr style={{ background: 'var(--paper-2)', borderBottom: '1px solid var(--rule)' }}>
                  <th style={{ textAlign: 'start', padding: '8px 11px' }}>عنوان</th>
                  <th style={{ textAlign: 'start', padding: '8px 11px' }}>پروژه</th>
                  <th style={{ textAlign: 'start', padding: '8px 11px' }}>انجام‌دهنده</th>
                  <th style={{ textAlign: 'center', padding: '8px 11px' }}>وضعیت</th>
                  <th style={{ textAlign: 'center', padding: '8px 11px' }}>پیشرفت</th>
                  <th style={{ textAlign: 'center', padding: '8px 11px' }}>سررسید</th>
                </tr>
              </thead>
              <tbody>
                {rows.map((t) => (
                  <tr key={t.id} style={{ borderBottom: '1px solid var(--rule-soft)' }}>
                    <td style={{ padding: '8px 11px' }}>{t.title}</td>
                    <td style={{ padding: '8px 11px', color: 'var(--ink-3)' }}>{t.project_title ?? '—'}</td>
                    <td style={{ padding: '8px 11px', color: 'var(--ink-3)' }}>{t.assignees.join('، ') || '—'}</td>
                    <td style={{ padding: '8px 11px', textAlign: 'center', fontFamily: 'var(--mono)', fontSize: 10 }}>{TASK_STATE_LABEL[t.state] ?? t.state}</td>
                    <td style={{ padding: '8px 11px', textAlign: 'center', fontFamily: 'var(--mono)', fontSize: 11 }}>{faNum(t.progress_percent)}٪</td>
                    <td style={{ padding: '8px 11px', textAlign: 'center', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                      {t.due_at ? faRelative(t.due_at) : '—'}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}

function WorkProgressReport() {
  const [data, setData] = useState<WorkProgressBucket[] | null>(null);
  const [days, setDays] = useState(30);

  useEffect(() => {
    setData(null);
    api.get<Envelope<{ buckets: WorkProgressBucket[] }>>('/monitoring/analyzer/work-progress', { params: { days } })
      .then((r) => setData(r.data.data?.buckets ?? []))
      .catch(() => setData([]));
  }, [days]);

  const max = useMemo(() => Math.max(1, ...(data ?? []).map((b) => Math.max(b.completed, b.created))), [data]);
  const totalCompleted = (data ?? []).reduce((s, b) => s + b.completed, 0);
  const totalCreated = (data ?? []).reduce((s, b) => s + b.created, 0);

  return (
    <div className="chartc wide">
      <h3>روندِ پیشرفتِ کار<span className="rng">{faNum(days)} روز گذشته</span></h3>
      <div className="ch-in">
        <div style={{ display: 'flex', gap: 8, alignItems: 'center', marginBottom: 12, flexWrap: 'wrap' }}>
          <span style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)' }}>بازه:</span>
          {[7, 14, 30, 60, 90].map((d) => (
            <button key={d} className={days === d ? 'btn primary' : 'btn'} onClick={() => setDays(d)} style={{ height: 28, padding: '0 10px' }}>
              {faNum(d)} روز
            </button>
          ))}
          <div style={{ marginInlineStart: 'auto', display: 'flex', gap: 14, fontSize: 12 }}>
            <span><span style={{ display: 'inline-block', width: 10, height: 10, background: 'var(--accent)', marginInlineEnd: 5 }} />ساخته‌شده: <b>{faNum(totalCreated)}</b></span>
            <span><span style={{ display: 'inline-block', width: 10, height: 10, background: 'var(--ok)', marginInlineEnd: 5 }} />تکمیل‌شده: <b>{faNum(totalCompleted)}</b></span>
          </div>
        </div>
        {data === null ? (
          <div className="sk-chart" style={{ height: 200 }} />
        ) : data.length === 0 ? (
          <div className="dcard-empty">داده‌ای در این بازه نیست.</div>
        ) : (
          <div style={{ display: 'flex', alignItems: 'flex-end', gap: 3, height: 200 }}>
            {data.map((b, i) => (
              <div key={i} style={{ flex: 1, display: 'flex', flexDirection: 'column', justifyContent: 'flex-end', gap: 1 }} title={`${b.date} — ساخته:${b.created} / تکمیل:${b.completed}`}>
                <div style={{
                  background: 'var(--accent)',
                  height: `${Math.max(2, (b.created / max) * 95)}%`,
                  animation: 'bar-grow 600ms cubic-bezier(.2,.85,.4,1) both',
                  animationDelay: `${i * 10}ms`,
                  transformOrigin: 'bottom',
                } as React.CSSProperties} />
                <div style={{
                  background: 'var(--ok)',
                  height: `${Math.max(2, (b.completed / max) * 95)}%`,
                  animation: 'bar-grow 600ms cubic-bezier(.2,.85,.4,1) both',
                  animationDelay: `${i * 10 + 50}ms`,
                  transformOrigin: 'bottom',
                } as React.CSSProperties} />
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}

interface DeadlinesData {
  late: DeadlineRow[];
  soon: DeadlineRow[];
  summary: { late_count: number; soon_count: number };
}

function DeadlinesReport() {
  const [data, setData] = useState<DeadlinesData | null>(null);

  useEffect(() => {
    api.get<Envelope<DeadlinesData>>('/monitoring/analyzer/deadlines')
      .then((r) => setData(r.data.data ?? null))
      .catch(() => setData(null));
  }, []);

  if (data === null) return <SkeletonRows count={6} height={42} />;

  return (
    <>
      <div className="kpi-strip" style={{ gridTemplateColumns: '1fr 1fr', marginBottom: 14 }}>
        <div className="kpi" style={{ borderColor: 'var(--warn)' }}>
          <div className="k">دارای تأخیر</div>
          <div className="v" style={{ color: 'var(--warn)' }}>{faNum(data.summary.late_count)}</div>
        </div>
        <div className="kpi" style={{ borderColor: 'var(--accent)' }}>
          <div className="k">نزدیک به سررسید (۷ روز)</div>
          <div className="v" style={{ color: 'var(--accent)' }}>{faNum(data.summary.soon_count)}</div>
        </div>
      </div>

      <div className="chartc">
        <h3>وظایفِ دارای تأخیر</h3>
        <div className="ch-in">
          {data.late.length === 0 ? (
            <div className="dcard-empty">وظیفهٔ دارای تأخیر نیست.</div>
          ) : (
            <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: 12.5 }}>
              <thead>
                <tr style={{ background: 'var(--paper-2)' }}>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>عنوان</th>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>پروژه</th>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>انجام‌دهنده</th>
                  <th style={{ textAlign: 'center', padding: '7px 10px' }}>تأخیر</th>
                </tr>
              </thead>
              <tbody>
                {data.late.map((t) => (
                  <tr key={t.id} style={{ borderBottom: '1px solid var(--rule-soft)' }}>
                    <td style={{ padding: '7px 10px' }}>{t.title}</td>
                    <td style={{ padding: '7px 10px', color: 'var(--ink-3)' }}>{t.project_title ?? '—'}</td>
                    <td style={{ padding: '7px 10px', color: 'var(--ink-3)' }}>{t.assignees.join('، ') || '—'}</td>
                    <td style={{ padding: '7px 10px', textAlign: 'center', color: 'var(--warn)', fontWeight: 600, fontFamily: 'var(--mono)' }}>
                      {faNum(t.days_overdue)} روز
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      <div className="chartc" style={{ marginTop: 14 }}>
        <h3>وظایفِ نزدیک به سررسید</h3>
        <div className="ch-in">
          {data.soon.length === 0 ? (
            <div className="dcard-empty">در هفتهٔ آینده سررسیدی نیست.</div>
          ) : (
            <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: 12.5 }}>
              <thead>
                <tr style={{ background: 'var(--paper-2)' }}>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>عنوان</th>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>پروژه</th>
                  <th style={{ textAlign: 'start', padding: '7px 10px' }}>انجام‌دهنده</th>
                  <th style={{ textAlign: 'center', padding: '7px 10px' }}>سررسید</th>
                </tr>
              </thead>
              <tbody>
                {data.soon.map((t) => (
                  <tr key={t.id} style={{ borderBottom: '1px solid var(--rule-soft)' }}>
                    <td style={{ padding: '7px 10px' }}>{t.title}</td>
                    <td style={{ padding: '7px 10px', color: 'var(--ink-3)' }}>{t.project_title ?? '—'}</td>
                    <td style={{ padding: '7px 10px', color: 'var(--ink-3)' }}>{t.assignees.join('، ') || '—'}</td>
                    <td style={{ padding: '7px 10px', textAlign: 'center', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                      {t.due_at ? faRelative(t.due_at) : '—'}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>
    </>
  );
}

function TimeToResolveReport() {
  const [rows, setRows] = useState<TimeToResolveRow[] | null>(null);

  useEffect(() => {
    api.get<Envelope<{ members: TimeToResolveRow[] }>>('/monitoring/analyzer/time-to-resolve')
      .then((r) => setRows(r.data.data?.members ?? []))
      .catch(() => setRows([]));
  }, []);

  if (rows === null) return <SkeletonRows count={6} height={48} />;
  if (rows.length === 0) return <div className="dcard-empty">دادهٔ کافی برای محاسبه نیست.</div>;

  const max = Math.max(1, ...rows.map((r) => r.avg_hours));

  return (
    <div className="chartc wide">
      <h3>میانگینِ زمانِ حلِ وظیفه — ۹۰ روز گذشته</h3>
      <div className="ch-in">
        <div style={{ fontSize: 11.5, color: 'var(--ink-3)', marginBottom: 12 }}>
          از زمانِ ساختِ وظیفه تا تکمیلِ آن. مرتب‌شده از سریع‌ترین تا کندترین.
        </div>
        <div style={{ display: 'flex', flexDirection: 'column', gap: 8 }}>
          {rows.map((r) => (
            <div key={r.id} style={{ display: 'grid', gridTemplateColumns: '150px 1fr 80px 80px', gap: 10, alignItems: 'center' }}>
              <span style={{ fontSize: 12.5, fontWeight: 500 }}>{r.full_name}</span>
              <div style={{ height: 12, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                <div style={{
                  position: 'absolute', insetInlineEnd: 'auto', inset: 0,
                  width: `${(r.avg_hours / max) * 100}%`,
                  background: r.avg_days <= 1 ? 'var(--ok)' : r.avg_days <= 3 ? 'var(--accent)' : 'var(--warn)',
                  transition: 'width 600ms ease',
                }} />
              </div>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 11, textAlign: 'center' }}>
                {faNum(r.avg_days)} روز
              </span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textAlign: 'center' }}>
                {faNum(r.tasks_resolved)} وظیفه
              </span>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

