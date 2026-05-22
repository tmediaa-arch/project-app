import { useCallback, useEffect, useMemo, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faDueLabel, faRelative, initials } from '@/lib/format';

interface Assignee { id: number; full_name: string }
interface RecurrenceInfo {
  frequency: 'daily' | 'weekly' | 'monthly' | 'custom';
  interval: number;
  end_condition: 'never' | 'count' | 'date';
  end_count: number | null;
  end_date: string | null;
}
interface Task {
  id: number;
  project_id: number;
  title: string;
  description: string | null;
  state: string;
  progress_percent: number;
  weight: number | null;
  due_at: string | null;
  assignees?: Assignee[];
  project?: { id: number; title: string; color: string } | null;
  recurrence?: RecurrenceInfo | null;
}

const FREQ_LABEL: Record<RecurrenceInfo['frequency'], string> = {
  daily: 'روزانه', weekly: 'هفتگی', monthly: 'ماهانه', custom: 'سفارشی',
};
interface ProjectLite { id: number; title: string; color: string }
interface ChecklistItem { id: number; text: string; is_done: boolean }
interface Report { id: number; body: string; author?: { full_name: string }; created_at: string | null }
interface HistoryEntry {
  id: number;
  action: string;
  description: string | null;
  changes: Record<string, unknown> | null;
  is_revertable: boolean;
  created_at: string | null;
  actor: { id: number; full_name: string } | null;
}

type Bucket = 'late' | 'today' | 'tomorrow' | 'week' | 'later' | 'none' | 'done';
const BUCKET_LABEL: Record<Bucket, string> = {
  late: 'دارای تأخیر', today: 'امروز', tomorrow: 'فردا', week: 'این هفته',
  later: 'بعدتر', none: 'بدون سررسید', done: 'تکمیل‌شده',
};
const BUCKET_ORDER: Bucket[] = ['late', 'today', 'tomorrow', 'week', 'later', 'none', 'done'];

function bucketOf(task: Task): Bucket {
  if (task.state === 'completed') return 'done';
  if (!task.due_at) return 'none';
  const diff = new Date(task.due_at).getTime() - Date.now();
  const days = Math.floor(diff / 86400000);
  if (diff < -86400000) return 'late';
  if (days <= 0) return 'today';
  if (days === 1) return 'tomorrow';
  if (days <= 7) return 'week';
  return 'later';
}

type Scope = 'mine' | 'all' | 'delegated' | 'daily_done';
type ViewMode = 'list' | 'calendar';

type Grouping = 'date' | 'project' | 'status' | 'none';
const GROUPING_LABEL: Record<Grouping, string> = {
  date: 'تاریخ',
  project: 'پروژه',
  status: 'وضعیت',
  none: 'بدون',
};

function priorityOf(task: Task): 'high' | 'mid' | 'low' {
  const w = task.weight ?? 0;
  if (w >= 7) return 'high';
  if (w >= 3) return 'mid';
  return 'low';
}

