import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { faNum, faDueLabel, initials } from '@/lib/format';

interface ProjectHead {
  id: number;
  title: string;
  color: string;
  type: string;
  status: string;
  progress_percent: number;
  members_count?: number;
  tasks_count?: number;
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

  function loadBoard(): void {
    api
      .get<Envelope<BoardData>>(`/projects/${id}/board`)
      .then((r) => setBoard(r.data.data ?? null))
      .catch((e) => setError(apiError(e)));
  }

  useEffect(() => {
    api
      .get<Envelope<ProjectHead>>(`/projects/${id}`)
      .then((r) => setProject(r.data.data ?? null))
      .catch((e) => setError(apiError(e)));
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

  return (
    <div>
      <div className="proj-head">
        <span className="ptag" style={{ background: project.color }} />
        <div className="ph-x">
          <h1>{project.title}</h1>
          <div className="pm">
            {faNum(project.tasks_count ?? 0)} وظیفه · {faNum(project.members_count ?? 0)} عضو ·{' '}
            {project.type === 'advanced' ? 'پیشرفته' : 'ساده'} ·{' '}
            {faNum(Math.round(project.progress_percent))}٪ پیشرفت
            {project.status === 'archived' ? ' · آرشیو' : ''}
          </div>
        </div>
        <div className="seg" style={{ marginInlineStart: 'auto' }}>
          <button className={view === 'board' ? 'on' : ''} onClick={() => setView('board')}>بُرد</button>
          <button className={view === 'gantt' ? 'on' : ''} onClick={() => setView('gantt')}>گانت</button>
        </div>
        <button className="btn" onClick={() => navigate('/projects')}>بازگشت</button>
        {project.status === 'active' ? (
          <button className="btn" onClick={() => void archive()}>
            <Icon name="settings" size={12} />آرشیو پروژه
          </button>
        ) : null}
      </div>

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

interface GanttPhase {
  id: number;
  title: string;
  color: string | null;
  position: number;
  starts_at: string | null;
  ends_at: string | null;
}
interface GanttTask {
  id: number;
  title: string;
  phase_id: number | null;
  starts_at: string | null;
  due_at: string | null;
  state: string;
  progress_percent: number;
}
interface GanttDep {
  id: number;
  predecessor_task_id: number;
  dependent_task_id: number;
  is_valid: boolean;
}
interface GanttData {
  phases: GanttPhase[];
  tasks: GanttTask[];
  dependencies: GanttDep[];
}

const DAY = 86400000;
const ZOOM_PX: Record<string, number> = { day: 26, week: 9, month: 3.2, quarter: 1.3 };
const ZOOM_LABEL: Record<string, string> = { day: 'روزانه', week: 'هفتگی', month: 'ماهانه', quarter: 'فصلی' };

function GanttView({ projectId, projectTitle, flash }: {
  projectId: string;
  projectTitle: string;
  flash: (t: string) => void;
}) {
  const [data, setData] = useState<GanttData | null>(null);
  const [zoom, setZoom] = useState<'day' | 'week' | 'month' | 'quarter'>('week');
  const [phaseTitle, setPhaseTitle] = useState('');
  const [depPre, setDepPre] = useState<number | ''>('');
  const [depDep, setDepDep] = useState<number | ''>('');

  const load = useCallback(() => {
    api
      .get<Envelope<GanttData>>(`/projects/${projectId}/gantt`)
      .then((r) => setData(r.data.data ?? null))
      .catch((e) => flash(apiError(e)));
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

  if (!data) return <div className="gv"><div className="dcard-empty">در حال بارگذاری…</div></div>;

  const stamps = data.tasks
    .flatMap((t) => [t.starts_at, t.due_at])
    .filter((d): d is string => Boolean(d))
    .map((d) => new Date(d).getTime());
  const hasSpan = stamps.length > 0;
  const spanStart = hasSpan ? Math.min(...stamps) - DAY : 0;
  let spanEnd = hasSpan ? Math.max(...stamps) + DAY : 0;
  if (spanEnd <= spanStart) spanEnd = spanStart + DAY * 7;
  const spanDays = Math.ceil((spanEnd - spanStart) / DAY);
  const trackWidth = Math.min(Math.max(spanDays * ZOOM_PX[zoom], 520), 5200);

  function barFor(t: GanttTask): { left: number; width: number } | null {
    let s = t.starts_at ? new Date(t.starts_at).getTime() : null;
    let e = t.due_at ? new Date(t.due_at).getTime() : null;
    if (s === null && e === null) return null;
    if (s === null && e !== null) s = e - DAY;
    if (e === null && s !== null) e = s + DAY;
    const left = ((s as number) - spanStart) / (spanEnd - spanStart) * 100;
    const width = Math.max(((e as number) - (s as number)) / (spanEnd - spanStart) * 100, 0.8);
    return { left, width };
  }

  const ticks = Array.from({ length: 7 }, (_, i) => {
    const t = spanStart + ((spanEnd - spanStart) / 6) * i;
    return { pct: (i / 6) * 100, label: new Date(t).toLocaleDateString('fa-IR', { month: 'short', day: 'numeric' }) };
  });

  const taskName = (id: number): string => data.tasks.find((t) => t.id === id)?.title ?? `#${id}`;
  const groups: { phase: GanttPhase | null; tasks: GanttTask[] }[] = [
    ...data.phases.slice().sort((a, b) => a.position - b.position)
      .map((p) => ({ phase: p, tasks: data.tasks.filter((t) => t.phase_id === p.id) })),
    { phase: null, tasks: data.tasks.filter((t) => t.phase_id === null) },
  ].filter((g) => g.phase !== null || g.tasks.length > 0);

  return (
    <div className="gv">
      <div className="gv-bar">
        <h3>گانتِ {projectTitle}</h3>
        <select
          value={zoom}
          onChange={(e) => setZoom(e.target.value as 'day' | 'week' | 'month' | 'quarter')}
          className="gv-zoom"
        >
          {Object.entries(ZOOM_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
        </select>
      </div>

      {data.tasks.length === 0 ? (
        <div className="dcard-empty">وظیفه‌ای برای نمایش در گانت وجود ندارد.</div>
      ) : (
        <div className="gantt">
          <div className="gantt-scroll" style={{ minWidth: 200 + trackWidth }}>
            <div className="gantt-head">
              <div className="gh-corner">{hasSpan ? `${faNum(spanDays)} روز` : 'بدون بازه'}</div>
              <div className="gantt-ticks">
                {ticks.map((tk, i) => (
                  <div key={i} className="gantt-tick" style={{ insetInlineStart: `${tk.pct}%` }}>{tk.label}</div>
                ))}
              </div>
            </div>
            {groups.map((g) => (
              <div key={g.phase?.id ?? 'free'}>
                <div className="gantt-phase-row">
                  <span className="gp-dot" style={{ background: g.phase?.color || 'var(--ink-3)' }} />
                  {g.phase ? g.phase.title : 'وظایفِ مستقل'}
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-4)' }}>
                    {faNum(g.tasks.length)}
                  </span>
                </div>
                {g.tasks.map((t) => {
                  const bar = barFor(t);
                  const done = t.state === 'completed';
                  return (
                    <div className="gantt-row" key={t.id}>
                      <div className="gantt-name" title={t.title}>{t.title}</div>
                      <div className="gantt-track">
                        {bar ? (
                          <div
                            className={done ? 'gbar done' : 'gbar'}
                            style={{ insetInlineStart: `${bar.left}%`, width: `${bar.width}%` }}
                          >
                            <span className="gbar-fill" style={{ width: `${t.progress_percent}%` }} />
                            <span className="gbar-t">{faNum(t.progress_percent)}٪</span>
                          </div>
                        ) : (
                          <span className="gbar-none">بدون بازهٔ زمانی</span>
                        )}
                      </div>
                    </div>
                  );
                })}
              </div>
            ))}
          </div>
        </div>
      )}

      <form className="gv-add" onSubmit={addPhase}>
        <input value={phaseTitle} onChange={(e) => setPhaseTitle(e.target.value)} placeholder="عنوانِ فازِ جدید…" />
        <button className="btn" type="submit" disabled={!phaseTitle.trim()}>
          <Icon name="plus" size={11} /> افزودنِ فاز
        </button>
      </form>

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
              <button className="cl-x" onClick={() => delDep(d.id)}><Icon name="close" size={12} /></button>
            </div>
          ))
        )}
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
      </div>
    </div>
  );
}
