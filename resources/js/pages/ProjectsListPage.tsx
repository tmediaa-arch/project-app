import { useEffect, useState, type FormEvent } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { faNum } from '@/lib/format';

interface Project {
  id: number;
  title: string;
  description: string | null;
  color: string;
  type: string;
  status: string;
  progress_percent: number;
  members_count?: number;
  tasks_count?: number;
  is_pinned: boolean;
}
interface Group {
  id: number;
  title: string;
  color: string | null;
  projects_count: number;
}

const COLORS = ['#2563eb', '#16a34a', '#dc2626', '#d97706', '#7c3aed', '#0891b2'];

export function ProjectsListPage() {
  const navigate = useNavigate();
  const [projects, setProjects] = useState<Project[] | null>(null);
  const [groups, setGroups] = useState<Group[]>([]);
  const [status, setStatus] = useState<'all' | 'active' | 'archived'>('active');
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState<{ text: string; warn?: boolean } | null>(null);

  function flash(text: string, warn = false): void {
    setToast({ text, warn });
    window.setTimeout(() => setToast(null), 3000);
  }

  function load(): void {
    setProjects(null);
    const params = status === 'all' ? {} : { status };
    api
      .get<Envelope<Project[]>>('/projects', { params })
      .then((r) => setProjects(r.data.data ?? []))
      .catch((e) => { flash(apiError(e), true); setProjects([]); });
  }

  useEffect(load, [status]);
  useEffect(() => {
    api.get<Envelope<Group[]>>('/project-groups')
      .then((r) => setGroups(r.data.data ?? []))
      .catch(() => setGroups([]));
  }, []);

  async function togglePin(p: Project): Promise<void> {
    try {
      if (p.is_pinned) await api.delete(`/projects/${p.id}/pin`);
      else await api.post(`/projects/${p.id}/pin`);
      setProjects((list) =>
        (list ?? []).map((x) => (x.id === p.id ? { ...x, is_pinned: !x.is_pinned } : x)),
      );
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  return (
    <div className="dash">
      <div className="greet">
        <div className="gm">میزکار · پروژه‌ها</div>
        <h1>پروژه‌ها</h1>
      </div>

      <div className="toolbar-row">
        <div className="seg">
          <button className={status === 'active' ? 'on' : ''} onClick={() => setStatus('active')}>فعال</button>
          <button className={status === 'archived' ? 'on' : ''} onClick={() => setStatus('archived')}>آرشیو</button>
          <button className={status === 'all' ? 'on' : ''} onClick={() => setStatus('all')}>همه</button>
        </div>
        <div style={{ flex: 1 }} />
        <button className="btn primary" onClick={() => setCreateOpen(true)}>
          <Icon name="plus" size={12} />پروژهٔ جدید
        </button>
      </div>

      {groups.length > 0 ? (
        <div className="gchips">
          {groups.map((g) => (
            <span className="gchip" key={g.id}>
              {g.title}<span className="gc">{faNum(g.projects_count)}</span>
            </span>
          ))}
        </div>
      ) : null}

      {projects === null ? (
        <div className="screen-center"><div className="spinner" /></div>
      ) : projects.length === 0 ? (
        <div className="dcard-empty">پروژه‌ای در این نما وجود ندارد.</div>
      ) : (
        <div className="proj-grid">
          {projects.map((p) => (
            <div className="pcard" key={p.id}>
              <div className="ptag" style={{ background: p.color }} />
              <div className="pcard-b" onClick={() => navigate(`/projects/${p.id}`)}>
                <div className="pcard-t">{p.title}</div>
                {p.description ? <div className="pcard-d">{p.description}</div> : null}
                <div className="pcard-meta">
                  <span>{faNum(p.tasks_count ?? 0)} وظیفه</span>
                  <span>{faNum(p.members_count ?? 0)} عضو</span>
                  <span>{p.type === 'advanced' ? 'پیشرفته' : 'ساده'}</span>
                </div>
                <div className="bar pcard-bar">
                  <i
                    className={p.progress_percent >= 100 ? 'ok' : ''}
                    style={{ width: `${Math.min(100, p.progress_percent)}%` }}
                  />
                </div>
              </div>
              <div className="pcard-f">
                <span className={`pstatus ${p.status}`}>
                  {p.status === 'archived' ? 'آرشیو' : `${faNum(Math.round(p.progress_percent))}٪ پیشرفت`}
                </span>
                <button
                  className={p.is_pinned ? 'pin-btn on' : 'pin-btn'}
                  onClick={() => void togglePin(p)}
                  aria-label="پین"
                >
                  <Icon name="star" size={13} fill={p.is_pinned} />
                </button>
              </div>
            </div>
          ))}
        </div>
      )}

      {createOpen ? (
        <CreateProjectModal
          onClose={() => setCreateOpen(false)}
          onCreated={(id) => { setCreateOpen(false); navigate(`/projects/${id}`); }}
        />
      ) : null}
      {toast ? <div className={toast.warn ? 'toast warn' : 'toast'}>{toast.text}</div> : null}
    </div>
  );
}

function CreateProjectModal({ onClose, onCreated }: { onClose: () => void; onCreated: (id: number) => void }) {
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [color, setColor] = useState(COLORS[0]);
  const [type, setType] = useState<'simple' | 'advanced'>('simple');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const r = await api.post<Envelope<{ id: number }>>('/projects', {
        title, description: description || null, color, type,
      });
      const id = r.data.data?.id;
      if (id) onCreated(id);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>پروژهٔ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>عنوان پروژه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} autoFocus /></div>
          <div className="fld"><label>توضیحات</label>
            <input type="text" value={description} onChange={(e) => setDescription(e.target.value)} /></div>
          <div className="fld"><label>رنگ پروژه</label>
            <div className="swrow">
              {COLORS.map((c) => (
                <button key={c} type="button" className={color === c ? 'swatch on' : 'swatch'}
                  style={{ background: c }} onClick={() => setColor(c)} />
              ))}
            </div>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}><label>نوع پروژه</label>
            <div className="seg">
              <button type="button" className={type === 'simple' ? 'on' : ''} onClick={() => setType('simple')}>ساده</button>
              <button type="button" className={type === 'advanced' ? 'on' : ''} onClick={() => setType('advanced')}>پیشرفته</button>
            </div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim()}>
            {busy ? 'در حال ساخت…' : 'ساخت پروژه'}
          </button>
        </div>
      </form>
    </div>
  );
}
