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

type Tab = 'overview' | 'members' | 'projects' | 'tasks' | 'customers' | 'meetings';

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