export function TasksPage() {
  const [tasks, setTasks] = useState<Task[] | null>(null);
  const [projects, setProjects] = useState<ProjectLite[]>([]);
  const [scope, setScope] = useState<Scope>('mine');
  const [view, setView] = useState<ViewMode>('list');
  const [projectFilter, setProjectFilter] = useState('');
  const [grouping, setGrouping] = useState<Grouping>('date');
  const [search, setSearch] = useState('');
  const [createOpen, setCreateOpen] = useState(false);
  const [openTask, setOpenTask] = useState<number | null>(null);
  const [toast, setToast] = useState<{ text: string; warn?: boolean } | null>(null);

  function flash(text: string, warn = false): void {
    setToast({ text, warn });
    window.setTimeout(() => setToast(null), 3000);
  }

  const load = useCallback(() => {
    setTasks(null);
    const params: Record<string, string | boolean> = {};
    if (scope === 'mine') params.mine = true;
    if (scope === 'delegated') params.delegated = true;
    if (scope === 'daily_done') { params.mine = true; params.state = 'completed'; }
    if (projectFilter) params.project_id = projectFilter;
    api
      .get<Envelope<Task[]>>('/tasks', { params })
      .then((r) => {
        let arr = r.data.data ?? [];
        if (scope === 'daily_done') {
          // فقط امروز
          const today = new Date(); today.setHours(0, 0, 0, 0);
          arr = arr.filter((t) => {
            const c = (t as { completed_at?: string | null }).completed_at;
            return c && new Date(c) >= today;
          });
        }
        setTasks(arr);
      })
      .catch((e) => { flash(apiError(e), true); setTasks([]); });
  }, [scope, projectFilter]);

  useEffect(load, [load]);
  useEffect(() => {
    api.get<Envelope<ProjectLite[]>>('/projects', { params: { status: 'active' } })
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  async function complete(task: Task): Promise<void> {
    if (task.state === 'completed') return;
    try {
      await api.post(`/tasks/${task.id}/complete`);
      load();
      flash('وظیفه تکمیل شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  const filteredTasks = useMemo(() => {
    let arr = tasks ?? [];
    if (search.trim()) {
      const q = search.toLowerCase().trim();
      arr = arr.filter((t) => t.title.toLowerCase().includes(q) || (t.description ?? '').toLowerCase().includes(q));
    }
    return arr;
  }, [tasks, search]);

  const grouped = useMemo(() => {
    const map = new Map<Bucket, Task[]>();
    for (const t of filteredTasks) {
      const b = bucketOf(t);
      const arr = map.get(b) ?? [];
      arr.push(t);
      map.set(b, arr);
    }
    return map;
  }, [filteredTasks]);

  const counts = useMemo(() => {
    const all = tasks ?? [];
    return {
      today: all.filter((t) => bucketOf(t) === 'today').length,
      late: all.filter((t) => bucketOf(t) === 'late').length,
      active: all.filter((t) => t.state === 'active').length,
      done: all.filter((t) => t.state === 'completed').length,
    };
  }, [tasks]);

  return (
    <div className="dash wide">
      <div className="greet">
        <div className="gm">میزکار · وظایف</div>
        <h1>کارتابل وظایف</h1>
      </div>

      <div className="task-stats">
        <div className="dstat accent"><div className="k">امروز</div><div className="v">{faNum(counts.today)}</div><div className="dl">وظیفهٔ امروز</div></div>
        <div className="dstat warn"><div className="k">دارای تأخیر</div><div className="v">{faNum(counts.late)}</div><div className="dl">نیازمند پیگیری</div></div>
        <div className="dstat"><div className="k">جاری</div><div className="v">{faNum(counts.active)}</div><div className="dl">در حال انجام</div></div>
        <div className="dstat"><div className="k">تکمیل‌شده</div><div className="v">{faNum(counts.done)}</div><div className="dl">در این نما</div></div>
      </div>

      {/* sub-tabs */}
      <nav className="subtabs" style={{
        display: 'flex', gap: 4, padding: '4px', background: 'var(--paper-2)',
        border: '1px solid var(--rule)', marginBottom: 10,
      }}>
        {([
          ['mine', 'کارهای من', 'tasks', counts.active],
          ['daily_done', 'انجام‌شدهٔ روزانه', 'check', counts.done],
          ['delegated', 'پیگیری از دیگران', 'user', 0],
          ['all', 'همه', 'projects', 0],
        ] as const).map(([k, l, ic, cnt]) => (
          <button key={k} onClick={() => setScope(k)}
            className={scope === k ? 'subtab on' : 'subtab'}
            style={{
              display: 'inline-flex', alignItems: 'center', gap: 6, padding: '7px 11px',
              background: scope === k ? 'var(--paper)' : 'transparent',
              color: scope === k ? 'var(--ink)' : 'var(--ink-2)',
              border: scope === k ? '1px solid var(--rule)' : '1px solid transparent',
              cursor: 'pointer', fontSize: 12.5,
              fontWeight: scope === k ? 600 : 400,
            }}>
            <Icon name={ic} size={13} />
            {l}
            {cnt > 0 ? (
              <span style={{
                fontFamily: 'var(--mono)', fontSize: 10, padding: '1px 5px',
                background: scope === k ? 'var(--accent-soft)' : 'var(--paper)',
                color: scope === k ? 'var(--accent-ink)' : 'var(--ink-3)',
                borderRadius: 4,
              }}>{faNum(cnt)}</span>
            ) : null}
          </button>
        ))}
      </nav>

      <div className="toolbar2" style={{
        display: 'flex', gap: 8, alignItems: 'center', flexWrap: 'wrap', marginBottom: 12,
        padding: '8px 11px', background: 'var(--paper)', border: '1px solid var(--rule)',
      }}>
        <div style={{ position: 'relative', flex: '0 0 auto', minWidth: 240 }}>
          <input value={search} onChange={(e) => setSearch(e.target.value)}
            placeholder="جستجو در عنوان، توضیح، برچسب…"
            style={{
              width: '100%', border: '1px solid var(--rule)', background: 'var(--paper-2)',
              padding: '6px 26px 6px 10px', fontSize: 12, outline: 'none', fontFamily: 'var(--sans)',
            }} />
          <span style={{ position: 'absolute', insetInlineStart: 9, top: '50%', transform: 'translateY(-50%)', color: 'var(--ink-3)' }}>
            <Icon name="search" size={11} />
          </span>
        </div>
        <div style={{ width: 1, height: 22, background: 'var(--rule)' }} />
        <select className="t-chip" value={projectFilter} onChange={(e) => setProjectFilter(e.target.value)}
          style={{
            padding: '6px 9px', fontSize: 12, background: 'var(--paper-2)', border: '1px solid var(--rule)',
            cursor: 'pointer', fontFamily: 'var(--sans)',
          }}>
          <option value="">پروژه: همه</option>
          {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
        </select>
        <div style={{ marginInlineStart: 'auto', display: 'flex', gap: 8, alignItems: 'center' }}>
          <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', letterSpacing: '.04em' }}>گروه‌بندی</span>
          <div style={{ display: 'flex', background: 'var(--paper-2)', border: '1px solid var(--rule)' }}>
            {(Object.keys(GROUPING_LABEL) as Grouping[]).map((g) => (
              <button key={g} onClick={() => setGrouping(g)}
                style={{
                  padding: '5px 10px', fontSize: 11.5,
                  background: grouping === g ? 'var(--ink)' : 'transparent',
                  color: grouping === g ? '#fff' : 'var(--ink-2)',
                  border: 'none', cursor: 'pointer',
                }}>
                {GROUPING_LABEL[g]}
              </button>
            ))}
          </div>
          <div className="seg">
            <button className={view === 'list' ? 'on' : ''} onClick={() => setView('list')} title="نمای فهرست">
              <Icon name="list" size={13} />
            </button>
            <button className={view === 'calendar' ? 'on' : ''} onClick={() => setView('calendar')} title="نمای تقویم">
              <Icon name="calendar" size={13} />
            </button>
          </div>
          <button className="btn" onClick={() => {
            const d = new Date().toISOString().slice(0, 10);
            const url = `/api/v1/print/daily-done?date=${d}${projectFilter ? `&project_id=${projectFilter}` : ''}`;
            window.open(url, '_blank');
          }} title="چاپ کارهای انجام‌شدهٔ روزانه">
            <Icon name="printer" size={12} /> چاپ
          </button>
          <button className="btn primary anim-press" onClick={() => setCreateOpen(true)}>
            <Icon name="plus" size={12} />وظیفهٔ جدید
          </button>
        </div>
      </div>

      {tasks === null ? (
        <div className="screen-center"><div className="spinner" /></div>
      ) : tasks.length === 0 ? (
        <div className="dcard-empty">{scope === 'delegated' ? 'وظیفه‌ای که از دیگران پیگیری می‌کنید یافت نشد.' : 'وظیفه‌ای در این نما وجود ندارد.'}</div>
      ) : view === 'calendar' ? (
        <TasksCalendarView tasks={tasks} onOpen={setOpenTask} />
      ) : (
        <div className="scard anim-tab" style={{ padding: 0 }} key={scope}>
          {BUCKET_ORDER.filter((b) => (grouped.get(b)?.length ?? 0) > 0).map((b) => (
            <div key={b}>
              <div className={b === 'late' ? 'tg-h late' : 'tg-h'}>
                <h2>{BUCKET_LABEL[b]}</h2>
                <span className="gc">{faNum(grouped.get(b)?.length ?? 0)} وظیفه</span>
              </div>
              <div className="anim-stagger">
                {(grouped.get(b) ?? []).map((t) => {
                  const pri = priorityOf(t);
                  const isLate = b === 'late' && t.state !== 'completed';
                  return (
                    <div className={t.state === 'completed' ? 'trow2 done' : 'trow2'} key={t.id} style={{ position: 'relative' }}>
                      <span style={{
                        position: 'absolute', insetInlineStart: 0, top: 0, bottom: 0, width: 3,
                        background: pri === 'high' ? 'var(--warn)' : pri === 'mid' ? 'var(--accent)' : 'var(--rule-strong)',
                      }} />
                      <span
                        className={t.state === 'completed' ? 'cbox done' : 'cbox'}
                        onClick={() => void complete(t)}
                      />
                      <div className="tx2" onClick={() => setOpenTask(t.id)}>
                        <div className="tt2" style={{ display: 'inline-flex', alignItems: 'center', gap: 7, flexWrap: 'wrap' }}>
                          <span>{t.title}</span>
                          <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>#TASK-{faNum(t.id)}</span>
                          {t.project ? (
                            <span style={{
                              padding: '1px 6px', fontSize: 9.5, background: 'var(--paper-2)',
                              border: '1px solid var(--rule)', display: 'inline-flex', alignItems: 'center', gap: 4,
                            }}>
                              <span style={{ width: 6, height: 6, background: t.project.color }} />
                              {t.project.title}
                            </span>
                          ) : null}
                        </div>
                        <div className="tm2" style={{ marginTop: 4 }}>
                          {isLate ? (
                            <span style={{
                              padding: '1px 7px', fontSize: 9.5,
                              background: 'color-mix(in oklab, var(--warn) 14%, transparent)',
                              color: 'var(--warn)', fontWeight: 600,
                            }}>تأخیر</span>
                          ) : null}
                          {t.weight ? <span>وزن {faNum(t.weight)}</span> : null}
                          {(t.assignees ?? []).length > 0 ? <span>{faNum((t.assignees ?? []).length)} انجام‌دهنده</span> : null}
                        </div>
                      </div>
                      <span className={isLate ? 'tdue2 late' : 'tdue2'}>{faDueLabel(t.due_at)}</span>
                    </div>
                  );
                })}
              </div>
            </div>
          ))}
        </div>
      )}

      {createOpen ? (
        <NewTaskModal projects={projects} onClose={() => setCreateOpen(false)}
          onCreated={() => { setCreateOpen(false); load(); flash('وظیفه ساخته شد.'); }} />
      ) : null}
      {openTask !== null ? (
        <TaskDrawer taskId={openTask} onClose={() => setOpenTask(null)}
          onChanged={() => load()} flash={flash} />
      ) : null}
      {toast ? <div className={toast.warn ? 'toast warn' : 'toast'}>{toast.text}</div> : null}
    </div>
  );
}

function TasksCalendarView({ tasks, onOpen }: { tasks: Task[]; onOpen: (id: number) => void }) {
  const [cursor, setCursor] = useState(() => {
    const d = new Date();
    return new Date(d.getFullYear(), d.getMonth(), 1);
  });

  const grouped = useMemo(() => {
    const map = new Map<string, Task[]>();
    for (const t of tasks) {
      if (!t.due_at) continue;
      const key = new Date(t.due_at).toISOString().slice(0, 10);
      const arr = map.get(key) ?? [];
      arr.push(t);
      map.set(key, arr);
    }
    return map;
  }, [tasks]);

  const monthLabel = cursor.toLocaleDateString('fa-IR', { month: 'long', year: 'numeric' });
  const year = cursor.getFullYear();
  const month = cursor.getMonth();
  const firstDay = new Date(year, month, 1);
  const startWeekday = firstDay.getDay(); // 0=Sun
  // RTL: start on Saturday (6 in JS Date)
  const offsetSat = (startWeekday - 6 + 7) % 7;
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const totalCells = Math.ceil((offsetSat + daysInMonth) / 7) * 7;

  function nav(delta: number): void {
    setCursor((d) => new Date(d.getFullYear(), d.getMonth() + delta, 1));
  }

  return (
    <div className="tasks-cal anim-fade-in">
      <div className="tc-head">
        <button className="btn anim-press" onClick={() => nav(-1)} title="ماهِ قبل">
          <Icon name="caret" size={12} /> ماهِ قبل
        </button>
        <h2>{monthLabel}</h2>
        <button className="btn anim-press" onClick={() => nav(1)} title="ماهِ بعد">
          ماهِ بعد <Icon name="caret" size={12} />
        </button>
        <button className="btn anim-press" onClick={() => setCursor(new Date(new Date().getFullYear(), new Date().getMonth(), 1))}>
          امروز
        </button>
      </div>
      <div className="tc-week">
        {['شنبه', '۱شنبه', '۲شنبه', '۳شنبه', '۴شنبه', '۵شنبه', 'جمعه'].map((d) => (
          <div className="tc-w" key={d}>{d}</div>
        ))}
      </div>
      <div className="tc-grid">
        {Array.from({ length: totalCells }).map((_, idx) => {
          const dayNum = idx - offsetSat + 1;
          const inMonth = dayNum >= 1 && dayNum <= daysInMonth;
          const cellDate = inMonth ? new Date(year, month, dayNum) : null;
          const key = cellDate ? cellDate.toISOString().slice(0, 10) : '';
          const dayTasks = key ? grouped.get(key) ?? [] : [];
          const isToday = cellDate?.toDateString() === new Date().toDateString();
          return (
            <div className={`tc-cell${inMonth ? '' : ' out'}${isToday ? ' today' : ''}`} key={idx}>
              {inMonth ? (
                <>
                  <div className="tc-d">{faNum(dayNum)}</div>
                  <div className="tc-evts">
                    {dayTasks.slice(0, 3).map((t) => (
                      <div
                        key={t.id}
                        className={`tc-e ${t.state === 'completed' ? 'done' : ''}`}
                        style={{ borderInlineStartColor: t.project?.color }}
                        onClick={() => onOpen(t.id)}
                        title={t.title}
                      >
                        {t.title}
                      </div>
                    ))}
                    {dayTasks.length > 3 ? (
                      <div className="tc-more">+ {faNum(dayTasks.length - 3)} وظیفهٔ دیگر</div>
                    ) : null}
                  </div>
                </>
              ) : null}
            </div>
          );
        })}
      </div>
    </div>
  );
}

function TaskDrawer({ taskId, onClose, onChanged, flash }: {
  taskId: number;
  onClose: () => void;
  onChanged: () => void;
  flash: (t: string, w?: boolean) => void;
}) {
  const [task, setTask] = useState<Task | null>(null);
  const [checklist, setChecklist] = useState<ChecklistItem[]>([]);
  const [reports, setReports] = useState<Report[]>([]);
  const [newItem, setNewItem] = useState('');
  const [newReport, setNewReport] = useState('');
  const [editing, setEditing] = useState(false);
  const [form, setForm] = useState({ title: '', description: '', due_at: '', weight: '', progress_percent: '0' });
  const [recurFor, setRecurFor] = useState<Task | null>(null);
  const [historyOpen, setHistoryOpen] = useState(false);
  const [history, setHistory] = useState<HistoryEntry[] | null>(null);
  const [members, setMembers] = useState<Assignee[]>([]);
  const [assignOpen, setAssignOpen] = useState(false);
  const [picked, setPicked] = useState<number[]>([]);

  const reload = useCallback(() => {
    api.get<Envelope<Task>>(`/tasks/${taskId}`).then((r) => setTask(r.data.data ?? null)).catch(() => undefined);
    api.get<Envelope<ChecklistItem[]>>(`/tasks/${taskId}/checklist`).then((r) => setChecklist(r.data.data ?? [])).catch(() => undefined);
    api.get<Envelope<Report[]>>(`/tasks/${taskId}/reports`).then((r) => setReports(r.data.data ?? [])).catch(() => undefined);
  }, [taskId]);

  useEffect(reload, [reload]);

  useEffect(() => {
    if (!task?.project_id) return;
    api.get<Envelope<Assignee[]>>(`/projects/${task.project_id}/members`)
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, [task?.project_id]);

  function startEdit(): void {
    if (!task) return;
    setForm({
      title: task.title,
      description: task.description ?? '',
      due_at: task.due_at ? task.due_at.slice(0, 10) : '',
      weight: task.weight != null ? String(task.weight) : '',
      progress_percent: String(task.progress_percent),
    });
    setEditing(true);
  }

  async function saveEdit(): Promise<void> {
    try {
      await api.put(`/tasks/${taskId}`, {
        title: form.title,
        description: form.description || null,
        due_at: form.due_at || null,
        weight: form.weight ? Number(form.weight) : null,
        progress_percent: Number(form.progress_percent),
      });
      setEditing(false);
      reload();
      onChanged();
      flash('وظیفه به‌روزرسانی شد.');
    } catch (e) { flash(apiError(e), true); }
  }

  async function addAssignees(): Promise<void> {
    if (picked.length === 0) return;
    try {
      await api.post(`/tasks/${taskId}/assignees`, { user_ids: picked, role: 'assignee' });
      setAssignOpen(false);
      setPicked([]);
      reload();
      onChanged();
      flash('انجام‌دهندگان به‌روزرسانی شدند.');
    } catch (e) { flash(apiError(e), true); }
  }

  async function toggleItem(item: ChecklistItem): Promise<void> {
    try {
      await api.put(`/tasks/${taskId}/checklist/${item.id}`, { is_done: !item.is_done });
      reload();
      onChanged();
    } catch (e) {
      flash(apiError(e), true);
    }
  }
  async function addItem(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!newItem.trim()) return;
    try {
      await api.post(`/tasks/${taskId}/checklist`, { text: newItem });
      setNewItem('');
      reload();
    } catch (err) { flash(apiError(err), true); }
  }
  async function addReport(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!newReport.trim()) return;
    try {
      await api.post(`/tasks/${taskId}/reports`, { body: newReport });
      setNewReport('');
      reload();
    } catch (err) { flash(apiError(err), true); }
  }
  async function complete(): Promise<void> {
    try {
      await api.post(`/tasks/${taskId}/complete`);
      reload();
      onChanged();
      flash('وظیفه تکمیل شد.');
    } catch (e) { flash(apiError(e), true); }
  }

  async function reopen(): Promise<void> {
    try {
      await api.post(`/tasks/${taskId}/reopen`);
      reload();
      onChanged();
      flash('وظیفه بازگشایی شد.');
    } catch (e) { flash(apiError(e), true); }
  }

  async function saveAsTemplate(): Promise<void> {
    if (!task) return;
    const title = window.prompt('عنوانِ الگو', task.title);
    if (title === null) return;
    try {
      await api.post(`/tasks/${taskId}/save-as-template`, { title: title.trim() || task.title });
      flash('الگو ذخیره شد.');
    } catch (e) { flash(apiError(e), true); }
  }

  useEffect(() => {
    if (!historyOpen || history !== null) return;
    api.get<Envelope<HistoryEntry[]>>(`/tasks/${taskId}/history`)
      .then((r) => setHistory(r.data.data ?? []))
      .catch(() => setHistory([]));
  }, [historyOpen, history, taskId]);

  const STATE_LABEL: Record<string, string> = {
    unassigned: 'بدون انجام‌دهنده', active: 'جاری',
    awaiting_approval: 'منتظر تأیید', completed: 'تکمیل‌شده',
  };

  return (
    <>
      <div className="drawer-scrim" onClick={onClose} />
      <aside className="drawer tdrawer">
        <div className="drawer-h">
          <h3>جزئیات وظیفه</h3>
          <button className="drawer-x" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="drawer-body">
          {task === null ? (
            <SkeletonRows count={6} height={52} />
          ) : (
            <>
              {editing ? (
                <div className="td-sec">
                  <input
                    className="td-edit"
                    value={form.title}
                    onChange={(e) => setForm({ ...form, title: e.target.value })}
                    placeholder="عنوان وظیفه"
                  />
                  <textarea
                    className="td-edit"
                    value={form.description}
                    onChange={(e) => setForm({ ...form, description: e.target.value })}
                    placeholder="توضیحات"
                    style={{ marginTop: 8, minHeight: 70, resize: 'vertical' }}
                  />
                  <div className="td-frow" style={{ marginTop: 8 }}>
                    <span className="fk">سررسید</span>
                    <JalaliDatePicker
                      value={form.due_at || null}
                      onChange={(iso) => setForm({ ...form, due_at: iso ?? '' })}
                      placeholder="انتخابِ سررسید"
                    />
                  </div>
                  <div className="td-frow">
                    <span className="fk">وزن</span>
                    <input type="number" value={form.weight} onChange={(e) => setForm({ ...form, weight: e.target.value })}
                      style={{ width: 70 }} />
                  </div>
                  <div className="td-frow">
                    <span className="fk">پیشرفت — {faNum(form.progress_percent)}٪</span>
                    <input type="range" min={0} max={100} value={form.progress_percent}
                      onChange={(e) => setForm({ ...form, progress_percent: e.target.value })} />
                  </div>
                  <div style={{ display: 'flex', gap: 8, marginTop: 10, justifyContent: 'flex-end' }}>
                    <button className="btn" onClick={() => setEditing(false)}>انصراف</button>
                    <button className="btn primary" onClick={() => void saveEdit()}>ذخیره</button>
                  </div>
                </div>
              ) : (
                <>
                  <div className="td-sec">
                    <div style={{ display: 'flex', gap: 8, alignItems: 'flex-start' }}>
                      <div style={{ flex: 1, fontSize: 15, fontWeight: 600, lineHeight: 1.5 }}>{task.title}</div>
                      <button className="btn" onClick={startEdit}><Icon name="edit" size={12} /></button>
                    </div>
                    {task.description ? (
                      <div style={{ fontSize: 12, color: 'var(--ink-2)', marginTop: 7, lineHeight: 1.8 }}>
                        {task.description}
                      </div>
                    ) : null}
                  </div>
                  <div className="td-sec">
                    <div className="td-frow"><span className="fk">وضعیت</span><span>{STATE_LABEL[task.state] ?? task.state}</span></div>
                    <div className="td-frow"><span className="fk">پروژه</span><span>{task.project?.title ?? '—'}</span></div>
                    <div className="td-frow"><span className="fk">سررسید</span><span>{faDueLabel(task.due_at)}</span></div>
                    <div className="td-frow"><span className="fk">پیشرفت</span><span>{faNum(task.progress_percent)}٪</span></div>
                    {task.weight ? <div className="td-frow"><span className="fk">وزن</span><span>{faNum(task.weight)}</span></div> : null}
                    <div className="td-frow"><span className="fk">انجام‌دهنده</span>
                      <span>{(task.assignees ?? []).map((a) => a.full_name).join('، ') || '—'}</span></div>
                    <div className="td-frow">
                      <span className="fk">تکرار خودکار</span>
                      <span>
                        {task.recurrence ? (
                          <>
                            {FREQ_LABEL[task.recurrence.frequency]}
                            {task.recurrence.interval > 1 ? ` · هر ${faNum(task.recurrence.interval)} بار` : ''}
                          </>
                        ) : (
                          <span style={{ color: 'var(--ink-4)' }}>بدونِ تکرار</span>
                        )}
                        <button className="btn-sm" style={{ marginInlineStart: 8 }}
                          onClick={() => setRecurFor(task)}>
                          {task.recurrence ? 'ویرایش' : 'تنظیم'}
                        </button>
                      </span>
                    </div>
                    <div style={{ marginTop: 8 }}>
                      {assignOpen ? (
                        <div style={{ border: '1px solid var(--rule)', padding: 8 }}>
                          {members.filter((m) => !(task.assignees ?? []).some((a) => a.id === m.id)).map((m) => (
                            <label className="ckline" key={m.id}>
                              <input
                                type="checkbox"
                                checked={picked.includes(m.id)}
                                onChange={(e) => setPicked((p) => e.target.checked ? [...p, m.id] : p.filter((x) => x !== m.id))}
                              />
                              {m.full_name}
                            </label>
                          ))}
                          <div style={{ display: 'flex', gap: 8, marginTop: 8, justifyContent: 'flex-end' }}>
                            <button className="btn" onClick={() => { setAssignOpen(false); setPicked([]); }}>انصراف</button>
                            <button className="btn primary" disabled={picked.length === 0} onClick={() => void addAssignees()}>افزودن</button>
                          </div>
                        </div>
                      ) : (
                        <button className="btn" onClick={() => setAssignOpen(true)}>
                          <Icon name="plus" size={11} /> افزودن انجام‌دهنده
                        </button>
                      )}
                    </div>
                  </div>
                </>
              )}
              <div className="td-sec">
                <h4>چک‌لیست — {faNum(checklist.filter((c) => c.is_done).length)} از {faNum(checklist.length)}</h4>
                {checklist.map((c) => (
                  <div className={c.is_done ? 'td-chk done' : 'td-chk'} key={c.id}>
                    <span className="b" onClick={() => void toggleItem(c)} />
                    <span className="cl">{c.text}</span>
                  </div>
                ))}
                <form className="td-add" onSubmit={addItem}>
                  <input value={newItem} onChange={(e) => setNewItem(e.target.value)} placeholder="افزودن مورد چک‌لیست…" />
                  <button className="btn" type="submit"><Icon name="plus" size={11} /></button>
                </form>
              </div>
              <div className="td-sec">
                <h4>گزارش‌های پیشرفت</h4>
                {reports.length === 0 ? (
                  <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-4)' }}>گزارشی ثبت نشده.</div>
                ) : (
                  reports.map((r) => (
                    <div className="td-rep" key={r.id}>
                      <span className="ra">{r.author?.full_name ?? 'کاربر'}</span>
                      <span className="rw">{faRelative(r.created_at)}</span>
                      <div className="rb">{r.body}</div>
                    </div>
                  ))
                )}
                <form className="td-add" onSubmit={addReport}>
                  <input value={newReport} onChange={(e) => setNewReport(e.target.value)} placeholder="ثبت گزارش پیشرفت…" />
                  <button className="btn" type="submit"><Icon name="plus" size={11} /></button>
                </form>
              </div>
              {task.state !== 'completed' ? (
                <div className="td-sec" style={{ borderBottom: 'none', display: 'flex', flexDirection: 'column', gap: 8 }}>
                  <button className="btn primary" style={{ width: '100%', justifyContent: 'center' }} onClick={() => void complete()}>
                    <Icon name="tasks" size={13} />علامت‌گذاری به‌عنوان تکمیل‌شده
                  </button>
                  <button className="btn" style={{ width: '100%', justifyContent: 'center' }} onClick={() => void saveAsTemplate()}>
                    <Icon name="copy" size={12} />ذخیره به‌عنوان الگو
                  </button>
                </div>
              ) : (
                <div className="td-sec" style={{ borderBottom: 'none' }}>
                  <button className="btn primary" style={{ width: '100%', justifyContent: 'center' }} onClick={() => void reopen()}>
                    <Icon name="restore" size={13} />بازگشاییِ وظیفه
                  </button>
                </div>
              )}
              <div className="td-sec" style={{ borderBottom: 'none' }}>
                <div className="td-frow" style={{ alignItems: 'center', cursor: 'pointer' }} onClick={() => setHistoryOpen((v) => !v)}>
                  <span className="fk">سابقهٔ تغییرات</span>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                    {history === null ? '—' : faNum(history.length)}
                  </span>
                  <Icon name="caret" size={12} />
                </div>
                {historyOpen ? (
                  history === null ? (
                    <SkeletonRows count={2} height={28} />
                  ) : history.length === 0 ? (
                    <div style={{ fontSize: 11, color: 'var(--ink-4)', padding: '4px 0' }}>هنوز رخدادی ثبت نشده.</div>
                  ) : (
                    <div style={{ display: 'flex', flexDirection: 'column', gap: 5, marginTop: 6 }}>
                      {history.map((h) => (
                        <div key={h.id} style={{ fontSize: 11.5, color: 'var(--ink-2)', display: 'flex', gap: 6 }}>
                          <span style={{ flex: 1 }}>{h.description ?? h.action}</span>
                          <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-4)' }}>
                            {h.created_at ? faRelative(h.created_at) : ''}
                          </span>
                        </div>
                      ))}
                    </div>
                  )
                ) : null}
              </div>
            </>
          )}
        </div>
      </aside>
      {recurFor ? (
        <RecurrenceModal
          task={recurFor}
          onClose={() => setRecurFor(null)}
          onSaved={() => { setRecurFor(null); onChanged(); }}
          flash={flash}
        />
      ) : null}
    </>
  );
}

function NewTaskModal({ projects, onClose, onCreated }: {
  projects: ProjectLite[];
  onClose: () => void;
  onCreated: () => void;
}) {
  const [projectId, setProjectId] = useState('');
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [dueAt, setDueAt] = useState('');
  const [weight, setWeight] = useState('');
  const [members, setMembers] = useState<Assignee[]>([]);
  const [assignees, setAssignees] = useState<number[]>([]);
  const [approverId, setApproverId] = useState<number | ''>('');
  const [templates, setTemplates] = useState<Task[]>([]);
  const [fromTemplate, setFromTemplate] = useState<number | ''>('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    if (!projectId) { setMembers([]); setAssignees([]); setApproverId(''); return; }
    api.get<Envelope<Assignee[]>>(`/projects/${projectId}/members`)
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, [projectId]);

  useEffect(() => {
    api.get<Envelope<Task[]>>('/task-templates')
      .then((r) => setTemplates(r.data.data ?? []))
      .catch(() => setTemplates([]));
  }, []);

  function applyTemplate(id: number): void {
    setFromTemplate(id);
    const t = templates.find((x) => x.id === id);
    if (t) {
      if (!title) setTitle(t.title);
      if (!description && t.description) setDescription(t.description);
      if (!weight && t.weight) setWeight(String(t.weight));
      if (!projectId) setProjectId(String(t.project_id));
    }
  }

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const r = await api.post<Envelope<Task>>('/tasks', {
        project_id: Number(projectId),
        from_template_id: fromTemplate || undefined,
        title,
        description: description || null,
        due_at: dueAt || null,
        weight: weight ? Number(weight) : null,
        assignee_ids: assignees,
      });
      const created = r.data.data;
      if (created && approverId) {
        try {
          await api.post(`/tasks/${created.id}/assignees`, { user_ids: [approverId], role: 'approver' });
        } catch { /* ignored — task is created */ }
      }
      onCreated();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>وظیفهٔ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>پروژه</label>
            <select className="wsel" value={projectId} onChange={(e) => setProjectId(e.target.value)}>
              <option value="">انتخاب پروژه…</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="fld"><label>عنوان وظیفه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} /></div>
          <div className="fld"><label>توضیحات</label>
            <input type="text" value={description} onChange={(e) => setDescription(e.target.value)} /></div>
          <div className="fld fld-grid">
            <div><label>سررسید (ISO)</label>
              <input type="text" value={dueAt} onChange={(e) => setDueAt(e.target.value)} placeholder="2026-06-01" /></div>
            <div><label>وزن</label>
              <input type="text" value={weight} onChange={(e) => setWeight(e.target.value)} placeholder="۳" /></div>
          </div>
          {templates.length > 0 ? (
            <div className="fld">
              <label>ساخت از الگو</label>
              <select className="wsel" value={fromTemplate} onChange={(e) => e.target.value ? applyTemplate(Number(e.target.value)) : setFromTemplate('')}>
                <option value="">— بدون الگو —</option>
                {templates.map((t) => <option key={t.id} value={t.id}>{t.title}</option>)}
              </select>
            </div>
          ) : null}
          {members.length > 0 ? (
            <>
              <div className="fld">
                <label>انجام‌دهندگان (می‌تواند چندنفره باشد)</label>
                {members.map((m) => (
                  <label className="ckline" key={m.id}>
                    <input
                      type="checkbox"
                      checked={assignees.includes(m.id)}
                      onChange={(e) => setAssignees((a) =>
                        e.target.checked ? [...a, m.id] : a.filter((x) => x !== m.id))}
                    />
                    <span style={{ display: 'flex', alignItems: 'center', gap: 7 }}>
                      <span className="av-c" style={{ width: 22, height: 22, fontSize: 8, background: 'var(--paper-sunk)' }}>
                        {initials(m.full_name)}
                      </span>
                      {m.full_name}
                    </span>
                  </label>
                ))}
              </div>
              <div className="fld" style={{ marginBottom: 0 }}>
                <label>تأییدکنندهٔ نهایی (اختیاری)</label>
                <select className="wsel" value={approverId} onChange={(e) => setApproverId(e.target.value ? Number(e.target.value) : '')}>
                  <option value="">— بدون تأییدکننده —</option>
                  {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
                </select>
              </div>
            </>
          ) : null}
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !projectId || !title.trim()} aria-busy={busy}>
            {busy ? 'در حال ساخت…' : 'ثبت وظیفه'}
          </button>
        </div>
      </form>
    </div>
  );
}

