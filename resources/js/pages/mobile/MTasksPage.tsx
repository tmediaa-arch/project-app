import { useCallback, useEffect, useMemo, useRef, useState, type FormEvent } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { faNum, faDueLabel, initials } from '@/lib/format';

interface ProjectLite { id: number; title: string; color: string }
interface Assignee { id: number; full_name: string }
interface ChecklistItem { id: number; text: string; is_done: boolean }
interface Report { id: number; body: string; author?: { full_name: string } | null; created_at: string | null }
interface Task {
  id: number; title: string; description: string | null;
  state: string; due_at: string | null; weight: number | null;
  progress_percent: number;
  project_id: number;
  project?: ProjectLite | null;
  assignees?: Assignee[];
}

type Scope = 'mine' | 'all' | 'delegated' | 'done_daily';
type Bucket = 'late' | 'today' | 'tomorrow' | 'week' | 'later' | 'noDue';
type GroupBy = 'date' | 'project' | 'state' | 'none';
type SortBy = 'due' | 'created' | 'weight' | 'title';

const BUCKET_LABEL_KEY: Record<Bucket, string> = {
  late: 'tasks.bucket_late', today: 'tasks.bucket_today', tomorrow: 'tasks.bucket_tomorrow',
  week: 'tasks.bucket_week', later: 'tasks.bucket_later', noDue: 'tasks.bucket_no_due',
};
const BUCKET_ORDER: Bucket[] = ['late', 'today', 'tomorrow', 'week', 'later', 'noDue'];

function bucketOf(task: Task): Bucket {
  if (task.state === 'completed') return 'noDue';
  if (!task.due_at) return 'noDue';
  const now = new Date(); now.setHours(0, 0, 0, 0);
  const due = new Date(task.due_at); due.setHours(0, 0, 0, 0);
  const days = Math.floor((due.getTime() - now.getTime()) / 86400000);
  if (days < 0) return 'late';
  if (days === 0) return 'today';
  if (days === 1) return 'tomorrow';
  if (days <= 7) return 'week';
  return 'later';
}

