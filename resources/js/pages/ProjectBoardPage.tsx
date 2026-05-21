import { lazy, Suspense, useCallback, useEffect, useState, type FormEvent } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import type { GanttData, ZoomLevel } from '@/components/GanttChart';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faDueLabel, initials } from '@/lib/format';
import '@css/pages/project-board.css';

// نمودار amCharts سنگین است؛ فقط هنگام باز شدنِ نمای گانت بارگذاری می‌شود.
const GanttChart = lazy(() =>
  import('@/components/GanttChart').then((m) => ({ default: m.GanttChart })),
);

interface AdvancedSettings {
  weighted_tasks_enabled?: boolean;
  weighted_progress_enabled?: boolean;
}
interface ProjectHead {
  id: number;
  title: string;
  color: string;
  type: string;
  status: string;
  progress_percent: number;
  members_count?: number;
  tasks_count?: number;
  advanced_settings?: AdvancedSettings | null;
}
interface BoardTask {
  id: number;
  title: string;
  state: string;
  due_at: string | null;
  assignees?: Array<{ id: number; full_name: string }>;
}
interface BoardColumn {
  id: number;
  title: string;
  is_done_column: boolean;
  progress_percent: number;
  tasks: BoardTask[];
}
interface BoardData {
  board_id: number;
  progress_percent: number;
  columns: BoardColumn[];
}