function RecurrenceModal({ task, onClose, onSaved, flash }: {
  task: Task;
  onClose: () => void;
  onSaved: () => void;
  flash: (text: string, warn?: boolean) => void;
}) {
  const current = task.recurrence;
  const [frequency, setFrequency] = useState<RecurrenceInfo['frequency']>(current?.frequency ?? 'weekly');
  const [interval, setIntervalValue] = useState(String(current?.interval ?? 1));
  const [endCondition, setEndCondition] = useState<RecurrenceInfo['end_condition']>(current?.end_condition ?? 'never');
  const [endCount, setEndCount] = useState(current?.end_count ? String(current.end_count) : '10');
  const [endDate, setEndDate] = useState<string | null>(current?.end_date ?? null);
  const [busy, setBusy] = useState(false);

  async function save(e: FormEvent): Promise<void> {
    e.preventDefault();
    setBusy(true);
    try {
      await api.post(`/tasks/${task.id}/recurrence`, {
        frequency,
        interval: Number(interval) || 1,
        end_condition: endCondition,
        end_count: endCondition === 'count' ? Number(endCount) : null,
        end_date: endCondition === 'date' ? endDate : null,
      });
      flash('قاعدهٔ تکرار ذخیره شد.');
      onSaved();
    } catch (err) { flash(apiError(err), true); }
    finally { setBusy(false); }
  }

  async function clearRule(): Promise<void> {
    if (!window.confirm('قاعدهٔ تکرار حذف شود؟')) return;
    try {
      await api.delete(`/tasks/${task.id}/recurrence`);
      flash('قاعدهٔ تکرار حذف شد.');
      onSaved();
    } catch (err) { flash(apiError(err), true); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={save}>
        <div className="mbox-h"><h3>تکرارِ خودکارِ وظیفه</h3></div>
        <div className="mbox-b">
          <div className="fld"><label>الگوی تکرار</label>
            <select value={frequency} onChange={(e) => setFrequency(e.target.value as RecurrenceInfo['frequency'])}>
              {(Object.keys(FREQ_LABEL) as RecurrenceInfo['frequency'][]).map((k) =>
                <option key={k} value={k}>{FREQ_LABEL[k]}</option>
              )}
            </select>
          </div>
          <div className="fld"><label>فاصلهٔ تکرار (هر N بار)</label>
            <input type="number" min={1} max={365} value={interval} onChange={(e) => setIntervalValue(e.target.value)} /></div>
          <div className="fld"><label>شرطِ پایان</label>
            <select value={endCondition} onChange={(e) => setEndCondition(e.target.value as RecurrenceInfo['end_condition'])}>
              <option value="never">بی‌پایان</option>
              <option value="count">بعد از تعدادِ مشخص</option>
              <option value="date">تا تاریخِ مشخص</option>
            </select>
          </div>
          {endCondition === 'count' ? (
            <div className="fld"><label>تعدادِ تکرار</label>
              <input type="number" min={1} value={endCount} onChange={(e) => setEndCount(e.target.value)} /></div>
          ) : null}
          {endCondition === 'date' ? (
            <div className="fld"><label>تاریخِ پایان</label>
              <JalaliDatePicker value={endDate} onChange={setEndDate} placeholder="تاریخِ پایانِ تکرار" /></div>
          ) : null}
        </div>
        <div className="mbox-f">
          {current ? (
            <button type="button" className="btn"
              style={{ color: 'var(--warn)', borderColor: 'color-mix(in oklch,var(--warn),transparent 60%)' }}
              onClick={clearRule}>حذفِ تکرار</button>
          ) : null}
          <span style={{ flex: 1 }} />
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy} aria-busy={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیره'}
          </button>
        </div>
      </form>
    </div>
  );
}
