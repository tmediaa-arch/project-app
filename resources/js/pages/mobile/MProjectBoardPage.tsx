import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { faNum, faRelative, initials } from '@/lib/format';
import { MobileSubHeader } from '@/components/MobileShell';

interface Column { id: number; title: string; position: number; is_done_column: boolean }
interface Task {
  id: number; title: string; state: string;
  due_at: string | null; board_column_id: number | null;
  assignees?: Array<{ id: number; full_name: string }>;
}
interface Project {
  id: number; title: string; description: string | null;
  color: string; status: string; type: 'simple' | 'advanced';
  progress_percent: number;
  members?: Array<{ id: number; full_name: string; role: string }>;
}
interface GanttPhase { id: number; title: string; color: string; position: number }
interface GanttTask { id: number; title: string; start_at: string | null; end_at: string | null; phase_id: number | null; progress_percent: number }

type Tab = 'board' | 'gantt' | 'settings';

export function MProjectBoardPage() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();
  const t = useT();
  const [project, setProject] = useState<Project | null>(null);
  const [columns, setColumns] = useState<Column[] | null>(null);
  const [tasks, setTasks] = useState<Task[] | null>(null);
  const [activeCol, setActiveCol] = useState<number | null>(null);
  const [tab, setTab] = useState<Tab>('board');
  const [createTaskCol, setCreateTaskCol] = useState<number | null>(null);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    api.get<Envelope<{ project: Project; columns: Column[]; tasks: Task[] }>>(`/projects/${id}/board`)
      .then((r) => {
        const data = r.data.data;
        if (data) {
          setProject(data.project);
          setColumns(data.columns);
          setTasks(data.tasks);
          if (data.columns.length > 0 && activeCol === null) {
            setActiveCol(data.columns[0].id);
          }
        }
      })
      .catch(() => { setColumns([]); setTasks([]); });
  }, [id, activeCol]);

  useEffect(load, [load]);

  if (!project) {
    return (
      <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
        <MobileSubHeader title="" onBack={() => navigate('/projects')} />
        <div style={{ padding: 14 }}><SkeletonRows count={6} height={48} /></div>
      </div>
    );
  }

  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={project.title}
        subtitle={`${faNum(tasks?.length ?? 0)} وظیفه · ${faNum(Math.round(project.progress_percent))}٪`}
        onBack={() => navigate('/projects')}
      />

      <div className="m-tabs">
        <button className={tab === 'board' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('board')}>{t('projects.tab_board')}</button>
        {project.type === 'advanced' ? (
          <button className={tab === 'gantt' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('gantt')}>{t('projects.tab_gantt')}</button>
        ) : null}
        <button className={tab === 'settings' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('settings')}>{t('projects.tab_settings')}</button>
      </div>

      <div style={{ flex: 1, overflowY: 'auto' }} className="anim-tab" key={tab}>
        {tab === 'board' ? (
          <BoardTab
            columns={columns ?? []}
            tasks={tasks ?? []}
            activeCol={activeCol}
            setActiveCol={setActiveCol}
            onAddTask={(colId) => setCreateTaskCol(colId)}
            onTasksChanged={load}
            flash={flash}
          />
        ) : null}
        {tab === 'gantt' ? <GanttTab projectId={Number(id)} /> : null}
        {tab === 'settings' ? <SettingsTab project={project} reload={load} flash={flash} /> : null}
      </div>

      {createTaskCol !== null ? (
        <NewTaskInColumn
          projectId={Number(id)}
          columnId={createTaskCol}
          onClose={() => setCreateTaskCol(null)}
          onCreated={() => { setCreateTaskCol(null); load(); flash('وظیفه ساخته شد.'); }}
          flash={flash}
        />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </div>
  );
}

/* ───────── Board Tab ───────── */

