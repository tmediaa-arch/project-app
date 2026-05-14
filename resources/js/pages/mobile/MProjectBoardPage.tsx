import { useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum } from '@/lib/format';
import { MobileSubHeader } from '@/components/MobileShell';

interface Column { id: number; title: string; position: number; is_done_column: boolean }
interface Task { id: number; title: string; state: string; due_at: string | null; board_column_id: number | null }
interface Project { id: number; title: string; color: string }

/**
 * نمای کانبانِ موبایل — هر ستون به‌صورت تب نمایش داده می‌شود و وظایفِ آن
 * در یک stack عمودی.
 */
export function MProjectBoardPage() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();
  const t = useT();
  const [project, setProject] = useState<Project | null>(null);
  const [columns, setColumns] = useState<Column[] | null>(null);
  const [tasks, setTasks] = useState<Task[] | null>(null);
  const [activeCol, setActiveCol] = useState<number | null>(null);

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
    return <MProjectLoading onBack={() => navigate('/projects')} />;
  }

  const colTasks = (tasks ?? []).filter((tk) => tk.board_column_id === activeCol);

  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={project.title}
        subtitle={`${faNum(tasks?.length ?? 0)} وظیفه`}
        onBack={() => navigate('/projects')}
        right={<button className="m-tb-btn"><Icon name="more" size={18} /></button>}
      />

      <div className="m-tabs">
        {(columns ?? []).map((c) => (
          <button
            key={c.id}
            className={activeCol === c.id ? 'm-tab on' : 'm-tab'}
            onClick={() => setActiveCol(c.id)}
          >
            {c.title}
            <span style={{
              fontFamily: 'var(--mono)', fontSize: 9, marginInlineStart: 6,
              padding: '1px 6px', background: 'var(--paper-2)', border: '1px solid var(--rule)',
            }}>
              {faNum((tasks ?? []).filter((x) => x.board_column_id === c.id).length)}
            </span>
          </button>
        ))}
      </div>

      <div style={{ flex: 1, overflowY: 'auto' }}>
        {colTasks.length === 0 ? (
          <div className="m-empty">{t('common.empty')}</div>
        ) : (
          <div className="m-list anim-stagger">
            {colTasks.map((tk) => (
              <div className="m-row" key={tk.id}>
                <span className="mr-ic" style={{
                  background: tk.state === 'completed' ? 'var(--ok)' : 'var(--paper-2)',
                  color: tk.state === 'completed' ? '#fff' : 'var(--ink-3)',
                }}>
                  {tk.state === 'completed' ? <Icon name="check" size={14} /> : <Icon name="tasks" size={16} />}
                </span>
                <div className="mr-x">
                  <div className="mr-t" style={{
                    textDecoration: tk.state === 'completed' ? 'line-through' : 'none',
                    color: tk.state === 'completed' ? 'var(--ink-3)' : 'var(--ink)',
                  }}>{tk.title}</div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}

function MProjectLoading({ onBack }: { onBack: () => void }) {
  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader title="" onBack={onBack} />
      <div style={{ padding: 14 }}><SkeletonRows count={6} height={48} /></div>
    </div>
  );
}
