import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonCards } from '@/components/Skeleton';
import { faNum } from '@/lib/format';

interface Project {
  id: number;
  title: string;
  description?: string | null;
  color: string;
  status: 'active' | 'archived';
  progress_percent: number;
  project_members_count?: number;
  tasks_count?: number;
}

export function MProjectsListPage() {
  const t = useT();
  const navigate = useNavigate();
  const [projects, setProjects] = useState<Project[] | null>(null);
  const [status, setStatus] = useState<'active' | 'archived'>('active');
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setProjects(null);
    api.get<Envelope<Project[]>>('/projects', { params: { status } })
      .then((r) => setProjects(r.data.data ?? []))
      .catch((e) => { flash(apiError(e)); setProjects([]); });
  }, [status]);

  useEffect(load, [load]);

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={status === 'active' ? 'm-chip on' : 'm-chip'} onClick={() => setStatus('active')}>
          {t('projects.status_active')}
        </button>
        <button className={status === 'archived' ? 'm-chip on' : 'm-chip'} onClick={() => setStatus('archived')}>
          {t('projects.status_archived')}
        </button>
      </div>

      {projects === null ? (
        <div style={{ padding: 14 }}><SkeletonCards count={4} /></div>
      ) : projects.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="projects" size={22} /></span>
          {t('projects.no_projects')}
        </div>
      ) : (
        <div className="m-pad anim-stagger">
          {projects.map((p) => (
            <div
              key={p.id}
              className="anim-fade-up"
              style={{
                background: 'var(--paper)',
                border: '1px solid var(--rule)',
                marginBottom: 11,
                cursor: 'pointer',
                overflow: 'hidden',
              }}
              onClick={() => navigate(`/projects/${p.id}`)}
            >
              <div style={{ height: 4, background: p.color }} />
              <div style={{ padding: 13 }}>
                <div style={{ fontSize: 14, fontWeight: 600, marginBottom: 5 }}>{p.title}</div>
                {p.description ? (
                  <div style={{
                    fontSize: 11.5, color: 'var(--ink-3)', lineHeight: 1.65,
                    overflow: 'hidden', display: '-webkit-box',
                    WebkitLineClamp: 2, WebkitBoxOrient: 'vertical',
                  }}>
                    {p.description}
                  </div>
                ) : null}
                <div style={{ display: 'flex', gap: 11, fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginTop: 9 }}>
                  <span>{faNum(p.project_members_count ?? 0)} عضو</span>
                  <span>{faNum(p.tasks_count ?? 0)} وظیفه</span>
                  <span style={{ marginInlineStart: 'auto', color: 'var(--ink-2)', fontWeight: 600 }}>
                    {faNum(Math.round(p.progress_percent))}٪
                  </span>
                </div>
                <div style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', marginTop: 8, position: 'relative', overflow: 'hidden' }}>
                  <div style={{
                    position: 'absolute', inset: 0, insetInlineEnd: 'auto',
                    width: `${p.progress_percent}%`,
                    background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)',
                  }} />
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label={t('projects.new_project')}>
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MNewProjectSheet onClose={() => setCreateOpen(false)} onCreated={(id) => {
          setCreateOpen(false); navigate(`/projects/${id}`);
        }} flash={flash} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

function MNewProjectSheet({ onClose, onCreated, flash }: {
  onClose: () => void;
  onCreated: (id: number) => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const [title, setTitle] = useState('');
  const [color, setColor] = useState('#2563eb');
  const [busy, setBusy] = useState(false);

  const COLORS = ['#2563eb', '#7c3aed', '#dc2626', '#ea580c', '#16a34a', '#0891b2', '#db2777'];

  async function submit(): Promise<void> {
    if (!title.trim()) return;
    setBusy(true);
    try {
      const r = await api.post<Envelope<{ id: number }>>('/projects', { title, color });
      if (r.data.data?.id) onCreated(r.data.data.id);
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('projects.new_project')}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-field">
            <label>عنوان پروژه</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: بازطراحی وب‌سایت" />
          </div>
          <div className="m-field">
            <label>رنگ</label>
            <div style={{ display: 'flex', gap: 9, flexWrap: 'wrap' }}>
              {COLORS.map((c) => (
                <button
                  key={c} type="button"
                  onClick={() => setColor(c)}
                  style={{
                    width: 34, height: 34, background: c, border: 'none', cursor: 'pointer',
                    outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2, borderRadius: 4,
                  }}
                />
              ))}
            </div>
          </div>
          <div style={{ padding: 14 }}>
            <button className="m-btn primary block" onClick={() => void submit()} disabled={busy || !title.trim()}>
              {busy ? t('common.saving') : t('common.create')}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