function BoardTab({ columns, tasks, activeCol, setActiveCol, onAddTask, onTasksChanged, flash }: {
  columns: Column[];
  tasks: Task[];
  activeCol: number | null;
  setActiveCol: (id: number) => void;
  onAddTask: (colId: number) => void;
  onTasksChanged: () => void;
  flash: (t: string) => void;
}) {
  const [moveFor, setMoveFor] = useState<Task | null>(null);
  const [busy, setBusy] = useState(false);
  const colTasks = tasks.filter((tk) => tk.board_column_id === activeCol);

  async function moveTo(t: Task, columnId: number): Promise<void> {
    if (busy || t.board_column_id === columnId) { setMoveFor(null); return; }
    setBusy(true);
    try {
      await api.put(`/tasks/${t.id}`, { board_column_id: columnId });
      flash('منتقل شد.');
      onTasksChanged();
      setMoveFor(null);
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-chips">
        {columns.map((c) => (
          <button
            key={c.id}
            className={activeCol === c.id ? 'm-chip on' : 'm-chip'}
            onClick={() => setActiveCol(c.id)}
          >
            {c.title}
            <span style={{
              fontFamily: 'var(--mono)', fontSize: 9, marginInlineStart: 6,
              padding: '1px 6px', background: 'var(--paper-2)', border: '1px solid var(--rule)',
            }}>
              {faNum(tasks.filter((x) => x.board_column_id === c.id).length)}
            </span>
          </button>
        ))}
      </div>

      {colTasks.length === 0 ? (
        <div className="m-empty">ستون خالی است.</div>
      ) : (
        <div className="m-list anim-stagger">
          {colTasks.map((tk) => (
            <div className="m-row" key={tk.id} style={{ cursor: 'pointer' }}>
              <span className="mr-ic" style={{
                background: tk.state === 'completed' ? 'var(--ok)' : 'var(--paper-2)',
                color: tk.state === 'completed' ? '#fff' : 'var(--ink-3)',
              }}>
                {tk.state === 'completed' ? <Icon name="check" size={14} /> : <Icon name="tasks" size={16} />}
              </span>
              <div className="mr-x" onClick={() => setMoveFor(tk)}>
                <div className="mr-t" style={{
                  textDecoration: tk.state === 'completed' ? 'line-through' : 'none',
                  color: tk.state === 'completed' ? 'var(--ink-3)' : 'var(--ink)',
                }}>{tk.title}</div>
                {(tk.assignees ?? []).length > 0 ? (
                  <div className="mr-s">{(tk.assignees ?? []).map((a) => a.full_name).join('، ')}</div>
                ) : null}
              </div>
              {tk.due_at ? <span className="mr-r">{faRelative(tk.due_at)}</span> : null}
              <button className="m-icon-btn" style={{ width: 30, height: 30 }} onClick={() => setMoveFor(tk)} aria-label="جابه‌جا کن">
                <Icon name="forward" size={13} />
              </button>
            </div>
          ))}
        </div>
      )}

      {activeCol !== null ? (
        <div className="m-pad">
          <button className="m-btn block" onClick={() => onAddTask(activeCol)}>
            <Icon name="plus" size={12} /> افزودنِ وظیفه به این ستون
          </button>
        </div>
      ) : null}

      {moveFor ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setMoveFor(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dhead">
              <h3>جابه‌جاییِ وظیفه</h3>
              <button className="m-dclose" onClick={() => setMoveFor(null)}><Icon name="close" size={14} /></button>
            </div>
            <div className="m-dbody">
              <div style={{ padding: '0 14px 8px', fontSize: 12, color: 'var(--ink-3)' }}>
                «{moveFor.title}» را به کدام ستون منتقل می‌کنید؟
              </div>
              <div className="m-list">
                {columns.map((c) => {
                  const current = moveFor.board_column_id === c.id;
                  return (
                    <div className="m-row" key={c.id} onClick={() => void moveTo(moveFor, c.id)}
                      style={{ opacity: current ? 0.55 : 1, cursor: current ? 'default' : 'pointer' }}>
                      <span className="mr-ic">
                        {c.is_done_column ? <Icon name="check" size={14} /> : <Icon name="projects" size={14} />}
                      </span>
                      <div className="mr-x">
                        <div className="mr-t">{c.title}</div>
                        <div className="mr-s">
                          {faNum(tasks.filter((x) => x.board_column_id === c.id).length)} وظیفه
                          {current ? ' · ستونِ فعلی' : ''}
                        </div>
                      </div>
                      {current ? <Icon name="check" size={16} /> : <Icon name="caret" size={14} />}
                    </div>
                  );
                })}
              </div>
            </div>
          </div>
        </div>
      ) : null}
    </>
  );
}

/* ───────── Gantt Tab (سادهٔ موبایل) ───────── */

function GanttTab({ projectId }: { projectId: number }) {
  const [data, setData] = useState<{ phases: GanttPhase[]; tasks: GanttTask[] } | null>(null);

  useEffect(() => {
    api.get<Envelope<{ phases: GanttPhase[]; tasks: GanttTask[] }>>(`/projects/${projectId}/gantt`)
      .then((r) => setData(r.data.data ?? { phases: [], tasks: [] }))
      .catch(() => setData({ phases: [], tasks: [] }));
  }, [projectId]);

  if (data === null) return <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>;
  if (data.phases.length === 0) return <div className="m-empty">فازی تعریف نشده.</div>;

  return (
    <>
      {data.phases.map((ph) => {
        const phTasks = data.tasks.filter((t) => t.phase_id === ph.id);
        return (
          <div key={ph.id}>
            <div className="m-section-h">
              <span style={{ display: 'inline-flex', alignItems: 'center', gap: 7 }}>
                <span style={{ width: 8, height: 8, borderRadius: '50%', background: ph.color }} />
                {ph.title}
              </span>
              <span className="c">{faNum(phTasks.length)} وظیفه</span>
            </div>
            <div className="m-list">
              {phTasks.map((t) => (
                <div className="m-row" key={t.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 6 }}>
                  <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                    <span style={{ fontWeight: 600 }}>{t.title}</span>
                    <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{faNum(t.progress_percent)}٪</span>
                  </div>
                  {t.start_at && t.end_at ? (
                    <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>
                      {t.start_at.slice(0, 10)} → {t.end_at.slice(0, 10)}
                    </div>
                  ) : null}
                  <div style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                    <div style={{ position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${t.progress_percent}%`, background: ph.color }} />
                  </div>
                </div>
              ))}
            </div>
          </div>
        );
      })}
    </>
  );
}

/* ───────── Settings Tab ───────── */

function SettingsTab({ project, reload, flash }: {
  project: Project;
  reload: () => void;
  flash: (t: string) => void;
}) {
  const [title, setTitle] = useState(project.title);
  const [description, setDescription] = useState(project.description ?? '');
  const [color, setColor] = useState(project.color);
  const [busy, setBusy] = useState(false);
  const COLORS = ['#2563eb', '#7c3aed', '#dc2626', '#ea580c', '#16a34a', '#0891b2', '#db2777'];

  async function save(): Promise<void> {
    setBusy(true);
    try {
      await api.put(`/projects/${project.id}`, { title, description: description || null, color });
      reload();
      flash('ذخیره شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function archive(): Promise<void> {
    if (!window.confirm('پروژه بایگانی شود؟')) return;
    try {
      await api.post(`/projects/${project.id}/archive`);
      flash('بایگانی شد.');
      reload();
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <div className="m-field"><label>عنوان</label>
        <input value={title} onChange={(e) => setTitle(e.target.value)} /></div>
      <div className="m-field"><label>توضیحات</label>
        <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={3} /></div>
      <div className="m-field"><label>رنگ</label>
        <div style={{ display: 'flex', gap: 9, flexWrap: 'wrap' }}>
          {COLORS.map((c) => (
            <button key={c} type="button" onClick={() => setColor(c)}
              style={{ width: 34, height: 34, background: c, border: 'none', cursor: 'pointer',
                outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2 }} />
          ))}
        </div>
      </div>

      <div className="m-section-h">اعضای پروژه</div>
      <div className="m-list">
        {(project.members ?? []).map((m) => (
          <div className="m-row" key={m.id}>
            <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(m.full_name)}</span>
            <div className="mr-x">
              <div className="mr-t">{m.full_name}</div>
              <div className="mr-s">{m.role}</div>
            </div>
          </div>
        ))}
      </div>

      <div className="m-pad" style={{ display: 'flex', gap: 9 }}>
        <button className="m-btn block" onClick={() => void archive()} style={{ borderColor: 'var(--warn)', color: 'var(--warn)' }}>
          <Icon name="archive" size={12} /> بایگانی
        </button>
        <button className="m-btn primary block" disabled={busy} onClick={() => void save()}>
          {busy ? '…' : 'ذخیره'}
        </button>
      </div>
    </>
  );
}

/* ───────── New Task in column ───────── */

function NewTaskInColumn({ projectId, columnId, onClose, onCreated, flash }: {
  projectId: number;
  columnId: number;
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [dueAt, setDueAt] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    setBusy(true);
    try {
      await api.post('/tasks', {
        title, description: description || null, project_id: projectId,
        board_column_id: columnId, due_at: dueAt || null,
      });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>وظیفهٔ تازه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={3} /></div>
          <div className="m-field"><label>سررسید</label>
            <JalaliDatePicker value={dueAt} onChange={(v) => setDueAt(v ?? '')} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim()}>
              {busy ? '…' : 'ایجاد'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