export function MTasksPage() {
  const t = useT();
  const navigate = useNavigate();
  const [tasks, setTasks] = useState<Task[] | null>(null);
  const [projects, setProjects] = useState<ProjectLite[]>([]);
  const [scope, setScope] = useState<Scope>('mine');
  const [projectFilter, setProjectFilter] = useState<number | ''>('');
  const [groupBy, setGroupBy] = useState<GroupBy>('date');
  const [sortBy, setSortBy] = useState<SortBy>('due');
  const [openTask, setOpenTask] = useState<number | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [filterOpen, setFilterOpen] = useState(false);
  const [sortOpen, setSortOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setTasks(null);
    const params: Record<string, string | boolean> = {};
    if (scope === 'mine') params.mine = true;
    if (scope === 'delegated') params.delegated = true;
    if (projectFilter) params.project_id = String(projectFilter);
    api.get<Envelope<Task[]>>('/tasks', { params })
      .then((r) => setTasks(r.data.data ?? []))
      .catch((e) => { flash(apiError(e)); setTasks([]); });
  }, [scope, projectFilter]);

  useEffect(load, [load]);
  useEffect(() => {
    api.get<Envelope<ProjectLite[]>>('/projects', { params: { status: 'active' } })
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  // مرتب‌سازیِ وظایف
  const sortedTasks = useMemo(() => {
    const list = [...(tasks ?? [])];
    list.sort((a, b) => {
      if (sortBy === 'due') {
        const da = a.due_at ? new Date(a.due_at).getTime() : Infinity;
        const db = b.due_at ? new Date(b.due_at).getTime() : Infinity;
        return da - db;
      }
      if (sortBy === 'weight') return (b.weight ?? 0) - (a.weight ?? 0);
      if (sortBy === 'title') return a.title.localeCompare(b.title, 'fa');
      // created: مدلِ صعودیِ id فرضی
      return b.id - a.id;
    });
    return list;
  }, [tasks, sortBy]);

  // گروه‌بندی پویا
  const grouped = useMemo(() => {
    if (groupBy === 'none') {
      return [['', sortedTasks] as [string, Task[]]];
    }
    if (groupBy === 'project') {
      const map = new Map<string, Task[]>();
      for (const x of sortedTasks) {
        const key = x.project?.title ?? 'بدون پروژه';
        const arr = map.get(key) ?? [];
        arr.push(x); map.set(key, arr);
      }
      return [...map.entries()];
    }
    if (groupBy === 'state') {
      const map = new Map<string, Task[]>();
      for (const x of sortedTasks) {
        const arr = map.get(x.state) ?? [];
        arr.push(x); map.set(x.state, arr);
      }
      return [...map.entries()];
    }
    // date (پیش‌فرض)
    const map = new Map<Bucket, Task[]>();
    for (const x of sortedTasks) {
      const b = bucketOf(x);
      const arr = map.get(b) ?? [];
      arr.push(x); map.set(b, arr);
    }
    return BUCKET_ORDER
      .filter((b) => (map.get(b)?.length ?? 0) > 0)
      .map((b) => [t(BUCKET_LABEL_KEY[b]), map.get(b)!] as [string, Task[]]);
  }, [sortedTasks, groupBy, t]);

  async function complete(task: Task): Promise<void> {
    if (task.state === 'completed') return;
    try {
      await api.post(`/tasks/${task.id}/complete`);
      load();
      flash('تکمیل شد ✓');
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      {/* Action toolbar */}
      <div className="m-chips anim-fade-up" style={{ background: 'var(--paper)', borderBottom: '1px solid var(--rule)' }}>
        <button className="m-chip" onClick={() => navigate('/calendar')}>
          <Icon name="calendar" size={11} /> نمای تقویم
        </button>
        <button className="m-chip" onClick={() => setSortOpen(true)}>
          <Icon name="filter" size={11} /> مرتب‌سازی: <b style={{ fontWeight: 600 }}>{
            sortBy === 'due' ? 'سررسید'
              : sortBy === 'created' ? 'تاریخِ ایجاد'
                : sortBy === 'weight' ? 'وزن'
                  : 'عنوان'
          }</b>
        </button>
        <button className="m-chip" style={{ background: 'var(--ink)', color: 'var(--paper)', borderColor: 'var(--ink)' }}
          onClick={() => setCreateOpen(true)}>
          <Icon name="plus" size={11} /> {t('tasks.new_task')}
        </button>
      </div>

      {/* Subtabs — نمای وظایف */}
      <div className="m-tabs">
        <button className={scope === 'mine' ? 'm-tab on' : 'm-tab'} onClick={() => setScope('mine')}>
          <Icon name="tasks" size={13} /> {t('tasks.my_tasks')}
        </button>
        <button className="m-tab" onClick={() => navigate('/calendar')}>
          <Icon name="calendar" size={13} /> {t('nav.calendar')}
        </button>
        <button className={scope === 'delegated' ? 'm-tab on' : 'm-tab'} onClick={() => setScope('delegated')}>
          <Icon name="user" size={13} /> {t('tasks.delegated')}
        </button>
        <button className={scope === 'done_daily' ? 'm-tab on' : 'm-tab'} onClick={() => setScope('done_daily')}>
          <Icon name="check" size={13} /> انجام‌شدهٔ روزانه
        </button>
        <button className={scope === 'all' ? 'm-tab on' : 'm-tab'} onClick={() => setScope('all')}>
          {t('common.all')}
        </button>
      </div>

      {/* Group by + Project filter */}
      <div className="m-chips" style={{ background: 'var(--paper-2)', padding: '8px 14px' }}>
        <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', alignSelf: 'center' }}>گروه‌بندی</span>
        <button className={groupBy === 'date' ? 'm-chip on' : 'm-chip'} onClick={() => setGroupBy('date')}>تاریخ</button>
        <button className={groupBy === 'project' ? 'm-chip on' : 'm-chip'} onClick={() => setGroupBy('project')}>پروژه</button>
        <button className={groupBy === 'state' ? 'm-chip on' : 'm-chip'} onClick={() => setGroupBy('state')}>وضعیت</button>
        <button className={groupBy === 'none' ? 'm-chip on' : 'm-chip'} onClick={() => setGroupBy('none')}>بدون</button>
        <button
          className={projectFilter ? 'm-chip on' : 'm-chip'}
          onClick={() => setFilterOpen(true)}
          style={{ marginInlineStart: 'auto' }}
        >
          <Icon name="filter" size={11} />
          {projectFilter ? projects.find((p) => p.id === projectFilter)?.title ?? t('common.filter') : t('common.filter')}
        </button>
      </div>

      {tasks === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={6} height={56} /></div>
      ) : tasks.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="tasks" size={22} /></span>
          {scope === 'delegated' ? t('tasks.empty_delegated') : t('tasks.empty_list')}
        </div>
      ) : (
        grouped.map(([groupLabel, list]) => {
          if (list.length === 0) return null;
          const isLate = groupLabel === t('tasks.bucket_late');
          return (
            <div key={groupLabel || 'all'}>
              {groupLabel ? (
                <div className="m-section-h" style={isLate ? { color: 'var(--warn)' } : undefined}>
                  {groupLabel}
                  <span className="c">{faNum(list.length)}</span>
                </div>
              ) : null}
              <div className="m-list anim-stagger">
                {list.map((task) => (
                  <div className="m-row" key={task.id} style={{ alignItems: 'flex-start', paddingTop: 14, paddingBottom: 14 }}
                    onClick={() => setOpenTask(task.id)}>
                    <button
                      onClick={(e) => { e.stopPropagation(); void complete(task); }}
                      style={{
                        width: 22, height: 22, marginTop: 1, flex: '0 0 auto', cursor: 'pointer',
                        background: task.state === 'completed' ? 'var(--ok)' : 'var(--paper)',
                        border: '1.5px solid', borderColor: task.state === 'completed' ? 'var(--ok)' : 'var(--rule-strong)',
                        color: '#fff', display: 'grid', placeItems: 'center',
                      }}
                    >
                      {task.state === 'completed' ? <Icon name="check" size={12} /> : null}
                    </button>
                    <div className="mr-x">
                      <div className="mr-t" style={{
                        textDecoration: task.state === 'completed' ? 'line-through' : 'none',
                        color: task.state === 'completed' ? 'var(--ink-3)' : 'var(--ink)',
                      }}>
                        {task.title}
                      </div>
                      <div className="mr-s" style={{ display: 'flex', gap: 8, alignItems: 'center', flexWrap: 'wrap' }}>
                        {task.project ? (
                          <span style={{ display: 'inline-flex', alignItems: 'center', gap: 4 }}>
                            <span style={{ width: 6, height: 6, background: task.project.color, borderRadius: '50%' }} />
                            {task.project.title}
                          </span>
                        ) : null}
                        {task.weight ? <span>· {t('tasks.weight', { n: faNum(task.weight) })}</span> : null}
                        {(task.assignees ?? []).length > 0 ? <span>· {t('tasks.count_assignees', { n: faNum(task.assignees!.length) })}</span> : null}
                      </div>
                    </div>
                    {task.due_at ? (
                      <span className="mr-r" style={{
                        color: isLate ? 'var(--warn)' : undefined,
                        fontWeight: isLate ? 600 : undefined,
                      }}>
                        {faDueLabel(task.due_at)}
                      </span>
                    ) : null}
                  </div>
                ))}
              </div>
            </div>
          );
        })
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label={t('tasks.new_task')}>
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MNewTaskSheet
          projects={projects}
          onClose={() => setCreateOpen(false)}
          onCreated={() => { setCreateOpen(false); load(); flash('وظیفه ساخته شد.'); }}
          flash={flash}
        />
      ) : null}

      {filterOpen ? (
        <MFilterSheet
          projects={projects}
          value={projectFilter}
          onChange={(v) => { setProjectFilter(v); setFilterOpen(false); }}
          onClose={() => setFilterOpen(false)}
        />
      ) : null}

      {sortOpen ? (
        <MSortSheet value={sortBy} onChange={(v) => { setSortBy(v); setSortOpen(false); }} onClose={() => setSortOpen(false)} />
      ) : null}

      {openTask !== null ? (
        <MTaskDetailSheet
          taskId={openTask}
          onClose={() => setOpenTask(null)}
          onChanged={() => load()}
          flash={flash}
        />
      ) : null}

      {toast ? (
        <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>
          {toast}
        </div>
      ) : null}
    </>
  );
}

