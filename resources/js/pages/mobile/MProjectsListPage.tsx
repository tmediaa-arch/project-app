import { useCallback, useEffect, useState, type FormEvent } from 'react';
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
  is_pinned?: boolean;
}

export function MProjectsListPage() {
  const t = useT();
  const navigate = useNavigate();
  const [projects, setProjects] = useState<Project[] | null>(null);
  const [status, setStatus] = useState<'active' | 'archived'>('active');
  const [createOpen, setCreateOpen] = useState(false);
  const [actionFor, setActionFor] = useState<Project | null>(null);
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

  async function pin(p: Project): Promise<void> {
    try {
      if (p.is_pinned) await api.delete(`/projects/${p.id}/pin`);
      else await api.post(`/projects/${p.id}/pin`);
      load();
      setActionFor(null);
      flash(p.is_pinned ? 'پین برداشته شد.' : 'پین شد.');
    } catch (e) { flash(apiError(e)); }
  }

  async function archive(p: Project): Promise<void> {
    if (!window.confirm(`«${p.title}» بایگانی شود؟`)) return;
    try {
      await api.post(`/projects/${p.id}/archive`);
      load(); setActionFor(null); flash('بایگانی شد.');
    } catch (e) { flash(apiError(e)); }
  }

  // مرتب‌سازی: پین‌شده‌ها در بالا
  const sorted = [...(projects ?? [])].sort((a, b) => {
    if (a.is_pinned && !b.is_pinned) return -1;
    if (!a.is_pinned && b.is_pinned) return 1;
    return 0;
  });

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={status === 'active' ? 'm-chip on' : 'm-chip'} onClick={() => setStatus('active')}>
          {t('projects.status_active')}
        </button>
        <button className={status === 'archived' ? 'm-chip on' : 'm-chip'} onClick={() => setStatus('archived')}>
          {t('projects.status_archived')}
        </button>
        <button className="m-chip" onClick={() => navigate('/import')} style={{ marginInlineStart: 'auto' }}>
          <Icon name="import" size={11} /> ورودِ Trello
        </button>
      </div>

      {projects === null ? (
        <div style={{ padding: 14 }}><SkeletonCards count={4} /></div>
      ) : sorted.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="projects" size={22} /></span>
          {t('projects.no_projects')}
        </div>
      ) : (
        <div className="m-pad anim-stagger">
          {sorted.map((p) => (
            <div
              key={p.id}
              className="anim-fade-up"
              style={{
                background: 'var(--paper)',
                border: '1px solid var(--rule)',
                marginBottom: 11,
                overflow: 'hidden',
                position: 'relative',
              }}
            >
              <div style={{ height: 4, background: p.color }} />
              {p.is_pinned ? (
                <span style={{
                  position: 'absolute', top: 11, insetInlineEnd: 11,
                  color: 'oklch(0.50 0.12 80)',
                }}>
                  <Icon name="pin" size={14} fill />
                </span>
              ) : null}
              <div style={{ padding: 13, cursor: 'pointer' }} onClick={() => navigate(`/projects/${p.id}`)}>
                <div style={{ fontSize: 14, fontWeight: 600, marginBottom: 5, paddingInlineEnd: p.is_pinned ? 24 : 0 }}>{p.title}</div>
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
              <div style={{ display: 'flex', borderTop: '1px solid var(--rule-soft)', background: 'var(--paper-2)' }}>
                <button onClick={() => navigate(`/projects/${p.id}`)}
                  style={{ flex: 1, padding: '9px 0', fontSize: 11.5, background: 'none', border: 'none', cursor: 'pointer', color: 'var(--ink-2)' }}>
                  بُرد
                </button>
                <button onClick={() => void pin(p)}
                  style={{ flex: 1, padding: '9px 0', fontSize: 11.5, background: 'none', border: 'none', borderInlineStart: '1px solid var(--rule-soft)', cursor: 'pointer', color: p.is_pinned ? 'oklch(0.50 0.12 80)' : 'var(--ink-2)' }}>
                  <Icon name="pin" size={12} fill={p.is_pinned} /> {p.is_pinned ? 'پین‌شده' : 'پین'}
                </button>
                <button onClick={() => setActionFor(p)}
                  style={{ flex: 1, padding: '9px 0', fontSize: 11.5, background: 'none', border: 'none', borderInlineStart: '1px solid var(--rule-soft)', cursor: 'pointer', color: 'var(--ink-2)' }}>
                  <Icon name="more" size={12} /> بیشتر
                </button>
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

      {actionFor ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setActionFor(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dbody">
              <div className="m-list">
                <div className="m-row" onClick={() => { setActionFor(null); navigate(`/projects/${actionFor.id}`); }}>
                  <span className="mr-ic"><Icon name="projects" size={16} /></span>
                  <div className="mr-x"><div className="mr-t">بازکردن بُرد</div></div>
                </div>
                <div className="m-row" onClick={() => void pin(actionFor)}>
                  <span className="mr-ic"><Icon name="pin" size={16} /></span>
                  <div className="mr-x"><div className="mr-t">{actionFor.is_pinned ? 'برداشتنِ پین' : 'پین کردن'}</div></div>
                </div>
                <div className="m-row" onClick={() => void archive(actionFor)} style={{ color: 'var(--warn)' }}>
                  <span className="mr-ic" style={{ color: 'var(--warn)' }}><Icon name="archive" size={16} /></span>
                  <div className="mr-x"><div className="mr-t" style={{ color: 'var(--warn)' }}>بایگانی</div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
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
  const [description, setDescription] = useState('');
  const [color, setColor] = useState('#2563eb');
  const [type, setType] = useState<'simple' | 'advanced'>('simple');
  const [busy, setBusy] = useState(false);

  const COLORS = ['#2563eb', '#7c3aed', '#dc2626', '#ea580c', '#16a34a', '#0891b2', '#db2777'];

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    setBusy(true);
    try {
      const r = await api.post<Envelope<{ id: number }>>('/projects', { title, description: description || null, color, type });
      if (r.data.data?.id) onCreated(r.data.data.id);
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('projects.new_project')}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field">
            <label>عنوان پروژه</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: بازطراحی وب‌سایت" />
          </div>
          <div className="m-field">
            <label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={3} />
          </div>
          <div className="m-field">
            <label>نوع</label>
            <div style={{ display: 'flex', gap: 8 }}>
              <button type="button" className={type === 'simple' ? 'm-chip on' : 'm-chip'} onClick={() => setType('simple')}>ساده</button>
              <button type="button" className={type === 'advanced' ? 'm-chip on' : 'm-chip'} onClick={() => setType('advanced')}>پیشرفته</button>
            </div>
          </div>
          <div className="m-field">
            <label>رنگ</label>
            <div style={{ display: 'flex', gap: 9, flexWrap: 'wrap' }}>
              {COLORS.map((c) => (
                <button key={c} type="button" onClick={() => setColor(c)}
                  style={{
                    width: 34, height: 34, background: c, border: 'none', cursor: 'pointer',
                    outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2, borderRadius: 4,
                  }} />
              ))}
            </div>
          </div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim()}>
              {busy ? t('common.saving') : t('common.create')}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