export function ProjectBoardPage() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();
  const [project, setProject] = useState<ProjectHead | null>(null);
  const [board, setBoard] = useState<BoardData | null>(null);
  const [view, setView] = useState<'board' | 'gantt'>('board');
  const [error, setError] = useState('');
  const [newColumn, setNewColumn] = useState('');
  const [toast, setToast] = useState('');
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [addTaskFor, setAddTaskFor] = useState<number | null>(null);
  const [newTaskTitle, setNewTaskTitle] = useState('');
  const [taskBusy, setTaskBusy] = useState(false);

  async function addTask(columnId: number): Promise<void> {
    if (!newTaskTitle.trim() || taskBusy) return;
    setTaskBusy(true);
    try {
      await api.post('/tasks', {
        project_id: Number(id),
        board_column_id: columnId,
        title: newTaskTitle.trim(),
      });
      setNewTaskTitle('');
      setAddTaskFor(null);
      loadBoard();
    } catch (e) { setToast(apiError(e)); }
    finally { setTaskBusy(false); }
  }

  function loadBoard(): void {
    api
      .get<Envelope<BoardData>>(`/projects/${id}/board`)
      .then((r) => setBoard(r.data.data ?? null))
      .catch((e) => setError(apiError(e)));
  }

  function refreshProject(): void {
    api
      .get<Envelope<ProjectHead>>(`/projects/${id}`)
      .then((r) => setProject(r.data.data ?? null))
      .catch((e) => setError(apiError(e)));
  }

  useEffect(() => {
    refreshProject();
    loadBoard();
  }, [id]);

  async function archive(): Promise<void> {
    try {
      await api.post(`/projects/${id}/archive`);
      setToast('پروژه آرشیو شد.');
      window.setTimeout(() => navigate('/projects'), 1200);
    } catch (e) {
      setToast(apiError(e));
    }
  }

  async function addColumn(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!newColumn.trim()) return;
    try {
      await api.post(`/projects/${id}/board/columns`, { title: newColumn });
      setNewColumn('');
      loadBoard();
    } catch (err) {
      setToast(apiError(err));
    }
  }

  if (error) {
    return <div className="dash"><div className="anotice warn">{error}</div></div>;
  }
  if (!project || !board) {
    return <div className="screen-center"><div className="spinner" /></div>;
  }

  const isWeighted = Boolean(
    project.advanced_settings?.weighted_tasks_enabled
      && project.advanced_settings?.weighted_progress_enabled,
  );

  return (
    <div>
      <div className="proj-head">
        <span className="ptag" style={{ background: project.color }} />
        <div className="ph-x">
          <h1>{project.title}</h1>
          <div className="pm">
            {faNum(project.tasks_count ?? 0)} وظیفه · {faNum(project.members_count ?? 0)} عضو ·{' '}
            {project.type === 'advanced' ? 'پیشرفته' : 'ساده'} ·{' '}
            {faNum(Math.round(project.progress_percent))}٪ پیشرفت{isWeighted ? ' (وزنی)' : ''}
            {project.status === 'archived' ? ' · آرشیو' : ''}
          </div>
        </div>
        <div className="seg" style={{ marginInlineStart: 'auto' }}>
          <button className={view === 'board' ? 'on' : ''} onClick={() => setView('board')}>بُرد</button>
          <button className={view === 'gantt' ? 'on' : ''} onClick={() => setView('gantt')}>گانت</button>
        </div>
        <button className="btn" onClick={() => setSettingsOpen(true)} title="تنظیمات پیشرفته">
          <Icon name="settings" size={12} />تنظیمات
        </button>
        <button className="btn" onClick={() => navigate('/projects')}>بازگشت</button>
        {project.status === 'active' ? (
          <button className="btn" onClick={() => void archive()}>آرشیو پروژه</button>
        ) : null}
      </div>
      {settingsOpen ? (
        <ProjectSettingsModal
          project={project}
          onClose={() => setSettingsOpen(false)}
          onSaved={() => { setSettingsOpen(false); refreshProject(); setToast('تنظیمات ذخیره شد.'); }}
        />
      ) : null}

      {view === 'gantt' ? (
        <GanttView projectId={String(id)} projectTitle={project.title} flash={setToast} />
      ) : (
      <div className="board-wrap">
        <div className="board">
          {board.columns.map((col) => (
            <div className="bcol" key={col.id}>
              <div className="bcol-h">
                <span className="bdot" style={{ background: col.is_done_column ? 'var(--ok)' : 'var(--accent)' }} />
                <span className="bt">{col.title}</span>
                <span className="bc">{faNum(col.tasks.length)}</span>
              </div>
              <div className="bcol-body">
                {col.tasks.length === 0 ? (
                  <div className="bcol-empty">وظیفه‌ای نیست</div>
                ) : (
                  col.tasks.map((t) => (
                    <div className="tcard" key={t.id}>
                      <div className="tct">{t.title}</div>
                      <div className="tcm">
                        {t.due_at ? <span>{faDueLabel(t.due_at)}</span> : null}
                        <div style={{ flex: 1 }} />
                        {(t.assignees ?? []).slice(0, 3).map((a) => (
                          <span className="av" key={a.id}>{initials(a.full_name)}</span>
                        ))}
                      </div>
                    </div>
                  ))
                )}
                {addTaskFor === col.id ? (
                  <form className="tcard tcard-add" onSubmit={(e) => { e.preventDefault(); void addTask(col.id); }}
                    style={{ padding: 8, display: 'flex', flexDirection: 'column', gap: 6 }}>
                    <input
                      autoFocus
                      value={newTaskTitle}
                      onChange={(e) => setNewTaskTitle(e.target.value)}
                      onKeyDown={(e) => { if (e.key === 'Escape') { setAddTaskFor(null); setNewTaskTitle(''); } }}
                      placeholder="عنوان وظیفه…"
                      style={{ width: '100%', border: '1px solid var(--rule)', background: 'var(--paper)', padding: '7px 9px', fontSize: 12.5, outline: 'none', fontFamily: 'var(--sans)' }}
                    />
                    <div style={{ display: 'flex', gap: 6 }}>
                      <button type="submit" className="btn primary anim-press" disabled={taskBusy || !newTaskTitle.trim()} style={{ flex: 1 }}>
                        {taskBusy ? '…' : 'افزودن'}
                      </button>
                      <button type="button" className="btn" onClick={() => { setAddTaskFor(null); setNewTaskTitle(''); }}>
                        <Icon name="close" size={12} />
                      </button>
                    </div>
                  </form>
                ) : (
                  <button
                    type="button"
                    className="bcol-add-task anim-press"
                    onClick={() => { setAddTaskFor(col.id); setNewTaskTitle(''); }}
                    style={{
                      width: '100%', padding: '8px 10px', fontSize: 11.5,
                      background: 'transparent', border: '1px dashed var(--rule)',
                      color: 'var(--ink-3)', cursor: 'pointer', textAlign: 'start',
                      display: 'flex', alignItems: 'center', gap: 6, marginTop: 6,
                    }}>
                    <Icon name="plus" size={12} /> افزودنِ کارت
                  </button>
                )}
              </div>
            </div>
          ))}
          <form className="bcol bcol-add" onSubmit={addColumn}>
            <div className="bcol-h"><span className="bt">ستون جدید</span></div>
            <div className="bcol-body">
              <input
                value={newColumn}
                onChange={(e) => setNewColumn(e.target.value)}
                placeholder="عنوان ستون…"
              />
              <button className="btn primary" type="submit" disabled={!newColumn.trim()}>
                <Icon name="plus" size={12} />افزودن ستون
              </button>
            </div>
          </form>
        </div>
      </div>
      )}

      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

const ZOOM_LABEL: Record<ZoomLevel, string> = {
  day: 'روزانه', week: 'هفتگی', month: 'ماهانه', quarter: 'فصلی',
};

function GanttView({ projectId, projectTitle, flash }: {
  projectId: string;
  projectTitle: string;
  flash: (t: string) => void;
}) {
  const [data, setData] = useState<GanttData | null>(null);
  const [accessError, setAccessError] = useState('');
  const [zoom, setZoom] = useState<ZoomLevel>('week');
  const [phaseTitle, setPhaseTitle] = useState('');
  const [depPre, setDepPre] = useState<number | ''>('');
  const [depDep, setDepDep] = useState<number | ''>('');

  const load = useCallback(() => {
    api
      .get<Envelope<GanttData>>(`/projects/${projectId}/gantt`)
      .then((r) => setData(r.data.data ?? null))
      .catch((e) => {
        const status = (e as { response?: { status?: number } }).response?.status;
        if (status === 403) setAccessError(apiError(e));
        else flash(apiError(e));
      });
  }, [projectId, flash]);

  useEffect(load, [load]);

  async function addPhase(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!phaseTitle.trim()) return;
    try {
      await api.post(`/projects/${projectId}/gantt/phases`, { title: phaseTitle.trim() });
      setPhaseTitle('');
      load();
    } catch (err) { flash(apiError(err)); }
  }

  async function addDep(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!depPre || !depDep || depPre === depDep) return;
    try {
      await api.post(`/projects/${projectId}/gantt/dependencies`, {
        predecessor_task_id: depPre, dependent_task_id: depDep,
      });
      setDepPre(''); setDepDep('');
      load();
      flash('وابستگی افزوده شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function delDep(id: number): Promise<void> {
    try {
      await api.delete(`/projects/${projectId}/gantt/dependencies/${id}`);
      load();
    } catch (err) { flash(apiError(err)); }
  }

  async function reschedule(taskId: number, startMs: number, endMs: number): Promise<void> {
    try {
      await api.put(`/projects/${projectId}/gantt/tasks/${taskId}`, {
        starts_at: new Date(startMs).toISOString(),
        due_at: new Date(endMs).toISOString(),
      });
      load();
    } catch (err) { flash(apiError(err)); }
  }

  if (accessError) return <div className="gv"><div className="dcard-empty">{accessError}</div></div>;
  if (!data) return <div className="gv"><SkeletonRows count={6} height={42} /></div>;

  const taskName = (id: number): string => data.tasks.find((t) => t.id === id)?.title ?? `#${id}`;
  const phases = [...data.phases].sort((a, b) => a.position - b.position);
  const editable = data.can_edit;

  return (
    <div className="gv">
      <div className="gv-bar">
        <h3>گانتِ {projectTitle}</h3>
        {editable ? null : <span className="gv-ro">فقط‌خواندنی</span>}
        <select
          value={zoom}
          onChange={(e) => setZoom(e.target.value as ZoomLevel)}
          className="gv-zoom"
        >
          {Object.entries(ZOOM_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
        </select>
      </div>

      {phases.length > 0 ? (
        <div className="gantt-legend">
          {phases.map((p) => (
            <span className="gl-item" key={p.id}>
              <span className="gl-dot" style={{ background: p.color || 'var(--ink-3)' }} />
              {p.title}
            </span>
          ))}
          <span className="gl-item">
            <span className="gl-dot" style={{ background: 'var(--ink-3)' }} />
            مستقل
          </span>
        </div>
      ) : null}

      <Suspense fallback={<SkeletonRows count={5} height={36} />}>
        <GanttChart data={data} zoom={zoom} editable={editable} onReschedule={reschedule} />
      </Suspense>

      {editable ? (
        <form className="gv-add" onSubmit={addPhase}>
          <input value={phaseTitle} onChange={(e) => setPhaseTitle(e.target.value)} placeholder="عنوانِ فازِ جدید…" />
          <button className="btn" type="submit" disabled={!phaseTitle.trim()}>
            <Icon name="plus" size={11} /> افزودنِ فاز
          </button>
        </form>
      ) : null}

      <div className="gv-deps">
        <h4>وابستگی‌ها</h4>
        {data.dependencies.length === 0 ? (
          <div className="dcard-empty" style={{ padding: '6px 0' }}>وابستگی‌ای تعریف نشده است.</div>
        ) : (
          data.dependencies.map((d) => (
            <div className="gv-dep" key={d.id}>
              <span className={d.is_valid ? 'gv-dep-dot ok' : 'gv-dep-dot bad'} />
              <span>{taskName(d.predecessor_task_id)}</span>
              <Icon name="forward" size={11} />
              <span>{taskName(d.dependent_task_id)}</span>
              <span className="gv-dep-tag">{d.is_valid ? 'معتبر' : 'هم‌پوشان'}</span>
              {editable ? (
                <button className="cl-x" onClick={() => delDep(d.id)}><Icon name="close" size={12} /></button>
              ) : null}
            </div>
          ))
        )}
        {editable ? (
          <form className="gv-dep-form" onSubmit={addDep}>
            <select value={depPre} onChange={(e) => setDepPre(e.target.value ? Number(e.target.value) : '')}>
              <option value="">وظیفهٔ پیش‌نیاز</option>
              {data.tasks.map((t) => <option key={t.id} value={t.id}>{t.title}</option>)}
            </select>
            <Icon name="forward" size={12} />
            <select value={depDep} onChange={(e) => setDepDep(e.target.value ? Number(e.target.value) : '')}>
              <option value="">وظیفهٔ وابسته</option>
              {data.tasks.map((t) => <option key={t.id} value={t.id}>{t.title}</option>)}
            </select>
            <button className="btn" type="submit" disabled={!depPre || !depDep || depPre === depDep}>افزودن</button>
          </form>
        ) : null}
      </div>
    </div>
  );
}

function ProjectSettingsModal({ project, onClose, onSaved }: {
  project: ProjectHead;
  onClose: () => void;
  onSaved: () => void;
}) {
  const initial = project.advanced_settings ?? {};
  const [section, setSection] = useState<'general' | 'advanced' | 'copy' | 'meeting' | 'lifecycle'>('general');
  // Copy wizard
  const [copyStep, setCopyStep] = useState(1);
  const [copyTitle, setCopyTitle] = useState(`${project.title} — کپی`);
  const [copyIncludePhases, setCopyIncludePhases] = useState(true);
  const [copyIncludeBoardColumns, setCopyIncludeBoardColumns] = useState(true);
  const [copyIncludeTasks, setCopyIncludeTasks] = useState(false);
  const [copyIncludeMembers, setCopyIncludeMembers] = useState(true);
  const [copyBusy, setCopyBusy] = useState(false);
  // Meeting lobby
  const [mediaState, setMediaState] = useState<'idle' | 'checking' | 'ok' | 'denied'>('idle');
  const [hasMic, setHasMic] = useState(false);
  const [hasCam, setHasCam] = useState(false);
  const [title, setTitle] = useState(project.title);
  const [color, setColor] = useState(project.color);
  const [weightedTasks, setWeightedTasks] = useState(Boolean(initial.weighted_tasks_enabled));
  const [weightedProgress, setWeightedProgress] = useState(Boolean(initial.weighted_progress_enabled));
  const [ganttEnabled, setGanttEnabled] = useState((initial as Record<string, unknown>).gantt_enabled !== false);
  const [restrictTaskCreate, setRestrictTaskCreate] = useState(Boolean((initial as Record<string, unknown>).restrict_task_create));
  const [editAdminsOnly, setEditAdminsOnly] = useState(Boolean((initial as Record<string, unknown>).edit_admins_only));
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.put(`/projects/${project.id}`, {
        title,
        color,
        advanced_settings: {
          ...initial,
          weighted_tasks_enabled: weightedTasks,
          weighted_progress_enabled: weightedTasks && weightedProgress,
          gantt_enabled: ganttEnabled,
          restrict_task_create: restrictTaskCreate,
          edit_admins_only: editAdminsOnly,
        },
      });
      onSaved();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function archive(): Promise<void> {
    if (!window.confirm('این پروژه آرشیو شود؟ تمامِ وظایفِ آن همچنان قابلِ مشاهده هستند ولی پروژه از فهرستِ فعال‌ها جدا می‌شود.')) return;
    try {
      await api.post(`/projects/${project.id}/archive`);
      onSaved();
    } catch (err) {
      setError(apiError(err));
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox ps-modal" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>تنظیمات پروژه</h3></div>
        <div className="ps-tabs">
          <button type="button" className={section === 'general' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('general')}>
            <Icon name="settings" size={12} />اطلاعاتِ کلی
          </button>
          <button type="button" className={section === 'advanced' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('advanced')}>
            <Icon name="check" size={12} />تنظیمات پیشرفته
          </button>
          <button type="button" className={section === 'copy' ? 'ps-tab on' : 'ps-tab'} onClick={() => { setSection('copy'); setCopyStep(1); }}>
            <Icon name="copy" size={12} />کپیِ پروژه
          </button>
          <button type="button" className={section === 'meeting' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('meeting')}>
            <Icon name="phone" size={12} />جلسهٔ آنلاین
          </button>
          <button type="button" className={section === 'lifecycle' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('lifecycle')}>
            <Icon name="archive" size={12} />چرخهٔ حیات
          </button>
        </div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          {section === 'general' ? (
            <>
              <div className="fld"><label>عنوانِ پروژه</label>
                <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} required /></div>
              <div className="fld"><label>رنگِ پروژه</label>
                <input type="color" value={color} onChange={(e) => setColor(e.target.value)}
                  style={{ width: 80, height: 32, padding: 0, border: '1px solid var(--rule)' }} /></div>
              <p style={{ fontSize: 11, color: 'var(--ink-3)', marginTop: 8, lineHeight: 1.7 }}>
                نوعِ پروژه («ساده» یا «پیشرفته») با تب «تنظیمات پیشرفته» به یک‌سو قفل می‌شود.
              </p>
            </>
          ) : null}

          {section === 'advanced' ? (
            <>
              <h4 className="ps-h">پیشرفتِ وزنی (§۳.۷ مدل دامنه)</h4>
              <label className="ckline ps-line">
                <input type="checkbox" checked={weightedTasks} onChange={(e) => setWeightedTasks(e.target.checked)} />
                <span>وظایفِ پروژه دارای وزن هستند</span>
              </label>
              <label className="ckline ps-line" style={{ opacity: weightedTasks ? 1 : 0.5 }}>
                <input type="checkbox" disabled={!weightedTasks}
                  checked={weightedTasks && weightedProgress}
                  onChange={(e) => setWeightedProgress(e.target.checked)} />
                <span>نمایشِ پیشرفت بر مبنای وزن</span>
              </label>
              <h4 className="ps-h">فعال‌سازیِ ماژول‌ها</h4>
              <label className="ckline ps-line">
                <input type="checkbox" checked={ganttEnabled} onChange={(e) => setGanttEnabled(e.target.checked)} />
                <span>گانت‌چارت برای این پروژه</span>
              </label>
              <h4 className="ps-h">قواعدِ ایجاد و ویرایشِ وظیفه</h4>
              <label className="ckline ps-line">
                <input type="checkbox" checked={restrictTaskCreate} onChange={(e) => setRestrictTaskCreate(e.target.checked)} />
                <span>فقط مدیرانِ پروژه می‌توانند وظیفه ایجاد کنند</span>
              </label>
              <label className="ckline ps-line">
                <input type="checkbox" checked={editAdminsOnly} onChange={(e) => setEditAdminsOnly(e.target.checked)} />
                <span>وظایف فقط برای مدیران قابلِ ویرایش باشند</span>
              </label>
            </>
          ) : null}

          {section === 'copy' ? (
            <>
              <h4 className="ps-h">گامِ {copyStep === 1 ? '۱' : copyStep === 2 ? '۲' : copyStep === 3 ? '۳' : '۴'} از ۴</h4>
              {copyStep === 1 ? (
                <>
                  <div className="fld"><label>عنوانِ پروژهٔ کپی</label>
                    <input type="text" value={copyTitle} onChange={(e) => setCopyTitle(e.target.value)} required /></div>
                  <p style={{ fontSize: 11.5, color: 'var(--ink-3)', lineHeight: 1.85 }}>
                    یک نسخهٔ تازه از این پروژه ساخته می‌شود. در گام‌های بعد عناصرِ کپی‌شدنی را انتخاب می‌کنید.
                  </p>
                </>
              ) : null}
              {copyStep === 2 ? (
                <>
                  <h4 className="ps-h">انتخابِ عناصرِ ساختاری</h4>
                  <label className="ckline ps-line">
                    <input type="checkbox" checked={copyIncludePhases} onChange={(e) => setCopyIncludePhases(e.target.checked)} />
                    <span>فازهای گانت</span>
                  </label>
                  <label className="ckline ps-line">
                    <input type="checkbox" checked={copyIncludeBoardColumns} onChange={(e) => setCopyIncludeBoardColumns(e.target.checked)} />
                    <span>ستون‌های بُرد</span>
                  </label>
                </>
              ) : null}
              {copyStep === 3 ? (
                <>
                  <h4 className="ps-h">محتوا و اعضا</h4>
                  <label className="ckline ps-line">
                    <input type="checkbox" checked={copyIncludeTasks} onChange={(e) => setCopyIncludeTasks(e.target.checked)} />
                    <span>وظایفِ پروژه (با وضعیتِ «بدونِ انجام‌دهنده» در کپی)</span>
                  </label>
                  <label className="ckline ps-line">
                    <input type="checkbox" checked={copyIncludeMembers} onChange={(e) => setCopyIncludeMembers(e.target.checked)} />
                    <span>اعضای پروژه</span>
                  </label>
                </>
              ) : null}
              {copyStep === 4 ? (
                <>
                  <h4 className="ps-h">تأییدِ نهایی</h4>
                  <div style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.95 }}>
                    کپیِ پروژه با نام <b>{copyTitle}</b> ساخته می‌شود شاملِ:
                    <ul style={{ marginTop: 8, paddingInlineStart: 18 }}>
                      <li>تنظیماتِ پایه (رنگ، توضیحات، تنظیماتِ پیشرفته)</li>
                      {copyIncludePhases ? <li>فازهای گانت</li> : null}
                      {copyIncludeBoardColumns ? <li>ستون‌های بُرد</li> : null}
                      {copyIncludeTasks ? <li>وظایف</li> : null}
                      {copyIncludeMembers ? <li>اعضای پروژه</li> : null}
                    </ul>
                  </div>
                </>
              ) : null}
              <div style={{ display: 'flex', gap: 8, marginTop: 14 }}>
                {copyStep > 1 ? (
                  <button type="button" className="btn" onClick={() => setCopyStep(copyStep - 1)}>گامِ قبل</button>
                ) : null}
                <span style={{ flex: 1 }} />
                {copyStep < 4 ? (
                  <button type="button" className="btn primary" onClick={() => setCopyStep(copyStep + 1)} disabled={!copyTitle.trim()}>
                    گامِ بعد
                  </button>
                ) : (
                  <button type="button" className="btn primary" disabled={copyBusy} onClick={async () => {
                    setCopyBusy(true);
                    try {
                      await api.post(`/projects/${project.id}/copy`, {
                        title: copyTitle,
                        include_phases: copyIncludePhases,
                        include_board_columns: copyIncludeBoardColumns,
                        include_tasks: copyIncludeTasks,
                        include_members: copyIncludeMembers,
                      });
                      setError('');
                      onSaved();
                    } catch (err) { setError(apiError(err)); }
                    finally { setCopyBusy(false); }
                  }}>
                    {copyBusy ? 'در حال ساخت…' : 'ساختِ کپی'}
                  </button>
                )}
              </div>
            </>
          ) : null}

          {section === 'meeting' ? (
            <>
              <h4 className="ps-h">پیش‌نمایش — بررسیِ دستگاه</h4>
              <p style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.85 }}>
                پیش از پیوستن به جلسهٔ تصویری، دسترسیِ میکروفون و دوربین را آزمایش کنید.
              </p>
              <div style={{ display: 'flex', gap: 8, marginTop: 12, flexWrap: 'wrap' }}>
                <button type="button" className="btn" disabled={mediaState === 'checking'} onClick={async () => {
                  setMediaState('checking');
                  try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true, video: true });
                    setHasMic(stream.getAudioTracks().length > 0);
                    setHasCam(stream.getVideoTracks().length > 0);
                    stream.getTracks().forEach((t) => t.stop());
                    setMediaState('ok');
                  } catch {
                    setMediaState('denied');
                  }
                }}>
                  <Icon name="phone" size={12} />آزمونِ میکروفون و دوربین
                </button>
                {mediaState === 'ok' ? (
                  <span className="crm-status" style={{ color: 'var(--ok)' }}>
                    {hasMic ? '✓ میکروفون' : '— میکروفون'} · {hasCam ? '✓ دوربین' : '— دوربین'}
                  </span>
                ) : null}
                {mediaState === 'denied' ? (
                  <span className="crm-status" style={{ color: 'var(--warn)' }}>دسترسی رد شد یا دستگاهی متصل نیست.</span>
                ) : null}
              </div>
              <h4 className="ps-h">اتاقِ تماس</h4>
              <p style={{ fontSize: 12, color: 'var(--ink-3)', lineHeight: 1.85 }}>
                تماسِ تصویریِ گروه از طریقِ کانالِ چتِ پروژه آغاز می‌شود (سرویسِ الوکام).
                برای شروعِ تماس به نمای چتِ این پروژه بروید و از سربرگ گفتگو دکمهٔ تماس را بزنید.
              </p>
            </>
          ) : null}

          {section === 'lifecycle' ? (
            <>
              <h4 className="ps-h">وضعیتِ کنونی</h4>
              <p style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.85 }}>
                این پروژه <b>{project.status === 'archived' ? 'آرشیو' : 'فعال'}</b> است.
              </p>
              {project.status === 'active' ? (
                <>
                  <h4 className="ps-h">آرشیو پروژه</h4>
                  <p style={{ fontSize: 12, color: 'var(--ink-3)', lineHeight: 1.85, marginBottom: 12 }}>
                    آرشیو پروژه آن را از فهرستِ فعال‌ها جدا می‌کند ولی وظایف و گفتگوها قابلِ
                    مشاهده باقی می‌مانند. آرشیو در هر زمان قابلِ برگشت است.
                  </p>
                  <button type="button" className="btn"
                    style={{ color: 'var(--warn)', borderColor: 'color-mix(in oklch,var(--warn),transparent 60%)' }}
                    onClick={archive}>
                    <Icon name="archive" size={12} />آرشیوِ پروژه
                  </button>
                </>
              ) : null}
            </>
          ) : null}
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy} aria-busy={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
          </button>
        </div>
      </form>
    </div>
  );
}
