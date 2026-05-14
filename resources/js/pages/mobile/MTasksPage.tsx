import { useCallback, useEffect, useMemo, useState } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faDueLabel } from '@/lib/format';

interface ProjectLite { id: number; title: string; color: string }
interface Task {
  id: number; title: string; due_at: string | null; state: string;
  project?: ProjectLite | null; assignees?: Array<{ id: number; full_name: string }>;
  weight?: number;
}

type Scope = 'mine' | 'all' | 'delegated';
type Bucket = 'late' | 'today' | 'tomorrow' | 'week' | 'later' | 'noDue';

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
  const [tasks, setTasks] = useState<Task[] | null>(null);
  const [scope, setScope] = useState<Scope>('mine');
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setTasks(null);
    const params: Record<string, boolean> = {};
    if (scope === 'mine') params.mine = true;
    if (scope === 'delegated') params.delegated = true;
    api.get<Envelope<Task[]>>('/tasks', { params })
      .then((r) => setTasks(r.data.data ?? []))
      .catch((e) => { flash(apiError(e)); setTasks([]); });
  }, [scope]);

  useEffect(load, [load]);

  const grouped = useMemo(() => {
    const map = new Map<Bucket, Task[]>();
    for (const x of tasks ?? []) {
      const b = bucketOf(x);
      const arr = map.get(b) ?? [];
      arr.push(x);
      map.set(b, arr);
    }
    return map;
  }, [tasks]);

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
      <div className="m-chips anim-fade-up">
        <button className={scope === 'mine' ? 'm-chip on' : 'm-chip'} onClick={() => setScope('mine')}>
          {t('tasks.my_tasks')}
        </button>
        <button className={scope === 'delegated' ? 'm-chip on' : 'm-chip'} onClick={() => setScope('delegated')}>
          {t('tasks.delegated')}
        </button>
        <button className={scope === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setScope('all')}>
          {t('common.all')}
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
        BUCKET_ORDER.map((b) => {
          const list = grouped.get(b) ?? [];
          if (list.length === 0) return null;
          return (
            <div key={b}>
              <div className="m-section-h" style={b === 'late' ? { color: 'var(--warn)' } : undefined}>
                {t(BUCKET_LABEL_KEY[b])}
                <span className="c">{faNum(list.length)}</span>
              </div>
              <div className="m-list anim-stagger">
                {list.map((task) => (
                  <div className="m-row" key={task.id} style={{ alignItems: 'flex-start', paddingTop: 14, paddingBottom: 14 }}>
                    <button
                      className="m-icon-btn"
                      onClick={(e) => { e.stopPropagation(); void complete(task); }}
                      style={{
                        width: 22, height: 22, borderRadius: 3,
                        background: task.state === 'completed' ? 'var(--ok)' : 'var(--paper)',
                        borderColor: task.state === 'completed' ? 'var(--ok)' : 'var(--rule-strong)',
                        color: '#fff', marginTop: 1,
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
                      <div className="mr-s" style={{ display: 'flex', gap: 8, alignItems: 'center' }}>
                        {task.project ? (
                          <>
                            <span style={{ width: 6, height: 6, background: task.project.color, borderRadius: '50%' }} />
                            {task.project.title}
                          </>
                        ) : null}
                        {task.weight ? <span>· {t('tasks.weight', { n: faNum(task.weight) })}</span> : null}
                      </div>
                    </div>
                    {task.due_at ? (
                      <span className="mr-r" style={{ color: b === 'late' ? 'var(--warn)' : undefined, fontWeight: b === 'late' ? 600 : undefined }}>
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
        <MNewTaskSheet onClose={() => setCreateOpen(false)} onCreated={() => { setCreateOpen(false); load(); flash('وظیفه ساخته شد.'); }} flash={flash} />
      ) : null}

      {toast ? (
        <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>
          {toast}
        </div>
      ) : null}
    </>
  );
}

function MNewTaskSheet({ onClose, onCreated, flash }: {
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const [title, setTitle] = useState('');
  const [projects, setProjects] = useState<ProjectLite[]>([]);
  const [projectId, setProjectId] = useState<number | ''>('');
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<ProjectLite[]>>('/projects', { params: { status: 'active' } })
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  async function submit(): Promise<void> {
    if (!title.trim() || !projectId) return;
    setBusy(true);
    try {
      await api.post('/tasks', { title, project_id: projectId });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('tasks.new_task')}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-field">
            <label>عنوان وظیفه</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: طراحیِ صفحهٔ ورود" />
          </div>
          <div className="m-field">
            <label>پروژه</label>
            <select value={projectId} onChange={(e) => setProjectId(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب —</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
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