/* ───────────────── Create Task Sheet ───────────────── */

function MNewTaskSheet({ projects, onClose, onCreated, flash }: {
  projects: ProjectLite[];
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [projectId, setProjectId] = useState<number | ''>(projects[0]?.id ?? '');
  const [dueAt, setDueAt] = useState('');
  const [weight, setWeight] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(): Promise<void> {
    if (!title.trim() || !projectId) return;
    setBusy(true);
    try {
      await api.post('/tasks', {
        title,
        description: description || null,
        project_id: projectId,
        due_at: dueAt || null,
        weight: weight ? Number(weight) : null,
      });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('tasks.new_task')}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-field">
            <label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: طراحیِ صفحهٔ ورود" />
          </div>
          <div className="m-field">
            <label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={3}
              placeholder="جزئیاتِ بیشتر…" />
          </div>
          <div className="m-field">
            <label>پروژه</label>
            <select value={projectId} onChange={(e) => setProjectId(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب —</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="m-field">
            <label>سررسید</label>
            <JalaliDatePicker value={dueAt} onChange={(v) => setDueAt(v ?? '')} />
          </div>
          <div className="m-field">
            <label>وزن</label>
            <input type="number" min={1} max={10} value={weight} onChange={(e) => setWeight(e.target.value)}
              placeholder="پیش‌فرض ۱" />
          </div>
          <div style={{ padding: 14 }}>
            <button className="m-btn primary block" onClick={() => void submit()} disabled={busy || !title.trim() || !projectId}>
              {busy ? t('common.saving') : t('common.create')}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

/* ───────────────── Filter Sheet ───────────────── */

function MFilterSheet({ projects, value, onChange, onClose }: {
  projects: ProjectLite[];
  value: number | '';
  onChange: (v: number | '') => void;
  onClose: () => void;
}) {
  const t = useT();
  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('common.filter')} پروژه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-list">
            <div className="m-row" onClick={() => onChange('')}>
              <div className="mr-x"><div className="mr-t">{t('common.all')}</div></div>
              {value === '' ? <Icon name="check" size={16} /> : null}
            </div>
            {projects.map((p) => (
              <div className="m-row" key={p.id} onClick={() => onChange(p.id)}>
                <span className="mr-ic" style={{ width: 18, height: 18, background: p.color, border: 'none' }} />
                <div className="mr-x"><div className="mr-t">{p.title}</div></div>
                {value === p.id ? <Icon name="check" size={16} /> : null}
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

/* ───────────────── Task Detail Sheet ───────────────── */

function MTaskDetailSheet({ taskId, onClose, onChanged, flash }: {
  taskId: number;
  onClose: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const [task, setTask] = useState<Task | null>(null);
  const [checklist, setChecklist] = useState<ChecklistItem[] | null>(null);
  const [reports, setReports] = useState<Report[] | null>(null);
  const [members, setMembers] = useState<Assignee[]>([]);
  const [tab, setTab] = useState<'detail' | 'check' | 'reports'>('detail');
  const [editing, setEditing] = useState(false);
  const [form, setForm] = useState({ title: '', description: '', due_at: '', weight: '' });
  const [newItem, setNewItem] = useState('');
  const [newReport, setNewReport] = useState('');
  const newItemRef = useRef<HTMLInputElement | null>(null);

  useEffect(() => {
    api.get<Envelope<Task>>(`/tasks/${taskId}`).then((r) => setTask(r.data.data ?? null)).catch(() => undefined);
    api.get<Envelope<ChecklistItem[]>>(`/tasks/${taskId}/checklist`)
      .then((r) => setChecklist(r.data.data ?? [])).catch(() => setChecklist([]));
    api.get<Envelope<Report[]>>(`/tasks/${taskId}/reports`)
      .then((r) => setReports(r.data.data ?? [])).catch(() => setReports([]));
  }, [taskId]);

  useEffect(() => {
    if (!task) return;
    setForm({
      title: task.title,
      description: task.description ?? '',
      due_at: task.due_at ? task.due_at.slice(0, 10) : '',
      weight: task.weight != null ? String(task.weight) : '',
    });
    if (task.project_id) {
      api.get<Envelope<Assignee[]>>(`/projects/${task.project_id}/members`)
        .then((r) => setMembers(r.data.data ?? []))
        .catch(() => undefined);
    }
  }, [task]);

  async function save(): Promise<void> {
    try {
      await api.put(`/tasks/${taskId}`, {
        title: form.title,
        description: form.description || null,
        due_at: form.due_at || null,
        weight: form.weight ? Number(form.weight) : null,
      });
      const r = await api.get<Envelope<Task>>(`/tasks/${taskId}`);
      setTask(r.data.data ?? null);
      setEditing(false);
      onChanged();
      flash('ذخیره شد.');
    } catch (e) { flash(apiError(e)); }
  }

  async function complete(): Promise<void> {
    try {
      await api.post(`/tasks/${taskId}/complete`);
      const r = await api.get<Envelope<Task>>(`/tasks/${taskId}`);
      setTask(r.data.data ?? null);
      onChanged();
      flash('تکمیل شد ✓');
    } catch (e) { flash(apiError(e)); }
  }

  async function reopen(): Promise<void> {
    try {
      await api.post(`/tasks/${taskId}/reopen`);
      const r = await api.get<Envelope<Task>>(`/tasks/${taskId}`);
      setTask(r.data.data ?? null);
      onChanged();
      flash('بازگشایی شد.');
    } catch (e) { flash(apiError(e)); }
  }

  async function toggleAssignee(user: Assignee): Promise<void> {
    if (!task) return;
    const has = (task.assignees ?? []).some((a) => a.id === user.id);
    try {
      if (has) {
        await api.delete(`/tasks/${taskId}/assignees/${user.id}`);
      } else {
        await api.post(`/tasks/${taskId}/assignees`, { user_ids: [user.id], role: 'assignee' });
      }
      const r = await api.get<Envelope<Task>>(`/tasks/${taskId}`);
      setTask(r.data.data ?? null);
      onChanged();
    } catch (e) { flash(apiError(e)); }
  }

  async function toggleCheck(item: ChecklistItem): Promise<void> {
    setChecklist((prev) => (prev ?? []).map((c) => c.id === item.id ? { ...c, is_done: !c.is_done } : c));
    try {
      await api.put(`/tasks/${taskId}/checklist/${item.id}`, { is_done: !item.is_done });
    } catch (e) { flash(apiError(e)); }
  }

  async function addCheck(): Promise<void> {
    if (!newItem.trim()) return;
    try {
      const r = await api.post<Envelope<ChecklistItem>>(`/tasks/${taskId}/checklist`, { text: newItem });
      if (r.data.data) setChecklist((arr) => [...(arr ?? []), r.data.data!]);
      setNewItem('');
      newItemRef.current?.focus();
    } catch (e) { flash(apiError(e)); }
  }

  async function addReport(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!newReport.trim()) return;
    try {
      const r = await api.post<Envelope<Report>>(`/tasks/${taskId}/reports`, { body: newReport });
      if (r.data.data) setReports((arr) => [r.data.data!, ...(arr ?? [])]);
      setNewReport('');
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '94dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <span className="dh-pre">وظیفه</span>
          <h3>{task?.title ?? '…'}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>

        <div className="m-tabs">
          <button className={tab === 'detail' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('detail')}>جزئیات</button>
          <button className={tab === 'check' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('check')}>
            چک‌لیست {checklist?.length ? `(${faNum(checklist.length)})` : ''}
          </button>
          <button className={tab === 'reports' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('reports')}>
            گزارشات {reports?.length ? `(${faNum(reports.length)})` : ''}
          </button>
        </div>

        <div className="m-dbody anim-tab" key={tab}>
          {task === null ? (
            <div style={{ padding: 14 }}><SkeletonRows count={5} height={42} /></div>
          ) : tab === 'detail' ? (
            <>
              {editing ? (
                <>
                  <div className="m-field"><label>عنوان</label>
                    <input value={form.title} onChange={(e) => setForm({ ...form, title: e.target.value })} /></div>
                  <div className="m-field"><label>توضیحات</label>
                    <textarea rows={3} value={form.description} onChange={(e) => setForm({ ...form, description: e.target.value })} /></div>
                  <div className="m-field"><label>سررسید</label>
                    <JalaliDatePicker value={form.due_at} onChange={(v) => setForm({ ...form, due_at: v ?? '' })} /></div>
                  <div className="m-field"><label>وزن</label>
                    <input type="number" min={1} max={10} value={form.weight} onChange={(e) => setForm({ ...form, weight: e.target.value })} /></div>
                  <div style={{ padding: 14, display: 'flex', gap: 9 }}>
                    <button className="m-btn block" onClick={() => setEditing(false)}>{t('common.cancel')}</button>
                    <button className="m-btn primary block" onClick={() => void save()}>{t('common.save')}</button>
                  </div>
                </>
              ) : (
                <>
                  <div className="m-list">
                    <div className="m-row">
                      <span className="mr-ic"><Icon name="info" size={16} /></span>
                      <div className="mr-x">
                        <div className="mr-s">وضعیت</div>
                        <div className="mr-t">{
                          task.state === 'completed' ? t('tasks.state_completed')
                            : task.state === 'active' ? t('tasks.state_active')
                              : task.state === 'paused' ? t('tasks.state_paused')
                                : task.state === 'unassigned' ? t('tasks.state_unassigned')
                                  : task.state
                        }</div>
                      </div>
                    </div>
                    {task.due_at ? (
                      <div className="m-row">
                        <span className="mr-ic"><Icon name="clock" size={16} /></span>
                        <div className="mr-x"><div className="mr-s">سررسید</div><div className="mr-t">{faDueLabel(task.due_at)}</div></div>
                      </div>
                    ) : null}
                    {task.weight ? (
                      <div className="m-row">
                        <span className="mr-ic"><Icon name="flag" size={16} /></span>
                        <div className="mr-x"><div className="mr-s">وزن</div><div className="mr-t">{faNum(task.weight)}</div></div>
                      </div>
                    ) : null}
                    {task.project ? (
                      <div className="m-row">
                        <span className="mr-ic" style={{ background: task.project.color, color: '#fff', border: 'none' }} />
                        <div className="mr-x"><div className="mr-s">پروژه</div><div className="mr-t">{task.project.title}</div></div>
                      </div>
                    ) : null}
                  </div>

                  {task.description ? (
                    <div className="m-pad">
                      <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', textTransform: 'uppercase', marginBottom: 6 }}>
                        توضیحات
                      </div>
                      <div style={{ fontSize: 13, lineHeight: 1.75, whiteSpace: 'pre-wrap' }}>{task.description}</div>
                    </div>
                  ) : null}

                  <div className="m-section-h">انجام‌دهندگان</div>
                  <div className="m-list">
                    {members.map((m) => {
                      const has = (task.assignees ?? []).some((a) => a.id === m.id);
                      return (
                        <div className="m-row" key={m.id} onClick={() => void toggleAssignee(m)}>
                          <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(m.full_name)}</span>
                          <div className="mr-x"><div className="mr-t">{m.full_name}</div></div>
                          {has ? <Icon name="check" size={16} /> : null}
                        </div>
                      );
                    })}
                  </div>

                  <div style={{ padding: 14, display: 'flex', gap: 9 }}>
                    <button className="m-btn block" onClick={() => setEditing(true)}>
                      <Icon name="edit" size={12} /> {t('common.edit')}
                    </button>
                    {task.state === 'completed' ? (
                      <button className="m-btn block" onClick={() => void reopen()}>
                        <Icon name="restore" size={12} /> بازگشایی
                      </button>
                    ) : (
                      <button className="m-btn primary block" onClick={() => void complete()}>
                        <Icon name="check" size={12} /> تکمیل
                      </button>
                    )}
                  </div>
                </>
              )}
            </>
          ) : tab === 'check' ? (
            <>
              <div className="m-list">
                {(checklist ?? []).map((it) => (
                  <div className="m-row" key={it.id} onClick={() => void toggleCheck(it)}>
                    <span style={{
                      width: 18, height: 18,
                      background: it.is_done ? 'var(--ok)' : 'var(--paper)',
                      border: '1.5px solid', borderColor: it.is_done ? 'var(--ok)' : 'var(--rule-strong)',
                      display: 'grid', placeItems: 'center', color: '#fff',
                    }}>
                      {it.is_done ? <Icon name="check" size={10} /> : null}
                    </span>
                    <div className="mr-x">
                      <div className="mr-t" style={{
                        textDecoration: it.is_done ? 'line-through' : 'none',
                        color: it.is_done ? 'var(--ink-3)' : 'var(--ink)',
                      }}>{it.text}</div>
                    </div>
                  </div>
                ))}
                <div className="m-row" style={{ gap: 8 }}>
                  <input
                    ref={newItemRef}
                    value={newItem}
                    onChange={(e) => setNewItem(e.target.value)}
                    onKeyDown={(e) => { if (e.key === 'Enter') void addCheck(); }}
                    placeholder="+ افزودن ردیف…"
                    style={{ flex: 1, border: '1px dashed var(--rule)', background: 'transparent', padding: '7px 9px',
                      fontSize: 13, outline: 'none', fontFamily: 'var(--sans)' }}
                  />
                  <button className="m-icon-btn" onClick={() => void addCheck()}><Icon name="plus" size={14} /></button>
                </div>
              </div>
            </>
          ) : (
            <>
              <form onSubmit={addReport} style={{ padding: 14, display: 'flex', gap: 8 }}>
                <input
                  value={newReport}
                  onChange={(e) => setNewReport(e.target.value)}
                  placeholder="گزارشی برای این وظیفه…"
                  style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '9px 11px',
                    fontSize: 13, outline: 'none', fontFamily: 'var(--sans)' }}
                />
                <button type="submit" className="m-icon-btn" disabled={!newReport.trim()}
                  style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
                  <Icon name="send" size={14} />
                </button>
              </form>
              <div className="m-list">
                {(reports ?? []).map((rep) => (
                  <div className="m-row" key={rep.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
                    <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                      <span style={{ fontWeight: 600, fontSize: 12 }}>{rep.author?.full_name ?? '—'}</span>
                      <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>{rep.created_at?.slice(0, 10)}</span>
                    </div>
                    <div style={{ fontSize: 13, color: 'var(--ink-2)', lineHeight: 1.7 }}>{rep.body}</div>
                  </div>
                ))}
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}

/* ───────── Sort Sheet ───────── */

function MSortSheet({ value, onChange, onClose }: {
  value: SortBy;
  onChange: (v: SortBy) => void;
  onClose: () => void;
}) {
  const options: Array<[SortBy, string]> = [
    ['due', 'سررسید'],
    ['created', 'تاریخِ ایجاد'],
    ['weight', 'وزن'],
    ['title', 'عنوان'],
  ];
  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>مرتب‌سازی</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-list">
            {options.map(([k, label]) => (
              <div className="m-row" key={k} onClick={() => onChange(k)}>
                <div className="mr-x"><div className="mr-t">{label}</div></div>
                {value === k ? <Icon name="check" size={16} /> : null}
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
