import { useEffect, useState, type FormEvent } from 'react';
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
        <button className="btn" onClick={() => navigate('/projects')}>بازگشت</button>
        {project.status === 'active' ? (
          <button className="btn" onClick={() => void archive()}>
            <Icon name="settings" size={12} />آرشیو پروژه
          </button>
        ) : null}
      </div>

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

      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}
