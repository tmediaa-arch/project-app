import { lazy, Suspense, useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { PlanUpgradeAlert } from '@/components/PlanUpgradeAlert';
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
interface BoardTaskFull extends BoardTask {
  created_at?: string | null;
  updated_at?: string | null;
  weight?: number | null;
  progress_percent?: number;
  labels?: Array<{ id: number; name: string; color: string }>;
  cover_image_url?: string | null;
  checklist_done?: number;
  checklist_total?: number;
  comments_count?: number;
  attachments_count?: number;
  board_column_id?: number;
}
interface BoardColumn {
  id: number;
  title: string;
  is_done_column: boolean;
  progress_percent: number;
  color?: string | null;
  preset_type?: string;
  tasks: BoardTaskFull[];
}

type SortMode = 'created_desc' | 'created_asc' | 'due_desc' | 'due_asc' | 'updated_desc' | 'updated_asc';

const SORT_LABEL: Record<SortMode, string> = {
  created_desc: 'زمان ایجاد ← جدیدتر اول',
  created_asc: 'زمان ایجاد ← قدیمی‌تر اول',
  due_desc: 'زمان وظیفه ← جدیدتر اول',
  due_asc: 'زمان وظیفه ← قدیمی‌تر اول',
  updated_desc: 'زمان آخرین تغییرات ← جدیدتر اول',
  updated_asc: 'زمان آخرین تغییرات ← قدیمی‌تر اول',
};

const COLUMN_COLORS = ['#94a3b8', '#3b82f6', '#16a34a', '#dc2626', '#ea580c', '#7c3aed', '#06b6d4', '#db2777', '#64748b', '#facc15'];

function sortTasks(tasks: BoardTaskFull[], mode: SortMode): BoardTaskFull[] {
  const dir = mode.endsWith('_desc') ? -1 : 1;
  const key: keyof BoardTaskFull =
    mode.startsWith('created') ? 'created_at'
    : mode.startsWith('due') ? 'due_at'
    : 'updated_at';
  return [...tasks].sort((a, b) => {
    const av = a[key] as string | null | undefined;
    const bv = b[key] as string | null | undefined;
    if (!av && !bv) return 0;
    if (!av) return 1;
    if (!bv) return -1;
    return dir * (new Date(av).getTime() - new Date(bv).getTime());
  });
}
interface BoardData {
  board_id: number;
  progress_percent: number;
  columns: BoardColumn[];
}

type ProjectView = 'board' | 'gantt' | 'calendar' | 'chat' | 'meetings';

export function ProjectBoardPage() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();
  const [project, setProject] = useState<ProjectHead | null>(null);
  const [board, setBoard] = useState<BoardData | null>(null);
  const [view, setView] = useState<ProjectView>('board');
  const [error, setError] = useState('');
  const [newColumn, setNewColumn] = useState('');
  const [newColumnColor, setNewColumnColor] = useState(COLUMN_COLORS[1]);
  const [toast, setToast] = useState('');
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [addTaskFor, setAddTaskFor] = useState<number | null>(null);
  const [sortMode, setSortMode] = useState<SortMode>('created_desc');
  const [sortOpen, setSortOpen] = useState(false);
  const [editingCol, setEditingCol] = useState<BoardColumn | null>(null);
  const [colMenuFor, setColMenuFor] = useState<number | null>(null);
  const [templatesOpen, setTemplatesOpen] = useState(false);
  const [openTaskId, setOpenTaskId] = useState<number | null>(null);
  const [dragTaskId, setDragTaskId] = useState<number | null>(null);
  const [dragOverCol, setDragOverCol] = useState<number | null>(null);
  const [boardSearch, setBoardSearch] = useState('');
  const [memberFilter, setMemberFilter] = useState<number | null>(null);
  const [density, setDensity] = useState<'rich' | 'compact'>('rich');
  const [membersOpen, setMembersOpen] = useState(false);
  // شناسهٔ وظیفه‌ای که در حالِ ذخیرهٔ جابه‌جایی است — برای overlay لودینگ روی کارت.
  const [savingTaskId, setSavingTaskId] = useState<number | null>(null);

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  async function moveTask(taskId: number, targetColumnId: number): Promise<void> {
    // مرحلهٔ ۱ — به‌روزرسانیِ خوش‌بینانه: کارت بلافاصله به ستونِ مقصد می‌رود.
    const prevBoard = board;
    setBoard((b) => {
      if (!b) return b;
      const cols = b.columns.map((c) => ({ ...c, tasks: [...c.tasks] }));
      let moved: typeof cols[number]['tasks'][number] | null = null;
      for (const c of cols) {
        const idx = c.tasks.findIndex((t) => t.id === taskId);
        if (idx >= 0) { moved = c.tasks.splice(idx, 1)[0]; break; }
      }
      if (!moved) return b;
      const dest = cols.find((c) => c.id === targetColumnId);
      if (dest) {
        moved.board_column_id = targetColumnId;
        dest.tasks.unshift(moved);
      }
      return { ...b, columns: cols };
    });
    setSavingTaskId(taskId);
    try {
      await api.put(`/tasks/${taskId}`, { board_column_id: targetColumnId });
      loadBoard();
    } catch (e) {
      setBoard(prevBoard);
      flash(apiError(e));
    } finally {
      setSavingTaskId(null);
    }
  }

  async function deleteColumn(col: BoardColumn): Promise<void> {
    if (col.tasks.length > 0) { flash('ابتدا کارت‌های ستون را خالی یا منتقل کنید.'); return; }
    if (!window.confirm(`ستون «${col.title}» حذف شود؟`)) return;
    try {
      await api.delete(`/projects/${id}/board/columns/${col.id}`);
      loadBoard();
    } catch (e) { flash(apiError(e)); }
  }

  async function saveColumn(col: BoardColumn, patch: { title?: string; color?: string | null; is_done_column?: boolean }): Promise<void> {
    try {
      await api.put(`/projects/${id}/board/columns/${col.id}`, patch);
      loadBoard();
      flash('ستون به‌روزرسانی شد.');
    } catch (e) { flash(apiError(e)); }
  }

  async function addFromTemplate(template: 'kanban' | 'weekday' | 'team_member' | 'org_unit'): Promise<void> {
    try {
      await api.post(`/projects/${id}/board/columns/from-template`, { template });
      setTemplatesOpen(false);
      loadBoard();
      flash('قالبِ ستون‌ها افزوده شد.');
    } catch (e) { flash(apiError(e)); }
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
      await api.post(`/projects/${id}/board/columns`, { title: newColumn, color: newColumnColor });
      setNewColumn('');
      setNewColumnColor(COLUMN_COLORS[1]);
      loadBoard();
    } catch (err) {
      flash(apiError(err));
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
        <button className="btn" onClick={() => setMembersOpen(true)} style={{ marginInlineStart: 'auto' }} title="اعضای پروژه">
          <Icon name="user" size={12} /> اعضا
          {project.members_count ? <span style={{ marginInlineStart: 4, fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>{faNum(project.members_count)}</span> : null}
        </button>
        <div className="seg">
          <button className={view === 'board' ? 'on' : ''} onClick={() => setView('board')}>بُرد</button>
          <button className={view === 'gantt' ? 'on' : ''} onClick={() => setView('gantt')}>گانت</button>
          <button className={view === 'calendar' ? 'on' : ''} onClick={() => setView('calendar')}>تقویم</button>
          <button className={view === 'chat' ? 'on' : ''} onClick={() => setView('chat')}>گفتگو</button>
          <button className={view === 'meetings' ? 'on' : ''} onClick={() => setView('meetings')}>صورت‌جلسه</button>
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
        <GanttView projectId={String(id)} projectTitle={project.title} flash={flash} />
      ) : view === 'calendar' ? (
        <ProjectCalendarView projectId={Number(id)} />
      ) : view === 'chat' ? (
        <ProjectChatView projectId={Number(id)} flash={flash} />
      ) : view === 'meetings' ? (
        <ProjectMeetingsView projectId={Number(id)} flash={flash} />
      ) : (
      <div className="board-wrap">
        <div className="board-toolbar" style={{
          display: 'flex', gap: 8, alignItems: 'center', flexWrap: 'wrap', marginBottom: 12,
          padding: '8px 12px', background: 'var(--paper)', border: '1px solid var(--rule)',
        }}>
          <div style={{ position: 'relative', minWidth: 200 }}>
            <input value={boardSearch} onChange={(e) => setBoardSearch(e.target.value)}
              placeholder="جستجوی کارت…"
              style={{
                width: '100%', border: '1px solid var(--rule)', background: 'var(--paper-2)',
                padding: '6px 26px 6px 10px', fontSize: 12, outline: 'none', fontFamily: 'var(--sans)',
              }} />
            <span style={{ position: 'absolute', insetInlineStart: 9, top: '50%', transform: 'translateY(-50%)', color: 'var(--ink-3)' }}>
              <Icon name="search" size={11} />
            </span>
          </div>
          <div style={{ width: 1, height: 22, background: 'var(--rule)' }} />
          <div style={{ display: 'flex', gap: -4 }} title="فیلتر بر اساس عضو">
            {Array.from(new Map(board.columns.flatMap((c) => c.tasks.flatMap((t) => (t.assignees ?? []).map((a) => [a.id, a] as const)))).values())
              .slice(0, 6)
              .map((a, i) => (
                <button
                  key={a.id}
                  onClick={() => setMemberFilter((curr) => curr === a.id ? null : a.id)}
                  title={a.full_name}
                  style={{
                    width: 26, height: 26, borderRadius: '50%',
                    background: memberFilter === a.id ? 'var(--accent)' : 'var(--paper-2)',
                    color: memberFilter === a.id ? '#fff' : 'var(--ink-2)',
                    border: '1px solid var(--rule)',
                    marginInlineStart: i > 0 ? -8 : 0,
                    cursor: 'pointer', fontSize: 9, fontWeight: 600,
                    transition: 'all 160ms ease',
                    display: 'inline-grid', placeItems: 'center',
                  }}>
                  {initials(a.full_name)}
                </button>
              ))}
            {memberFilter !== null ? (
              <button onClick={() => setMemberFilter(null)} title="پاک کردنِ فیلتر"
                style={{
                  marginInlineStart: 4, padding: '2px 6px', fontSize: 10,
                  background: 'transparent', border: 'none', color: 'var(--warn)', cursor: 'pointer',
                }}>
                <Icon name="close" size={10} /> پاک
              </button>
            ) : null}
          </div>
          <div style={{ width: 1, height: 22, background: 'var(--rule)' }} />
          <span style={{ fontSize: 11, color: 'var(--ink-3)' }}>
            {faNum(board.columns.length)} ستون · {faNum(board.columns.reduce((s, c) => s + c.tasks.length, 0))} کارت
          </span>
          <div style={{ flex: 1 }} />
          <button className="btn" onClick={() => setDensity((d) => d === 'rich' ? 'compact' : 'rich')}
            title={density === 'rich' ? 'کارتِ فشرده' : 'کارتِ غنی'}>
            <Icon name={density === 'rich' ? 'menu' : 'dashboard'} size={11} />
            کارت <b style={{ marginInlineStart: 4 }}>{density === 'rich' ? 'غنی' : 'فشرده'}</b>
          </button>
          <button className="btn" onClick={() => setTemplatesOpen(true)}>
            <Icon name="plus" size={12} /> اضافه کردنِ لیست‌ها به بُرد
          </button>
          <div style={{ position: 'relative' }}>
            <button className="btn" onClick={() => setSortOpen((v) => !v)}>
              <Icon name="forward" size={12} /> مرتب‌سازی: <b style={{ marginInlineStart: 4 }}>{SORT_LABEL[sortMode].split(' ← ')[0]}</b>
            </button>
            {sortOpen ? (
              <div style={{
                position: 'absolute', insetInlineEnd: 0, top: '100%', marginTop: 4, zIndex: 20,
                background: 'var(--paper)', border: '1px solid var(--ink)',
                boxShadow: '0 10px 28px rgba(0,0,0,.10)', minWidth: 260,
              }}>
                {(Object.keys(SORT_LABEL) as SortMode[]).map((k) => (
                  <button key={k} onClick={() => { setSortMode(k); setSortOpen(false); }}
                    style={{
                      width: '100%', padding: '8px 11px', textAlign: 'start', fontSize: 12,
                      background: sortMode === k ? 'var(--accent-soft)' : 'transparent',
                      border: 'none', borderBottom: '1px solid var(--rule-soft)', cursor: 'pointer',
                      color: 'var(--ink)', fontFamily: 'var(--sans)',
                    }}>
                    {SORT_LABEL[k]}
                  </button>
                ))}
              </div>
            ) : null}
          </div>
        </div>

        <div className="board">
          {board.columns.map((col) => {
            const filtered = col.tasks.filter((t) => {
              if (boardSearch.trim()) {
                const q = boardSearch.toLowerCase().trim();
                if (!t.title.toLowerCase().includes(q)) return false;
              }
              if (memberFilter !== null) {
                if (!(t.assignees ?? []).some((a) => a.id === memberFilter)) return false;
              }
              return true;
            });
            const sorted = sortTasks(filtered, sortMode);
            const colColor = col.color || (col.is_done_column ? '#16a34a' : '#3b82f6');
            return (
            <div
              className={dragOverCol === col.id ? 'bcol drag-over' : 'bcol'}
              key={col.id}
              onDragOver={(e) => { e.preventDefault(); setDragOverCol(col.id); }}
              onDragLeave={() => setDragOverCol((curr) => curr === col.id ? null : curr)}
              onDrop={(e) => {
                e.preventDefault();
                setDragOverCol(null);
                if (dragTaskId !== null) {
                  void moveTask(dragTaskId, col.id);
                  setDragTaskId(null);
                }
              }}
              style={dragOverCol === col.id ? { background: 'color-mix(in oklab, var(--accent) 8%, transparent)' } : undefined}
            >
              <div className="bcol-h" style={{ borderTop: `3px solid ${colColor}` }}>
                <span className="bdot" style={{ background: colColor }} />
                <span className="bt">{col.title}</span>
                <span className="bc">{faNum(col.tasks.length)}</span>
                <div style={{ position: 'relative', marginInlineStart: 'auto' }}>
                  <button
                    className="m-icon-btn"
                    onClick={() => setColMenuFor((v) => v === col.id ? null : col.id)}
                    style={{ width: 22, height: 22, padding: 0 }}
                    aria-label="منو"
                  >
                    <Icon name="more" size={12} />
                  </button>
                  {colMenuFor === col.id ? (
                    <div style={{
                      position: 'absolute', insetInlineEnd: 0, top: '100%', marginTop: 4,
                      background: 'var(--paper)', border: '1px solid var(--ink)',
                      boxShadow: '0 10px 24px rgba(0,0,0,.08)', minWidth: 170, zIndex: 20,
                    }}>
                      <button onClick={() => { setColMenuFor(null); setEditingCol(col); }}
                        style={{ width: '100%', padding: '8px 11px', textAlign: 'start', fontSize: 12, background: 'transparent', border: 'none', borderBottom: '1px solid var(--rule-soft)', cursor: 'pointer', color: 'var(--ink)', fontFamily: 'var(--sans)', display: 'flex', alignItems: 'center', gap: 6 }}>
                        <Icon name="edit" size={11} /> ویرایش
                      </button>
                      <button onClick={() => { setColMenuFor(null); void saveColumn(col, { is_done_column: !col.is_done_column }); }}
                        style={{ width: '100%', padding: '8px 11px', textAlign: 'start', fontSize: 12, background: 'transparent', border: 'none', borderBottom: '1px solid var(--rule-soft)', cursor: 'pointer', color: 'var(--ink)', fontFamily: 'var(--sans)', display: 'flex', alignItems: 'center', gap: 6 }}>
                        <Icon name="check" size={11} /> {col.is_done_column ? 'برداشتن نشانِ تکمیل' : 'علامتِ ستونِ تکمیل'}
                      </button>
                      <button onClick={() => { setColMenuFor(null); void deleteColumn(col); }}
                        style={{ width: '100%', padding: '8px 11px', textAlign: 'start', fontSize: 12, background: 'transparent', border: 'none', cursor: 'pointer', color: 'var(--warn)', fontFamily: 'var(--sans)', display: 'flex', alignItems: 'center', gap: 6 }}>
                        <Icon name="trash" size={11} /> حذف
                      </button>
                    </div>
                  ) : null}
                </div>
              </div>
              <div className="bcol-body">
                {sorted.length === 0 ? (
                  <div className="bcol-empty">وظیفه‌ای نیست</div>
                ) : (
                  sorted.map((t) => (
                    <RichKanbanCard
                      key={t.id}
                      task={t}
                      compact={density === 'compact'}
                      isDragging={dragTaskId === t.id}
                      isSaving={savingTaskId === t.id}
                      onClick={() => setOpenTaskId(t.id)}
                      onDragStart={() => setDragTaskId(t.id)}
                      onDragEnd={() => { setDragTaskId(null); setDragOverCol(null); }}
                    />
                  ))
                )}
                <button
                  type="button"
                  className="bcol-add-task anim-press"
                  onClick={() => setAddTaskFor(col.id)}
                  style={{
                    width: '100%', padding: '8px 10px', fontSize: 11.5,
                    background: 'transparent', border: '1px dashed var(--rule)',
                    color: 'var(--ink-3)', cursor: 'pointer', textAlign: 'start',
                    display: 'flex', alignItems: 'center', gap: 6, marginTop: 6,
                  }}>
                  <Icon name="plus" size={12} /> افزودنِ وظیفه
                </button>
              </div>
            </div>
          );
          })}
          <form className="bcol bcol-add" onSubmit={addColumn}>
            <div className="bcol-h"><span className="bt">ستون جدید</span></div>
            <div className="bcol-body">
              <input
                value={newColumn}
                onChange={(e) => setNewColumn(e.target.value)}
                placeholder="عنوان ستون…"
              />
              <div style={{ display: 'flex', gap: 4, flexWrap: 'wrap', margin: '8px 0' }}>
                {COLUMN_COLORS.map((c) => (
                  <button type="button" key={c} onClick={() => setNewColumnColor(c)}
                    style={{
                      width: 22, height: 22, background: c, border: 'none', cursor: 'pointer',
                      outline: newColumnColor === c ? '2px solid var(--ink)' : 'none', outlineOffset: 1,
                      borderRadius: 3,
                    }} aria-label={c} />
                ))}
              </div>
              <button className="btn primary" type="submit" disabled={!newColumn.trim()}>
                <Icon name="plus" size={12} />افزودن ستون
              </button>
            </div>
          </form>
        </div>
      </div>
      )}

      {templatesOpen ? (
        <ColumnTemplatesModal onClose={() => setTemplatesOpen(false)} onPick={(t) => void addFromTemplate(t)} />
      ) : null}
      {membersOpen ? (
        <ProjectMembersModal projectId={Number(id)} onClose={() => { setMembersOpen(false); refreshProject(); }} flash={flash} />
      ) : null}
      {addTaskFor !== null ? (
        <RichTaskFormModal
          projectId={Number(id)}
          columnId={addTaskFor}
          onClose={() => setAddTaskFor(null)}
          onCreated={() => { setAddTaskFor(null); loadBoard(); flash('وظیفه افزوده شد.'); }}
        />
      ) : null}
      {editingCol ? (
        <EditColumnModal column={editingCol} onClose={() => setEditingCol(null)} onSave={(patch) => { void saveColumn(editingCol, patch); setEditingCol(null); }} />
      ) : null}
      {openTaskId !== null ? (
        <TaskDetailModal taskId={openTaskId} onClose={() => setOpenTaskId(null)} onChanged={loadBoard} flash={flash} />
      ) : null}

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
  const [phaseTitle, setPhaseTitle] = useState('');
  const [depPre, setDepPre] = useState<number | ''>('');
  const [depDep, setDepDep] = useState<number | ''>('');
  const [zoom, setZoom] = useState<ZoomLevel>('week');
  // فازی که modal تخصیصِ وظیفه برای آن باز است.
  const [pickerPhaseId, setPickerPhaseId] = useState<number | null>(null);
  // وظیفه‌ای که از کلیکِ روی نوارِ گانت در درآر باز شده.
  const [chartTaskId, setChartTaskId] = useState<number | null>(null);
  // درگ-ریوردرِ فازها — id فازِ در حالِ کشیدن و فاز روی هاور.
  const [draggingPhaseId, setDraggingPhaseId] = useState<number | null>(null);
  const [overPhaseId, setOverPhaseId] = useState<number | null>(null);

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

  async function deletePhase(phaseId: number): Promise<void> {
    if (!window.confirm('این فاز حذف شود؟ وظیفه‌های آن از گانت برداشته می‌شوند.')) return;
    try {
      await api.delete(`/projects/${projectId}/gantt/phases/${phaseId}`);
      load();
      flash('فاز حذف شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function reorderPhases(orderedIds: number[]): Promise<void> {
    try {
      await api.post(`/projects/${projectId}/gantt/phases/reorder`, { phase_ids: orderedIds });
      load();
    } catch (err) { flash(apiError(err)); }
  }

  async function setTaskPhase(taskId: number, phaseId: number | null): Promise<void> {
    try {
      await api.put(`/projects/${projectId}/gantt/tasks/${taskId}`, { phase_id: phaseId });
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

  function onPhaseDrop(targetPhaseId: number): void {
    if (draggingPhaseId === null || draggingPhaseId === targetPhaseId) return;
    const ids = phases.map((p) => p.id);
    const from = ids.indexOf(draggingPhaseId);
    const to = ids.indexOf(targetPhaseId);
    if (from < 0 || to < 0) return;
    ids.splice(from, 1);
    ids.splice(to, 0, draggingPhaseId);
    void reorderPhases(ids);
    setDraggingPhaseId(null);
    setOverPhaseId(null);
  }

  return (
    <div className="gv">
      <div className="gv-bar">
        <h3>گانتِ {projectTitle}</h3>
        {editable ? null : <span className="gv-ro">فقط‌خواندنی</span>}
        <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
          نوارِ وظیفه را به چپ/راست بکشید تا بازه عوض شود.
        </span>
        <div style={{ marginInlineStart: 'auto', display: 'inline-flex', gap: 6, alignItems: 'center' }}>
          <span style={{ fontSize: 11, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>مقیاسِ زمان:</span>
          <select value={zoom} onChange={(e) => setZoom(e.target.value as ZoomLevel)} className="gv-zoom">
            {Object.entries(ZOOM_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
          </select>
        </div>
      </div>

      <div className="gv-grid">
        <aside className="gv-phases">
          <h4>فازهای پروژه</h4>
          {phases.length === 0 ? (
            <div style={{ fontSize: 11.5, color: 'var(--ink-3)' }}>فازی تعریف نشده.</div>
          ) : phases.map((p) => {
            const count = data.tasks.filter((t) => t.phase_id === p.id).length;
            const isOver = overPhaseId === p.id && draggingPhaseId !== null && draggingPhaseId !== p.id;
            return (
              <div key={p.id}
                draggable={editable}
                onDragStart={() => setDraggingPhaseId(p.id)}
                onDragEnd={() => { setDraggingPhaseId(null); setOverPhaseId(null); }}
                onDragOver={(e) => { e.preventDefault(); setOverPhaseId(p.id); }}
                onDragLeave={() => setOverPhaseId((c) => c === p.id ? null : c)}
                onDrop={() => onPhaseDrop(p.id)}
                className="gv-phase-item"
                style={{
                  opacity: draggingPhaseId === p.id ? 0.4 : 1,
                  borderTop: isOver ? '2px solid var(--accent)' : undefined,
                  cursor: editable ? 'grab' : 'default',
                }}>
                <span className="dot" style={{ background: p.color || 'var(--ink-3)' }} />
                <span style={{ flex: 1, cursor: editable ? 'pointer' : 'default' }}
                  onClick={() => editable && setPickerPhaseId(p.id)}
                  title={editable ? 'برای افزودنِ وظیفه کلیک کنید' : ''}>
                  {p.title}
                </span>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-4)' }}>
                  {faNum(count)}
                </span>
                {editable ? (
                  <>
                    <button className="btn-sm" title="افزودنِ وظیفه" onClick={() => setPickerPhaseId(p.id)}>
                      <Icon name="plus" size={10} />
                    </button>
                    <button className="btn-sm" title="حذفِ فاز" onClick={() => void deletePhase(p.id)}>
                      <Icon name="trash" size={10} />
                    </button>
                  </>
                ) : null}
              </div>
            );
          })}
          {editable ? (
            <form className="gv-phase-form" onSubmit={addPhase}>
              <input value={phaseTitle} onChange={(e) => setPhaseTitle(e.target.value)} placeholder="عنوانِ فازِ جدید…" />
              <button className="btn btn-sm" type="submit" disabled={!phaseTitle.trim()}>
                <Icon name="plus" size={11} /> افزودنِ فاز
              </button>
            </form>
          ) : null}
        </aside>

        <div style={{ minWidth: 0 }}>
          <Suspense fallback={<SkeletonRows count={5} height={36} />}>
            <GanttChart
              data={data}
              editable={editable}
              zoom={zoom}
              onReschedule={reschedule}
              onTaskClick={(taskId) => setChartTaskId(taskId)}
            />
          </Suspense>
        </div>
      </div>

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

      {pickerPhaseId !== null ? (
        <PhaseTaskPickerModal
          tasks={data.tasks}
          phase={phases.find((p) => p.id === pickerPhaseId)!}
          onClose={() => setPickerPhaseId(null)}
          onToggle={(taskId, on) => setTaskPhase(taskId, on ? pickerPhaseId : null)}
          onOpenTask={(taskId) => { setPickerPhaseId(null); setChartTaskId(taskId); }}
        />
      ) : null}

      {chartTaskId !== null ? (
        <TaskDetailModal
          taskId={chartTaskId}
          onClose={() => setChartTaskId(null)}
          onChanged={load}
          flash={flash}
        />
      ) : null}
    </div>
  );
}

/** modal فهرستِ وظیفه‌های پروژه برای تخصیص به یک فاز. */
function PhaseTaskPickerModal({ tasks, phase, onClose, onToggle, onOpenTask }: {
  tasks: GanttTaskRow[];
  phase: { id: number; title: string; color: string | null };
  onClose: () => void;
  onToggle: (taskId: number, on: boolean) => void;
  onOpenTask: (taskId: number) => void;
}) {
  const [query, setQuery] = useState('');
  const filtered = tasks.filter((t) => t.title.toLowerCase().includes(query.toLowerCase()));
  const assigned = filtered.filter((t) => t.phase_id === phase.id);
  const others = filtered.filter((t) => t.phase_id !== phase.id);

  return (
    <div className="mov" onClick={onClose}>
      <div className="mbox" onClick={(e) => e.stopPropagation()} style={{ maxWidth: 560, maxHeight: '85dvh', display: 'flex', flexDirection: 'column' }}>
        <div className="mbox-h">
          <span style={{ width: 10, height: 10, background: phase.color || 'var(--ink-3)', display: 'inline-block', marginInlineEnd: 8 }} />
          <h3 style={{ flex: 1 }}>وظیفه‌های فاز «{phase.title}»</h3>
          <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
            {faNum(assigned.length)} از {faNum(tasks.length)}
          </span>
        </div>
        <div style={{ padding: '8px 14px', borderBottom: '1px solid var(--rule-soft)' }}>
          <input value={query} onChange={(e) => setQuery(e.target.value)}
            placeholder="جستجو در عناوین…"
            style={{ width: '100%', border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '7px 10px', fontSize: 12.5, outline: 'none' }} />
        </div>
        <div className="mbox-b" style={{ overflowY: 'auto' }}>
          {assigned.length > 0 ? (
            <>
              <div className="ps-h">روی این فاز</div>
              {assigned.map((t) => (
                <PickerRow key={t.id} task={t} checked
                  onToggle={() => onToggle(t.id, false)}
                  onOpen={() => onOpenTask(t.id)} />
              ))}
            </>
          ) : null}
          {others.length > 0 ? (
            <>
              <div className="ps-h">سایرِ وظیفه‌های پروژه</div>
              {others.map((t) => (
                <PickerRow key={t.id} task={t}
                  checked={false}
                  onToggle={() => onToggle(t.id, true)}
                  onOpen={() => onOpenTask(t.id)} />
              ))}
            </>
          ) : null}
          {filtered.length === 0 ? (
            <div className="dcard-empty">وظیفه‌ای یافت نشد.</div>
          ) : null}
        </div>
        <div className="mbox-f">
          <button className="btn" onClick={onClose}>بستن</button>
        </div>
      </div>
    </div>
  );
}

interface GanttTaskRow {
  id: number;
  title: string;
  phase_id: number | null;
  state: string;
  due_at: string | null;
  progress_percent: number;
}

function PickerRow({ task, checked, onToggle, onOpen }: {
  task: GanttTaskRow;
  checked: boolean;
  onToggle: () => void;
  onOpen: () => void;
}) {
  return (
    <div style={{
      display: 'flex', alignItems: 'center', gap: 10, padding: '8px 4px',
      borderBottom: '1px solid var(--rule-soft)',
    }}>
      <label style={{ display: 'inline-flex', alignItems: 'center', cursor: 'pointer' }}>
        <input type="checkbox" checked={checked} onChange={onToggle} />
      </label>
      <div style={{ flex: 1, minWidth: 0, cursor: 'pointer' }} onClick={onOpen}>
        <div style={{ fontSize: 13, fontWeight: 500, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
          {task.title}
        </div>
        <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 2 }}>
          {task.state}
          {task.due_at ? ` · سررسید ${task.due_at.slice(0, 10)}` : ''}
          {` · ${faNum(Math.round(task.progress_percent))}٪`}
        </div>
      </div>
      <button className="btn-sm" onClick={onOpen} title="بازکردنِ جزئیات">
        <Icon name="external" size={11} />
      </button>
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

/* ───────── Column templates modal ───────── */

function ColumnTemplatesModal({ onClose, onPick }: {
  onClose: () => void;
  onPick: (template: 'kanban' | 'weekday' | 'team_member' | 'org_unit') => void;
}) {
  const templates: { key: 'kanban' | 'weekday' | 'team_member' | 'org_unit'; title: string; desc: string; preview: string[] }[] = [
    { key: 'kanban', title: 'کانبان', desc: 'برای انجام، در حال انجام، تکمیل و …', preview: ['برای انجام', 'در حال انجام', 'انجام شده', 'انجام نشده', 'لغو شده'] },
    { key: 'org_unit', title: 'واحدهای سازمانی', desc: 'گروه‌بندی بر اساسِ واحد', preview: ['واحد فروش', 'واحد مالی', 'واحد بازاریابی'] },
    { key: 'team_member', title: 'اعضای تیم', desc: 'هر عضو یک ستون', preview: ['از اعضای پروژه ساخته می‌شود'] },
    { key: 'weekday', title: 'روزهای هفته', desc: 'شنبه تا جمعه', preview: ['شنبه', 'یکشنبه', '…', 'جمعه'] },
  ];

  return (
    <div className="mov" onClick={onClose}>
      <div className="mbox" onClick={(e) => e.stopPropagation()} style={{ maxWidth: 580 }}>
        <div className="mbox-h"><h3>قالب‌های آمادهٔ ستون</h3></div>
        <div className="mbox-b">
          <div style={{ fontSize: 12, color: 'var(--ink-3)', marginBottom: 14 }}>
            یکی از قالب‌های زیر را انتخاب کن تا چند ستونِ آماده به بُرد افزوده شود.
          </div>
          <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 10 }}>
            {templates.map((t) => (
              <button key={t.key} onClick={() => onPick(t.key)}
                style={{
                  padding: 14, border: '1px solid var(--rule)', background: 'var(--paper-2)',
                  cursor: 'pointer', textAlign: 'start', display: 'flex', flexDirection: 'column', gap: 6,
                  transition: 'all 180ms ease',
                }}
                onMouseOver={(e) => { e.currentTarget.style.borderColor = 'var(--ink)'; e.currentTarget.style.background = 'var(--paper)'; }}
                onMouseOut={(e) => { e.currentTarget.style.borderColor = 'var(--rule)'; e.currentTarget.style.background = 'var(--paper-2)'; }}
              >
                <div style={{ fontWeight: 600, fontSize: 13 }}>{t.title}</div>
                <div style={{ fontSize: 11, color: 'var(--ink-3)' }}>{t.desc}</div>
                <div style={{ display: 'flex', gap: 4, flexWrap: 'wrap', marginTop: 4 }}>
                  {t.preview.map((p, i) => (
                    <span key={i} style={{
                      fontSize: 10, padding: '2px 7px', background: 'var(--paper)',
                      border: '1px solid var(--rule)', fontFamily: 'var(--sans)',
                    }}>{p}</span>
                  ))}
                </div>
              </button>
            ))}
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
        </div>
      </div>
    </div>
  );
}

/* ───────── Edit column modal ───────── */

function EditColumnModal({ column, onClose, onSave }: {
  column: BoardColumn;
  onClose: () => void;
  onSave: (patch: { title: string; color: string }) => void;
}) {
  const [title, setTitle] = useState(column.title);
  const [color, setColor] = useState(column.color || COLUMN_COLORS[1]);

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} style={{ maxWidth: 420 }}
        onSubmit={(e) => { e.preventDefault(); onSave({ title: title.trim(), color }); }}>
        <div className="mbox-h"><h3>ویرایشِ ستون</h3></div>
        <div className="mbox-b">
          <div className="fld">
            <label>عنوان</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} autoFocus required />
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>رنگ</label>
            <div style={{ display: 'flex', gap: 6, flexWrap: 'wrap' }}>
              {COLUMN_COLORS.map((c) => (
                <button type="button" key={c} onClick={() => setColor(c)}
                  style={{
                    width: 28, height: 28, background: c, border: 'none', cursor: 'pointer',
                    outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2, borderRadius: 3,
                  }} aria-label={c} />
              ))}
            </div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={!title.trim()}>ذخیره</button>
        </div>
      </form>
    </div>
  );
}

/* ───────── Task detail modal (called from kanban click) ───────── */

interface TaskDetailData {
  id: number;
  title: string;
  description: string | null;
  state: string;
  due_at: string | null;
  weight?: number | null;
  progress_percent: number;
  assignees?: Array<{ id: number; full_name: string; role?: string }>;
  project?: { id: number; title: string } | null;
  creator?: { id: number; full_name: string } | null;
  created_at?: string | null;
  updated_at?: string | null;
}

function TaskDetailModal({ taskId, onClose, onChanged, flash }: {
  taskId: number;
  onClose: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [data, setData] = useState<TaskDetailData | null>(null);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<TaskDetailData>>(`/tasks/${taskId}`)
      .then((r) => setData(r.data.data ?? null))
      .catch((e) => flash(apiError(e)));
  }, [taskId, flash]);

  async function complete(): Promise<void> {
    setBusy(true);
    try {
      await api.post(`/tasks/${taskId}/complete`);
      flash('وظیفه تکمیل شد.');
      onChanged();
      onClose();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function reopen(): Promise<void> {
    setBusy(true);
    try {
      await api.post(`/tasks/${taskId}/reopen`);
      flash('وظیفه بازگشایی شد.');
      onChanged();
      onClose();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function remove(): Promise<void> {
    if (!window.confirm('این وظیفه حذف شود؟')) return;
    setBusy(true);
    try {
      await api.delete(`/tasks/${taskId}`);
      flash('وظیفه حذف شد.');
      onChanged();
      onClose();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="drawer-scrim" onClick={onClose} />
      <aside className="drawer anim-drawer-left" style={{ width: 460, display: 'flex', flexDirection: 'column' }}>
        <div className="drawer-h">
          <div style={{ flex: 1, minWidth: 0 }}>
            <h3 style={{ fontSize: 14.5, fontWeight: 600, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
              {data?.title ?? 'در حالِ بارگذاری…'}
            </h3>
            <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', marginTop: 2 }}>
              #{faNum(taskId)}
            </div>
          </div>
          <button className="drawer-x" onClick={onClose} aria-label="بستن">
            <Icon name="close" size={14} />
          </button>
        </div>
        <div className="drawer-body" style={{ padding: 16 }}>
          {data === null ? (
            <SkeletonRows count={4} height={32} />
          ) : (
            <>
              {data.description ? (
                <div className="fld">
                  <label>توضیحات</label>
                  <div style={{ fontSize: 13, lineHeight: 1.85, color: 'var(--ink-2)' }} dangerouslySetInnerHTML={{ __html: data.description }} />
                </div>
              ) : null}
              <div className="fld">
                <label>وضعیت</label>
                <span style={{ display: 'inline-block', padding: '4px 10px', background: 'var(--paper-2)', border: '1px solid var(--rule)', fontSize: 12, fontFamily: 'var(--mono)' }}>
                  {data.state}
                </span>
              </div>
              {data.due_at ? (
                <div className="fld">
                  <label>سررسید</label>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 12, color: 'var(--ink-2)' }}>{faDueLabel(data.due_at)}</span>
                </div>
              ) : null}
              {(data.assignees ?? []).length > 0 ? (
                <div className="fld">
                  <label>انجام‌دهندگان</label>
                  <div style={{ display: 'flex', gap: 6, flexWrap: 'wrap' }}>
                    {(data.assignees ?? []).map((a) => (
                      <span key={a.id} style={{ display: 'inline-flex', alignItems: 'center', gap: 5, padding: '4px 10px', background: 'var(--paper-2)', border: '1px solid var(--rule)', fontSize: 12 }}>
                        <span style={{ width: 22, height: 22, borderRadius: '50%', background: 'var(--accent)', color: '#fff', display: 'inline-grid', placeItems: 'center', fontSize: 9, fontWeight: 600 }}>{initials(a.full_name)}</span>
                        {a.full_name}
                      </span>
                    ))}
                  </div>
                </div>
              ) : null}
              <div className="fld" style={{ marginBottom: 0 }}>
                <label>پیشرفت</label>
                <div style={{ height: 8, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                  <div style={{ position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${data.progress_percent}%`, background: 'var(--accent)' }} />
                </div>
                <div style={{ marginTop: 4, fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)' }}>{faNum(Math.round(data.progress_percent))}٪</div>
              </div>
            </>
          )}
        </div>
        <div style={{ display: 'flex', gap: 7, padding: 12, borderTop: '1px solid var(--rule)', background: 'var(--paper-2)' }}>
          {data?.state === 'completed' ? (
            <button className="btn" disabled={busy} aria-busy={busy} onClick={() => void reopen()}>
              <Icon name="restore" size={12} /> بازگشایی
            </button>
          ) : (
            <button className="btn primary" disabled={busy || data === null} aria-busy={busy} onClick={() => void complete()}>
              <Icon name="check" size={12} /> تکمیل
            </button>
          )}
          <button className="btn danger" disabled={busy} aria-busy={busy} onClick={() => void remove()}>
            <Icon name="trash" size={12} /> حذف
          </button>
          <button type="button" className="btn" onClick={onClose} style={{ marginInlineStart: 'auto' }}>بستن</button>
        </div>
      </aside>
    </>
  );
}

/* ───────── Project tab views (Calendar / Chat / Meetings) ───────── */

interface ProjectCalendarItem {
  id: number;
  title: string;
  state: string;
  due_at: string | null;
  start_at?: string | null;
}

function ProjectCalendarView({ projectId }: { projectId: number }) {
  const [items, setItems] = useState<ProjectCalendarItem[] | null>(null);
  const [cursor, setCursor] = useState<{ year: number; month: number }>(() => {
    const d = new Date();
    return { year: d.getFullYear(), month: d.getMonth() };
  });
  const [hoverDay, setHoverDay] = useState<string | null>(null);
  const [quickAddDate, setQuickAddDate] = useState<string | null>(null);

  function reload(): void {
    api.get<Envelope<ProjectCalendarItem[]>>(`/projects/${projectId}/tasks`, { params: { with_dates: 1 } })
      .then((r) => setItems(r.data.data ?? []))
      .catch(() => setItems([]));
  }
  useEffect(reload, [projectId]);

  // گروه‌بندیِ آیتم‌ها بر اساس روز.
  const groups: Record<string, ProjectCalendarItem[]> = {};
  for (const t of items ?? []) {
    const d = (t.due_at ?? t.start_at ?? '').slice(0, 10);
    if (!d) continue;
    (groups[d] ||= []).push(t);
  }

  // ساختِ گردِ روزهای ماهِ جاری برای گریدِ تقویم.
  const firstOfMonth = new Date(cursor.year, cursor.month, 1);
  const lastOfMonth = new Date(cursor.year, cursor.month + 1, 0);
  // شنبه = 6 در getDay() جاوااسکریپت برای شروعِ هفتهٔ ایرانی.
  const startWeekday = (firstOfMonth.getDay() + 1) % 7; // 0=شنبه,1=یک‌شنبه,...
  const totalCells = Math.ceil((startWeekday + lastOfMonth.getDate()) / 7) * 7;
  const today = new Date().toISOString().slice(0, 10);
  const monthName = firstOfMonth.toLocaleDateString('fa-IR', { month: 'long', year: 'numeric' });
  const weekdays = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه'];

  function shift(delta: number): void {
    const m = cursor.month + delta;
    const y = cursor.year + Math.floor(m / 12);
    setCursor({ year: y, month: ((m % 12) + 12) % 12 });
  }
  function pad(n: number): string { return n < 10 ? `0${n}` : String(n); }

  return (
    <div className="board-wrap" style={{ padding: 14 }}>
      <div style={{ display: 'flex', alignItems: 'center', gap: 8, marginBottom: 12 }}>
        <h3 style={{ fontSize: 14, flex: 1 }}>تقویمِ پروژه</h3>
        <button className="btn-sm" onClick={() => shift(-1)} aria-label="ماه قبل">
          <Icon name="caret" size={11} />
        </button>
        <div style={{ minWidth: 120, textAlign: 'center', fontWeight: 600, fontSize: 13 }}>
          {monthName}
        </div>
        <button className="btn-sm" onClick={() => shift(1)} aria-label="ماه بعد">
          <Icon name="caret" size={11} />
        </button>
        <button className="btn-sm" onClick={() => {
          const d = new Date(); setCursor({ year: d.getFullYear(), month: d.getMonth() });
        }}>امروز</button>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(7, 1fr)', gap: 1, background: 'var(--rule)', border: '1px solid var(--rule)' }}>
        {weekdays.map((wd) => (
          <div key={wd} style={{ background: 'var(--paper-2)', padding: '6px 8px', fontSize: 11, fontFamily: 'var(--mono)', color: 'var(--ink-3)', textAlign: 'center' }}>
            {wd}
          </div>
        ))}
        {Array.from({ length: totalCells }).map((_, idx) => {
          const dayNumber = idx - startWeekday + 1;
          const inMonth = dayNumber >= 1 && dayNumber <= lastOfMonth.getDate();
          const dateStr = inMonth ? `${cursor.year}-${pad(cursor.month + 1)}-${pad(dayNumber)}` : '';
          const dayItems = inMonth ? (groups[dateStr] ?? []) : [];
          const isToday = dateStr === today;
          return (
            <div key={idx}
              onMouseEnter={() => inMonth && setHoverDay(dateStr)}
              onMouseLeave={() => setHoverDay(null)}
              style={{
                background: 'var(--paper)', minHeight: 92, padding: 6, position: 'relative',
                opacity: inMonth ? 1 : 0.4, cursor: inMonth ? 'pointer' : 'default',
                outline: isToday ? '2px solid var(--accent)' : 'none', outlineOffset: -2,
              }}>
              {inMonth ? (
                <>
                  <div style={{ display: 'flex', alignItems: 'center' }}>
                    <span style={{ fontFamily: 'var(--mono)', fontSize: 11, color: isToday ? 'var(--accent-ink)' : 'var(--ink-3)' }}>
                      {faNum(dayNumber)}
                    </span>
                    {hoverDay === dateStr ? (
                      <button onClick={() => setQuickAddDate(dateStr)} title="افزودنِ وظیفه به این روز"
                        style={{
                          marginInlineStart: 'auto', width: 18, height: 18, border: '1px solid var(--ink)',
                          background: 'var(--paper)', color: 'var(--ink)', cursor: 'pointer',
                          display: 'grid', placeItems: 'center', borderRadius: 3,
                        }}>
                        <Icon name="plus" size={10} />
                      </button>
                    ) : null}
                  </div>
                  <div style={{ marginTop: 4, display: 'flex', flexDirection: 'column', gap: 2 }}>
                    {dayItems.slice(0, 3).map((t) => (
                      <div key={t.id} title={t.title} style={{
                        fontSize: 10.5, padding: '1px 5px', background: 'var(--accent-soft)',
                        color: 'var(--accent-ink)', whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis',
                      }}>{t.title}</div>
                    ))}
                    {dayItems.length > 3 ? (
                      <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>
                        +{faNum(dayItems.length - 3)} دیگر
                      </div>
                    ) : null}
                  </div>
                </>
              ) : null}
            </div>
          );
        })}
      </div>

      {quickAddDate ? (
        <QuickProjectTaskModal projectId={projectId} date={quickAddDate}
          onClose={() => setQuickAddDate(null)}
          onCreated={() => { setQuickAddDate(null); reload(); }} />
      ) : null}
    </div>
  );
}

function QuickProjectTaskModal({ projectId, date, onClose, onCreated }: {
  projectId: number;
  date: string;
  onClose: () => void;
  onCreated: () => void;
}) {
  const [title, setTitle] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || busy) return;
    setBusy(true);
    try {
      await api.post('/tasks', { project_id: projectId, title: title.trim(), due_at: date });
      onCreated();
    } catch { /* ignore */ }
    finally { setBusy(false); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit} style={{ maxWidth: 420 }}>
        <div className="mbox-h"><h3>وظیفهٔ جدید در {date}</h3></div>
        <div className="mbox-b">
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>عنوان وظیفه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)}
              autoFocus required maxLength={255} />
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim()}>
            {busy ? 'در حالِ ذخیره…' : 'افزودن'}
          </button>
        </div>
      </form>
    </div>
  );
}

interface InlineMessage {
  id: number;
  type: string;
  body: string;
  sender?: { id: number; full_name: string };
  attachment?: { url: string; mime_type: string | null; size_bytes: number } | null;
  created_at: string | null;
}

function ProjectChatView({ projectId, flash }: { projectId: number; flash: (t: string) => void }) {
  const [meta, setMeta] = useState<{ conversation_id: number | null; chat_feature_enabled: boolean } | null>(null);
  const [messages, setMessages] = useState<InlineMessage[] | null>(null);
  const [text, setText] = useState('');
  const [sending, setSending] = useState(false);
  const [enabling, setEnabling] = useState(false);
  const endRef = useRef<HTMLDivElement | null>(null);

  function loadMeta(): void {
    api.get<Envelope<{ conversation_id?: number | null; chat_feature_enabled?: boolean }>>(`/projects/${projectId}`)
      .then((r) => setMeta({
        conversation_id: r.data.data?.conversation_id ?? null,
        chat_feature_enabled: Boolean(r.data.data?.chat_feature_enabled),
      }))
      .catch(() => setMeta({ conversation_id: null, chat_feature_enabled: false }));
  }

  function loadMessages(convId: number): void {
    api.get<Envelope<InlineMessage[]>>(`/conversations/${convId}/messages`)
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }

  useEffect(loadMeta, [projectId]);
  useEffect(() => {
    if (meta?.conversation_id) loadMessages(meta.conversation_id);
  }, [meta?.conversation_id]);
  useEffect(() => { endRef.current?.scrollIntoView(); }, [messages]);

  async function enableChat(): Promise<void> {
    setEnabling(true);
    try {
      const r = await api.post<Envelope<{ conversation_id: number }>>(`/projects/${projectId}/enable-chat`);
      const cid = r.data.data?.conversation_id ?? null;
      setMeta((m) => m ? { ...m, conversation_id: cid } : m);
      flash('گفتگوی پروژه فعال شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setEnabling(false); }
  }

  async function send(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim() || !meta?.conversation_id || sending) return;
    setSending(true);
    try {
      const r = await api.post<Envelope<InlineMessage>>(`/conversations/${meta.conversation_id}/messages`, {
        body: text, type: 'text',
      });
      setText('');
      if (r.data.data) setMessages((arr) => [...(arr ?? []), r.data.data!]);
    } catch (err) { flash(apiError(err)); }
    finally { setSending(false); }
  }

  if (meta === null) return <div style={{ padding: 14 }}><SkeletonRows count={4} height={42} /></div>;

  // پلن این قابلیت را ندارد → پیامِ ارتقا
  if (!meta.chat_feature_enabled) {
    return (
      <div className="board-wrap" style={{ padding: 24, textAlign: 'center' }}>
        <Icon name="chat" size={32} />
        <h3 style={{ fontSize: 14.5, marginTop: 12 }}>قابلیت در پلنِ فعلی نیست</h3>
        <p style={{ fontSize: 12.5, color: 'var(--ink-3)', maxWidth: 380, margin: '8px auto 14px' }}>
          «امکانِ فعال‌سازی گفتگو برای پروژه» در پلن‌های بالاترِ سامانه ارائه می‌شود.
          برای استفاده از این ویژگی، پلنِ میزکارتان را ارتقا دهید.
        </p>
      </div>
    );
  }

  // پلن دارد ولی هنوز فعال نشده → دکمهٔ فعال‌سازی
  if (!meta.conversation_id) {
    return (
      <div className="board-wrap" style={{ padding: 24, textAlign: 'center' }}>
        <Icon name="chat" size={32} />
        <h3 style={{ fontSize: 14.5, marginTop: 12 }}>گفتگوی پروژه فعال نیست</h3>
        <p style={{ fontSize: 12.5, color: 'var(--ink-3)', maxWidth: 380, margin: '8px auto 14px' }}>
          با فعال‌سازی، یک گفتگوی گروهیِ اختصاصی برای این پروژه ساخته می‌شود
          و همهٔ اعضای پروژه به آن اضافه می‌شوند.
        </p>
        <button className="btn primary anim-press" onClick={() => void enableChat()} disabled={enabling} aria-busy={enabling}>
          {enabling ? 'در حالِ فعال‌سازی…' : 'امکانِ فعال‌سازی گفتگو برای پروژه'}
        </button>
      </div>
    );
  }

  // گفتگو فعال است → نمای پیام‌ها
  return (
    <div style={{
      display: 'flex', flexDirection: 'column', background: 'var(--paper)',
      border: '1px solid var(--rule)', minHeight: '60dvh',
    }}>
      <header style={{
        display: 'flex', alignItems: 'center', gap: 11, padding: '11px 14px',
        borderBottom: '1px solid var(--rule)', background: 'var(--paper-2)',
      }}>
        <Icon name="chat" size={15} />
        <div style={{ flex: 1 }}>
          <div style={{ fontWeight: 600, fontSize: 13.5 }}>گفتگوی پروژه</div>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 2 }}>
            {faNum(messages?.length ?? 0)} پیام
          </div>
        </div>
        <a href={`/chat?conversation=${meta.conversation_id}`}
          className="btn"
          style={{ textDecoration: 'none', display: 'inline-flex', alignItems: 'center', gap: 5 }}>
          <Icon name="external" size={11} /> نمای کامل
        </a>
      </header>

      <div style={{ flex: 1, overflowY: 'auto', padding: '14px 16px', display: 'flex', flexDirection: 'column', gap: 10 }}>
        {messages === null ? (
          <SkeletonRows count={5} height={44} />
        ) : messages.length === 0 ? (
          <div className="dcard-empty">هنوز پیامی نیست. اولین پیام را شما بفرستید.</div>
        ) : messages.map((m) => (
          <div key={m.id} style={{ display: 'flex', gap: 8, maxWidth: '78%' }}>
            <span style={{
              width: 28, height: 28, borderRadius: '50%', background: 'var(--accent-soft)',
              color: 'var(--accent-ink)', display: 'inline-grid', placeItems: 'center',
              fontSize: 10, fontWeight: 600, flex: '0 0 auto',
            }}>{initials(m.sender?.full_name ?? '·')}</span>
            <div style={{ flex: 1, minWidth: 0 }}>
              <div style={{ fontSize: 10.5, color: 'var(--ink-3)', fontFamily: 'var(--mono)', marginBottom: 3 }}>
                {m.sender?.full_name ?? 'کاربر'}
              </div>
              <div style={{
                background: 'var(--paper-2)', border: '1px solid var(--rule)',
                padding: '8px 11px', fontSize: 13, lineHeight: 1.75, wordBreak: 'break-word',
              }}>
                {m.type === 'voice' && m.attachment ? (
                  <audio controls src={m.attachment.url} style={{ height: 32, maxWidth: 220 }} />
                ) : m.type === 'image' && m.attachment ? (
                  <img src={m.attachment.url} alt="" style={{ maxWidth: 240, display: 'block' }} />
                ) : m.type === 'file' && m.attachment ? (
                  <a href={m.attachment.url} target="_blank" rel="noreferrer"
                    style={{ display: 'inline-flex', alignItems: 'center', gap: 6, fontSize: 12 }}>
                    <Icon name="paperclip" size={11} /> {m.body || 'فایل'}
                  </a>
                ) : (
                  m.body
                )}
              </div>
              <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginTop: 3 }}>
                {m.created_at ? new Date(m.created_at).toLocaleTimeString('fa-IR', { hour: '2-digit', minute: '2-digit' }) : ''}
              </div>
            </div>
          </div>
        ))}
        <div ref={endRef} />
      </div>

      <ProjectChatComposer
        conversationId={meta.conversation_id}
        text={text}
        setText={setText}
        sending={sending}
        onSend={send}
        onUploaded={(msg) => setMessages((arr) => [...(arr ?? []), msg])}
        flash={flash}
      />
    </div>
  );
}

const PROJECT_CHAT_EMOJIS = ['😀', '😁', '😂', '🤣', '😊', '😍', '😎', '🤔', '👍', '👎', '👌', '🙏', '🔥', '💯', '❤️', '🎉', '✨', '📌', '✏️', '📎'];

function ProjectChatComposer({ conversationId, text, setText, sending, onSend, onUploaded, flash }: {
  conversationId: number;
  text: string;
  setText: (v: string) => void;
  sending: boolean;
  onSend: (e: FormEvent) => void | Promise<void>;
  onUploaded: (m: InlineMessage) => void;
  flash: (t: string) => void;
}) {
  const fileRef = useRef<HTMLInputElement | null>(null);
  const imgRef = useRef<HTMLInputElement | null>(null);
  const inputRef = useRef<HTMLInputElement | null>(null);
  const [emojiOpen, setEmojiOpen] = useState(false);

  async function uploadFile(file: File): Promise<void> {
    const fd = new FormData();
    fd.append('file', file);
    try {
      const r = await api.post<Envelope<InlineMessage>>(`/conversations/${conversationId}/attachments`, fd);
      if (r.data.data) onUploaded(r.data.data);
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <form onSubmit={onSend} style={{
      display: 'flex', gap: 7, padding: 10, borderTop: '1px solid var(--rule)', background: 'var(--paper-2)',
      position: 'relative',
    }}>
      <button type="button" className="btn-sm" onClick={() => fileRef.current?.click()} title="پیوست فایل">
        <Icon name="paperclip" size={12} />
      </button>
      <button type="button" className="btn-sm" onClick={() => imgRef.current?.click()} title="پیوست تصویر">
        <Icon name="image" size={12} />
      </button>
      <button type="button" className="btn-sm" onClick={() => setEmojiOpen((v) => !v)} title="اموجی">
        <Icon name="smile" size={12} />
      </button>
      <input
        ref={inputRef}
        value={text} onChange={(e) => setText(e.target.value)}
        placeholder="پیامِ تازه… برای منشن از @ استفاده کنید"
        style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper)', padding: '8px 11px', fontSize: 13, outline: 'none', fontFamily: 'var(--sans)' }}
      />
      <input type="file" ref={fileRef} style={{ display: 'none' }}
        onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadFile(f); e.target.value = ''; }} />
      <input type="file" accept="image/*" ref={imgRef} style={{ display: 'none' }}
        onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadFile(f); e.target.value = ''; }} />
      <button type="submit" className="btn primary" disabled={sending || !text.trim()} aria-busy={sending}>
        <Icon name="send" size={12} /> ارسال
      </button>
      {emojiOpen ? (
        <div style={{
          position: 'absolute', bottom: 'calc(100% + 4px)', insetInlineStart: 8, width: 260,
          background: 'var(--paper)', border: '1px solid var(--ink)', padding: 8,
          display: 'grid', gridTemplateColumns: 'repeat(8, 1fr)', gap: 4, zIndex: 30,
        }} className="anim-scale-in">
          {PROJECT_CHAT_EMOJIS.map((e) => (
            <button key={e} type="button"
              style={{ width: 28, height: 28, fontSize: 18, border: 'none', background: 'transparent', cursor: 'pointer' }}
              onClick={() => { setText(text + e); setEmojiOpen(false); inputRef.current?.focus(); }}>
              {e}
            </button>
          ))}
        </div>
      ) : null}
    </form>
  );
}

interface ProjectMeeting {
  id: number;
  title: string;
  state: string;
  type: string;
  held_at: string | null;
}

const MEETING_STATE_LABEL: Record<string, string> = {
  draft: 'پیش‌نویس', signing: 'در حالِ امضا', signed: 'امضا شده', archived: 'بایگانی',
};
const MEETING_STATE_COLOR: Record<string, string> = {
  draft: 'var(--ink-3)', signing: 'var(--accent)', signed: 'var(--ok)', archived: 'var(--ink-4)',
};

function ProjectMeetingsView({ projectId, flash }: { projectId: number; flash: (t: string) => void }) {
  const navigate = useNavigate();
  const [items, setItems] = useState<ProjectMeeting[] | null>(null);
  const [stateFilter, setStateFilter] = useState<string>('all');
  const [search, setSearch] = useState('');

  useEffect(() => {
    api.get<Envelope<ProjectMeeting[]>>('/meetings', { params: { project_id: projectId } })
      .then((r) => setItems(r.data.data ?? []))
      .catch((e) => { flash(apiError(e)); setItems([]); });
  }, [projectId, flash]);

  const filtered = (items ?? []).filter((m) => {
    if (stateFilter !== 'all' && m.state !== stateFilter) return false;
    if (search.trim() && !m.title.toLowerCase().includes(search.toLowerCase())) return false;
    return true;
  });
  const counts: Record<string, number> = { all: items?.length ?? 0 };
  (items ?? []).forEach((m) => { counts[m.state] = (counts[m.state] ?? 0) + 1; });

  return (
    <div className="board-wrap" style={{ padding: 14 }}>
      <div style={{ display: 'flex', alignItems: 'center', gap: 9, marginBottom: 12, flexWrap: 'wrap' }}>
        <h3 style={{ fontSize: 14, flex: 1 }}>صورت‌جلساتِ پروژه</h3>
        <input value={search} onChange={(e) => setSearch(e.target.value)}
          placeholder="جستجو در عناوین…"
          style={{ border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '6px 9px', fontSize: 12, outline: 'none', width: 200 }} />
        <button className="btn primary" onClick={() => navigate(`/meetings?project_id=${projectId}&new=1`)}>
          <Icon name="plus" size={12} /> صورت‌جلسهٔ جدید
        </button>
      </div>
      <div style={{ display: 'flex', gap: 5, marginBottom: 10 }}>
        {(['all', 'draft', 'signing', 'signed', 'archived'] as const).map((k) => (
          <button key={k} onClick={() => setStateFilter(k)}
            className={stateFilter === k ? 'tab on' : 'tab'}
            style={{
              padding: '5px 11px', fontSize: 11.5,
              background: stateFilter === k ? 'var(--ink)' : 'transparent',
              color: stateFilter === k ? '#fff' : 'var(--ink-2)',
              border: '1px solid ' + (stateFilter === k ? 'var(--ink)' : 'var(--rule)'),
              cursor: 'pointer', display: 'inline-flex', alignItems: 'center', gap: 6,
            }}>
            {k === 'all' ? 'همه' : MEETING_STATE_LABEL[k]}
            {counts[k] ? (
              <span style={{
                fontFamily: 'var(--mono)', fontSize: 10,
                background: stateFilter === k ? 'rgba(255,255,255,.18)' : 'var(--paper-2)',
                padding: '1px 5px', borderRadius: 4,
              }}>{faNum(counts[k])}</span>
            ) : null}
          </button>
        ))}
      </div>
      {items === null ? (
        <SkeletonRows count={4} height={48} />
      ) : filtered.length === 0 ? (
        <div className="dcard-empty">صورت‌جلسه‌ای مطابق با فیلتر یافت نشد.</div>
      ) : (
        <div style={{ display: 'flex', flexDirection: 'column', gap: 7 }}>
          {filtered.map((m) => (
            <div key={m.id} onClick={() => navigate(`/meetings/${m.id}`)}
              style={{ padding: 11, background: 'var(--paper)', border: '1px solid var(--rule)', cursor: 'pointer', display: 'flex', alignItems: 'center', gap: 10 }}>
              <span style={{ width: 4, alignSelf: 'stretch', background: MEETING_STATE_COLOR[m.state] ?? 'var(--ink-4)' }} />
              <Icon name="meetings" size={13} />
              <div style={{ flex: 1, minWidth: 0 }}>
                <div style={{ fontWeight: 500, fontSize: 13.5 }}>{m.title}</div>
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 3 }}>
                  {m.type === 'inperson' ? 'حضوری' : m.type === 'online' ? 'آنلاین' : m.type}
                  {' · '}
                  <span style={{ color: MEETING_STATE_COLOR[m.state] }}>{MEETING_STATE_LABEL[m.state] ?? m.state}</span>
                </div>
              </div>
              {m.held_at ? (
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10.5, color: 'var(--ink-2)' }}>
                  {m.held_at.slice(0, 10)}
                </div>
              ) : null}
              <button className="btn-sm" title="باز کن">
                <Icon name="external" size={11} />
              </button>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

/* ───────── Project members modal (#2) ───────── */

interface PlanMeta {
  user_limit: number;
  current_user_count: number;
  plan_name: string;
}

interface ProjectMember {
  id: number;
  full_name: string;
  role: string;
  joined_at: string | null;
}

interface WorkspaceMember {
  id: number;
  full_name: string;
}

function ProjectMembersModal({ projectId, onClose, flash }: {
  projectId: number;
  onClose: () => void;
  flash: (t: string) => void;
}) {
  const [members, setMembers] = useState<ProjectMember[] | null>(null);
  const [workspaceMembers, setWorkspaceMembers] = useState<WorkspaceMember[]>([]);
  const [plan, setPlan] = useState<PlanMeta | null>(null);
  const [addOpen, setAddOpen] = useState(false);
  const [search, setSearch] = useState('');
  const [picked, setPicked] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);

  function load(): void {
    api.get<Envelope<ProjectMember[]>>(`/projects/${projectId}/members`)
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
    api.get<Envelope<WorkspaceMember[]>>('/workspace/members')
      .then((r) => setWorkspaceMembers(r.data.data ?? []))
      .catch(() => setWorkspaceMembers([]));
    api.get<Envelope<PlanMeta>>('/workspace/plan')
      .then((r) => setPlan(r.data.data ?? null))
      .catch(() => setPlan(null));
  }

  useEffect(load, [projectId]);

  async function addPicked(): Promise<void> {
    if (picked.length === 0 || busy) return;
    setBusy(true);
    try {
      for (const userId of picked) {
        await api.post(`/projects/${projectId}/members`, { user_id: userId, role: 'member' });
      }
      flash(`${picked.length} عضو افزوده شد.`);
      setPicked([]);
      setAddOpen(false);
      load();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function removeMember(m: ProjectMember): Promise<void> {
    if (!window.confirm(`${m.full_name} از پروژه حذف شود؟`)) return;
    try {
      await api.delete(`/projects/${projectId}/members/${m.id}`);
      flash('عضو حذف شد.');
      load();
    } catch (e) { flash(apiError(e)); }
  }

  const existingIds = new Set((members ?? []).map((m) => m.id));
  const candidates = workspaceMembers.filter((w) => !existingIds.has(w.id) && w.full_name.toLowerCase().includes(search.toLowerCase()));

  return (
    <div className="mov" onClick={onClose}>
      <div className="mbox" onClick={(e) => e.stopPropagation()} style={{ maxWidth: 560, maxHeight: '85dvh', display: 'flex', flexDirection: 'column' }}>
        <div className="mbox-h">
          <h3 style={{ flex: 1 }}>اعضای پروژه</h3>
          {plan ? (
            <span style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)' }}>
              پلن {plan.plan_name} · {faNum(plan.current_user_count)} از {faNum(plan.user_limit)} کاربر
            </span>
          ) : null}
        </div>
        <div className="mbox-b" style={{ overflowY: 'auto' }}>
          {members === null ? (
            <SkeletonRows count={4} height={42} />
          ) : (
            <>
              <div style={{ display: 'flex', flexDirection: 'column', gap: 4, marginBottom: 12 }}>
                {members.map((m) => (
                  <div key={m.id} style={{ display: 'flex', alignItems: 'center', gap: 10, padding: '7px 11px', background: 'var(--paper-2)', border: '1px solid var(--rule-soft)' }}>
                    <span style={{ width: 28, height: 28, borderRadius: '50%', background: 'var(--accent-soft)', color: 'var(--accent-ink)', display: 'inline-grid', placeItems: 'center', fontSize: 10, fontWeight: 600 }}>
                      {initials(m.full_name)}
                    </span>
                    <div style={{ flex: 1 }}>
                      <div style={{ fontSize: 13, fontWeight: 500 }}>{m.full_name}</div>
                      <div style={{ fontSize: 10, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>{m.role}</div>
                    </div>
                    {m.role !== 'manager' ? (
                      <button className="m-icon-btn" onClick={() => void removeMember(m)} title="حذف">
                        <Icon name="close" size={12} />
                      </button>
                    ) : null}
                  </div>
                ))}
              </div>

              {addOpen ? (
                <div style={{ border: '1px solid var(--accent)', background: 'var(--paper-2)', padding: 11 }}>
                  <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="جستجوی نام عضو…"
                    style={{ width: '100%', border: '1px solid var(--rule)', background: 'var(--paper)', padding: '7px 11px', fontSize: 12, outline: 'none', marginBottom: 8 }} />
                  <div style={{ maxHeight: 220, overflowY: 'auto', display: 'flex', flexDirection: 'column', gap: 3 }}>
                    {candidates.length === 0 ? (
                      <div style={{ fontSize: 11, color: 'var(--ink-3)', textAlign: 'center', padding: 12 }}>عضوی برای افزودن وجود ندارد.</div>
                    ) : candidates.map((c) => {
                      const on = picked.includes(c.id);
                      return (
                        <label key={c.id} style={{ display: 'flex', alignItems: 'center', gap: 7, padding: '6px 9px', background: on ? 'var(--accent-soft)' : 'transparent', cursor: 'pointer', fontSize: 12.5 }}>
                          <input type="checkbox" checked={on}
                            onChange={(e) => setPicked((arr) => e.target.checked ? [...arr, c.id] : arr.filter((x) => x !== c.id))} />
                          <span>{c.full_name}</span>
                        </label>
                      );
                    })}
                  </div>
                  <div style={{ display: 'flex', gap: 6, marginTop: 9 }}>
                    <button className="btn primary" onClick={() => void addPicked()} disabled={busy || picked.length === 0} aria-busy={busy} style={{ flex: 1 }}>
                      افزودنِ {picked.length > 0 ? faNum(picked.length) : ''} نفر
                    </button>
                    <button className="btn" onClick={() => { setAddOpen(false); setPicked([]); }}>انصراف</button>
                  </div>
                </div>
              ) : (
                <button className="btn primary block" onClick={() => setAddOpen(true)}>
                  <Icon name="plus" size={12} /> دعوتِ اعضا
                </button>
              )}
            </>
          )}
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>بستن</button>
        </div>
      </div>
    </div>
  );
}

/* ───────── Rich task form (#6) ───────── */

function RichTaskFormModal({ projectId, columnId, onClose, onCreated }: {
  projectId: number;
  columnId: number;
  onClose: () => void;
  onCreated: () => void;
}) {
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [members, setMembers] = useState<Array<{ id: number; full_name: string }>>([]);
  const [pickedAssignees, setPickedAssignees] = useState<number[]>([]);
  const [dueAt, setDueAt] = useState('');
  const [weight, setWeight] = useState('');
  const [checklistItems, setChecklistItems] = useState<string[]>([]);
  const [checklistDraft, setChecklistDraft] = useState('');
  const [planAllowsWeight, setPlanAllowsWeight] = useState(true);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<Array<{ id: number; full_name: string }>>>(`/projects/${projectId}/members`)
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
    api.get<Envelope<{ plan_name?: string }>>('/workspace/plan')
      .then((r) => {
        const name = r.data.data?.plan_name ?? '';
        setPlanAllowsWeight(name !== 'پایه' && name !== 'basic');
      })
      .catch(() => undefined);
  }, [projectId]);

  function addChecklist(): void {
    if (!checklistDraft.trim()) return;
    setChecklistItems((arr) => [...arr, checklistDraft.trim()]);
    setChecklistDraft('');
  }

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || busy) return;
    setBusy(true);
    try {
      const res = await api.post<Envelope<{ id: number }>>('/tasks', {
        project_id: projectId,
        board_column_id: columnId,
        title: title.trim(),
        description: description || null,
        due_at: dueAt || null,
        weight: weight ? Number(weight) : null,
        assignee_ids: pickedAssignees,
      });
      const newId = res.data.data?.id;
      if (newId && checklistItems.length > 0) {
        for (const item of checklistItems) {
          try { await api.post(`/tasks/${newId}/checklist`, { text: item }); } catch { /* ignore */ }
        }
      }
      onCreated();
    } catch { /* ignore */ }
    finally { setBusy(false); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit} style={{ maxWidth: 560, maxHeight: '88dvh', display: 'flex', flexDirection: 'column' }}>
        <div className="mbox-h"><h3>وظیفهٔ جدید</h3></div>
        <div className="mbox-b" style={{ overflowY: 'auto' }}>
          <div className="fld">
            <label>عنوانِ وظیفه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} autoFocus required placeholder="مثلاً: طراحیِ صفحهٔ ورود" />
          </div>
          <div className="fld">
            <label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} placeholder="جزئیاتِ بیشتر…" rows={3} />
          </div>
          <div className="fld">
            <label>انجام‌دهندگان</label>
            <div style={{ display: 'flex', flexWrap: 'wrap', gap: 5, maxHeight: 130, overflowY: 'auto', padding: 6, border: '1px solid var(--rule)', background: 'var(--paper-2)' }}>
              {members.length === 0 ? (
                <span style={{ fontSize: 11, color: 'var(--ink-3)' }}>عضوی در پروژه نیست. ابتدا از تبِ «اعضا» اضافه کنید.</span>
              ) : members.map((m) => {
                const on = pickedAssignees.includes(m.id);
                return (
                  <button key={m.id} type="button"
                    onClick={() => setPickedAssignees((arr) => on ? arr.filter((x) => x !== m.id) : [...arr, m.id])}
                    style={{
                      display: 'inline-flex', alignItems: 'center', gap: 5, padding: '4px 8px',
                      background: on ? 'var(--accent)' : 'var(--paper)',
                      color: on ? '#fff' : 'var(--ink-2)',
                      border: `1px solid ${on ? 'var(--accent)' : 'var(--rule)'}`,
                      cursor: 'pointer', fontSize: 11.5,
                    }}>
                    <span style={{ width: 18, height: 18, borderRadius: '50%', background: 'var(--paper)', color: 'var(--ink-2)', display: 'inline-grid', placeItems: 'center', fontSize: 8, fontWeight: 600 }}>
                      {initials(m.full_name)}
                    </span>
                    {m.full_name}
                  </button>
                );
              })}
            </div>
          </div>
          <div className="fld" style={{ display: 'grid', gridTemplateColumns: planAllowsWeight ? '1fr 1fr' : '1fr', gap: 10 }}>
            <div>
              <label>سررسید</label>
              <input type="date" value={dueAt} onChange={(e) => setDueAt(e.target.value)} />
            </div>
            {planAllowsWeight ? (
              <div>
                <label>وزن (پیشرفته)</label>
                <input type="number" min={0} max={100} value={weight} onChange={(e) => setWeight(e.target.value)} placeholder="0–100" />
              </div>
            ) : null}
          </div>
          {!planAllowsWeight ? (
            <div className="fld" style={{ marginBottom: 0 }}>
              <PlanUpgradeAlert feature="وزنِ وظیفه" requiredPlan="commercial" inline />
            </div>
          ) : null}
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>چک‌لیست</label>
            {checklistItems.map((it, i) => (
              <div key={i} style={{ display: 'flex', alignItems: 'center', gap: 6, padding: '4px 0', fontSize: 12.5 }}>
                <span style={{ width: 12, height: 12, border: '1.5px solid var(--rule-strong)' }} />
                <span style={{ flex: 1 }}>{it}</span>
                <button type="button" onClick={() => setChecklistItems((arr) => arr.filter((_, x) => x !== i))}
                  style={{ background: 'transparent', border: 'none', color: 'var(--ink-3)', cursor: 'pointer' }}>
                  <Icon name="close" size={11} />
                </button>
              </div>
            ))}
            <div style={{ display: 'flex', gap: 5, marginTop: 5 }}>
              <input type="text" value={checklistDraft} onChange={(e) => setChecklistDraft(e.target.value)}
                onKeyDown={(e) => { if (e.key === 'Enter') { e.preventDefault(); addChecklist(); } }}
                placeholder="+ افزودنِ ردیف (Enter)"
                style={{ flex: 1, border: '1px dashed var(--rule)', background: 'transparent', padding: '5px 9px', fontSize: 12, outline: 'none' }} />
              <button type="button" className="btn" onClick={addChecklist} disabled={!checklistDraft.trim()}>
                <Icon name="plus" size={11} />
              </button>
            </div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim()} aria-busy={busy}>
            {busy ? 'در حالِ ساخت…' : 'ساختِ وظیفه'}
          </button>
        </div>
      </form>
    </div>
  );
}

/* ───────── Rich kanban card (#10) ───────── */

function RichKanbanCard({ task, compact, isDragging, isSaving, onClick, onDragStart, onDragEnd }: {
  task: BoardTaskFull;
  compact: boolean;
  isDragging: boolean;
  isSaving?: boolean;
  onClick: () => void;
  onDragStart: () => void;
  onDragEnd: () => void;
}) {
  const isLate = task.due_at && new Date(task.due_at) < new Date() && task.state !== 'completed';
  const isCompleted = task.state === 'completed';
  const priority: 'high' | 'mid' | 'low' = (task.weight ?? 0) >= 7 ? 'high' : (task.weight ?? 0) >= 3 ? 'mid' : 'low';
  const checklistTotal = task.checklist_total ?? 0;
  const checklistDone = task.checklist_done ?? 0;
  const checklistPct = checklistTotal > 0 ? Math.round((checklistDone / checklistTotal) * 100) : 0;
  const priColor = priority === 'high' ? 'var(--warn)' : priority === 'mid' ? 'var(--accent)' : 'var(--rule-strong)';

  return (
    <div
      className={`kcard${compact ? ' compact' : ''}${isCompleted ? ' done' : ''}`}
      draggable={!isSaving}
      onClick={onClick}
      onDragStart={onDragStart}
      onDragEnd={onDragEnd}
      style={{
        position: 'relative',
        background: 'var(--paper)',
        border: '1px solid var(--rule)',
        marginBottom: 8,
        cursor: isSaving ? 'wait' : 'pointer',
        opacity: isDragging ? 0.5 : 1,
        transition: 'all 180ms ease',
        overflow: 'hidden',
        pointerEvents: isSaving ? 'none' : 'auto',
      }}
    >
      {isSaving ? (
        <div style={{
          position: 'absolute', inset: 0, background: 'color-mix(in oklab, var(--paper) 75%, transparent)',
          display: 'grid', placeItems: 'center', zIndex: 5, backdropFilter: 'blur(1px)',
        }}>
          <span style={{
            display: 'inline-flex', alignItems: 'center', gap: 6,
            fontFamily: 'var(--mono)', fontSize: 10.5, color: 'var(--ink-2)',
            background: 'var(--paper)', border: '1px solid var(--rule)', padding: '4px 9px',
          }}>
            <span className="anim-pulse" style={{
              width: 8, height: 8, borderRadius: '50%', background: 'var(--accent)',
            }} />
            در حالِ ذخیره…
          </span>
        </div>
      ) : null}
      {/* priority bar */}
      <div style={{
        position: 'absolute', insetInlineStart: 0, top: 0, bottom: 0, width: 3,
        background: priColor,
      }} />

      {/* image attachment thumbnail */}
      {task.cover_image_url && !compact ? (
        <div style={{
          height: 100, background: `url(${task.cover_image_url}) center/cover, var(--paper-sunk)`,
          borderBottom: '1px solid var(--rule-soft)',
        }} />
      ) : null}

      <div style={{ padding: compact ? '6px 9px 6px 12px' : '9px 11px 9px 14px' }}>
        {/* labels + ID */}
        {((task.labels ?? []).length > 0 || !compact) ? (
          <div style={{ display: 'flex', alignItems: 'center', gap: 5, flexWrap: 'wrap', marginBottom: 5 }}>
            {(task.labels ?? []).slice(0, 3).map((l) => (
              <span key={l.id} style={{
                padding: '1px 7px', fontSize: 9.5, color: '#fff',
                background: l.color, borderRadius: 2,
              }}>{l.name}</span>
            ))}
            {isLate ? (
              <span style={{
                padding: '1px 7px', fontSize: 9.5, fontWeight: 600,
                background: 'color-mix(in oklab, var(--warn) 14%, transparent)',
                color: 'var(--warn)',
              }}>تأخیر</span>
            ) : null}
            <span style={{ marginInlineStart: 'auto', fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-4)' }}>
              #{faNum(task.id)}
            </span>
          </div>
        ) : null}

        {/* title */}
        <div style={{
          fontSize: compact ? 12 : 13,
          fontWeight: 500,
          lineHeight: 1.55,
          color: isCompleted ? 'var(--ink-3)' : 'var(--ink)',
          textDecoration: isCompleted ? 'line-through' : 'none',
        }}>
          {task.title}
        </div>

        {/* checklist progress */}
        {checklistTotal > 0 && !compact ? (
          <div style={{ marginTop: 7 }}>
            <div style={{ height: 5, background: 'var(--paper-sunk)', border: '1px solid var(--rule-soft)', position: 'relative', overflow: 'hidden' }}>
              <div style={{
                position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${checklistPct}%`,
                background: checklistPct >= 100 ? 'var(--ok)' : 'var(--accent)',
              }} />
            </div>
            <div style={{ display: 'flex', justifyContent: 'space-between', marginTop: 3, fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>
              <span>{faNum(checklistDone)} از {faNum(checklistTotal)} چک‌لیست</span>
              {task.attachments_count ? <span>{faNum(task.attachments_count)} پیوست</span> : null}
            </div>
          </div>
        ) : null}

        {/* foot */}
        {!compact ? (
          <div style={{ display: 'flex', alignItems: 'center', marginTop: 8, fontSize: 10, color: 'var(--ink-3)' }}>
            <div style={{ display: 'flex', alignItems: 'center', gap: 8, fontFamily: 'var(--mono)' }}>
              {task.due_at ? (
                <span style={{ color: isLate ? 'var(--warn)' : 'var(--ink-3)', fontWeight: isLate ? 600 : 400 }}>
                  {faDueLabel(task.due_at)}
                </span>
              ) : null}
              {task.comments_count ? (
                <span style={{ display: 'inline-flex', alignItems: 'center', gap: 3 }}>
                  <Icon name="chat" size={10} />{faNum(task.comments_count)}
                </span>
              ) : null}
            </div>
            <div style={{ flex: 1 }} />
            <div style={{ display: 'flex' }}>
              {(task.assignees ?? []).slice(0, 3).map((a, i) => (
                <span key={a.id} style={{
                  width: 22, height: 22, borderRadius: '50%',
                  background: 'var(--accent-soft)', color: 'var(--accent-ink)',
                  border: '1.5px solid var(--paper)', display: 'inline-grid', placeItems: 'center',
                  fontSize: 9, fontWeight: 600,
                  marginInlineStart: i > 0 ? -7 : 0,
                }}>{initials(a.full_name)}</span>
              ))}
              {(task.assignees ?? []).length > 3 ? (
                <span style={{
                  width: 22, height: 22, borderRadius: '50%',
                  background: 'var(--paper-sunk)', border: '1.5px solid var(--paper)',
                  display: 'inline-grid', placeItems: 'center', fontSize: 8.5,
                  marginInlineStart: -7,
                }}>+{faNum((task.assignees ?? []).length - 3)}</span>
              ) : null}
            </div>
          </div>
        ) : (
          <div style={{ display: 'flex', alignItems: 'center', gap: 7, marginTop: 4, fontSize: 9.5, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>
            {task.due_at ? <span>{faDueLabel(task.due_at)}</span> : null}
            <div style={{ flex: 1 }} />
            {(task.assignees ?? []).slice(0, 2).map((a) => (
              <span key={a.id} style={{
                width: 16, height: 16, borderRadius: '50%',
                background: 'var(--accent-soft)', color: 'var(--accent-ink)',
                display: 'inline-grid', placeItems: 'center', fontSize: 7.5, fontWeight: 600,
              }}>{initials(a.full_name)}</span>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
