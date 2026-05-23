import { useEffect, useMemo, useState, type FormEvent } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, initials } from '@/lib/format';

interface ProjectMemberRef { id: number; full_name: string }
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
  members?: ProjectMemberRef[];
  is_pinned: boolean;
  created_at?: string | null;
}
interface Group {
  id: number;
  title: string;
  color: string | null;
  projects_count: number;
}

const COLORS = ['#2563eb', '#16a34a', '#dc2626', '#d97706', '#7c3aed', '#0891b2'];

type Tab = 'mine' | 'all' | 'late' | 'archived';
type SortKey = 'due_close' | 'name' | 'created' | 'progress';
type ViewMode = 'grid' | 'list';

const SORT_LABEL: Record<SortKey, string> = {
  due_close: 'سررسید نزدیک‌تر',
  name: 'الفبایی',
  created: 'تاریخ ایجاد',
  progress: 'پیشرفت',
};

export function ProjectsListPage() {
  const navigate = useNavigate();
  const [projects, setProjects] = useState<Project[] | null>(null);
  const [groups, setGroups] = useState<Group[]>([]);
  const [tab, setTab] = useState<Tab>('mine');
  const [search, setSearch] = useState('');
  const [sortKey, setSortKey] = useState<SortKey>('due_close');
  const [sortOpen, setSortOpen] = useState(false);
  const [viewMode, setViewMode] = useState<ViewMode>('grid');
  const [filterOpen, setFilterOpen] = useState(false);
  const [pinnedOnly, setPinnedOnly] = useState(false);
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState<{ text: string; warn?: boolean } | null>(null);

  function flash(text: string, warn = false): void {
    setToast({ text, warn });
    window.setTimeout(() => setToast(null), 3000);
  }

  function load(): void {
    setProjects(null);
    const params: Record<string, string | number> = {};
    if (tab === 'archived') params.status = 'archived';
    else if (tab !== 'all') params.status = 'active';
    api
      .get<Envelope<Project[]>>('/projects', { params })
      .then((r) => setProjects(r.data.data ?? []))
      .catch((e) => { flash(apiError(e), true); setProjects([]); });
  }

  useEffect(load, [tab]);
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
    } catch (e) { flash(apiError(e), true); }
  }

  // محاسبهٔ معیارهای strip
  const stats = useMemo(() => {
    const all = projects ?? [];
    const active = all.filter((p) => p.status === 'active');
    const current = active.filter((p) => p.progress_percent > 0 && p.progress_percent < 100);
    // پروژهٔ «تأخیر» معیار: پیشرفت<۵۰٪ — تخمینِ ساده
    const late = active.filter((p) => p.progress_percent < 50 && (p.tasks_count ?? 0) > 0);
    const pending = active.filter((p) => p.progress_percent === 0);
    const done = all.filter((p) => p.progress_percent >= 100);
    return {
      total: all.length,
      active: active.length,
      current: current.length,
      late: late.length,
      pending: pending.length,
      done: done.length,
    };
  }, [projects]);

  // فیلتر و مرتب‌سازی
  const filtered = useMemo(() => {
    let list = [...(projects ?? [])];
    if (tab === 'late') list = list.filter((p) => p.progress_percent < 50 && (p.tasks_count ?? 0) > 0);
    if (search.trim()) {
      const q = search.toLowerCase().trim();
      list = list.filter((p) => p.title.toLowerCase().includes(q) || (p.description ?? '').toLowerCase().includes(q));
    }
    if (pinnedOnly) list = list.filter((p) => p.is_pinned);
    list.sort((a, b) => {
      if (a.is_pinned !== b.is_pinned) return a.is_pinned ? -1 : 1;
      if (sortKey === 'name') return a.title.localeCompare(b.title, 'fa');
      if (sortKey === 'progress') return b.progress_percent - a.progress_percent;
      if (sortKey === 'created') return new Date(b.created_at ?? 0).getTime() - new Date(a.created_at ?? 0).getTime();
      return 0;
    });
    return list;
  }, [projects, tab, search, sortKey, pinnedOnly]);

  return (
    <div className="dash wide projects-page" style={{
      display: 'grid', gridTemplateColumns: filterOpen ? '1fr 280px' : '1fr', gap: 16,
      minHeight: 'calc(100dvh - 64px)', alignItems: 'stretch',
    }}>
      <div>
      <div className="greet">
        <div className="gm">میزکار · پروژه‌ها</div>
        <h1>پروژه‌ها</h1>
      </div>

      {/* Stats strip */}
      <div className="stats-strip" style={{
        display: 'grid', gridTemplateColumns: 'repeat(5, 1fr)', gap: 10, marginBottom: 14,
      }}>
        <StatCell variant="accent" label="پروژه‌های فعال" value={faNum(stats.active)} sub={`از ${faNum(stats.total)}`} icon="projects" />
        <StatCell label="جاری" value={faNum(stats.current)} icon="clock" />
        <StatCell variant="warn" label="تأخیر / ریسک" value={faNum(stats.late)} icon="flag" />
        <StatCell label="منتظر" value={faNum(stats.pending)} icon="info" />
        <StatCell variant="ok" label="تکمیل‌شده" value={faNum(stats.done)} icon="check" />
      </div>

      {/* Toolbar */}
      <div className="toolbar2" style={{
        display: 'flex', gap: 8, alignItems: 'center', marginBottom: 10,
        padding: '8px 10px', background: 'var(--paper)', border: '1px solid var(--rule)',
      }}>
        <div className="tabs" style={{ display: 'flex', gap: 4 }}>
          {([
            ['mine', 'پروژه‌های من', stats.active],
            ['all', 'کل میزکار', stats.total],
            ['late', 'دارای تأخیر', stats.late],
            ['archived', 'آرشیو', 0],
          ] as const).map(([k, l, cnt]) => (
            <button key={k} onClick={() => setTab(k)}
              className={tab === k ? 'tab on' : 'tab'}
              style={{
                padding: '6px 11px', fontSize: 12, fontWeight: tab === k ? 600 : 400,
                background: tab === k ? 'var(--ink)' : 'transparent', color: tab === k ? '#fff' : 'var(--ink-2)',
                border: 'none', cursor: 'pointer', display: 'inline-flex', alignItems: 'center', gap: 6,
              }}>
              {l}
              {cnt > 0 ? (
                <span style={{
                  fontFamily: 'var(--mono)', fontSize: 10,
                  background: tab === k ? 'rgba(255,255,255,.18)' : 'var(--paper-2)',
                  padding: '1px 5px', borderRadius: 4,
                }}>{faNum(cnt)}</span>
              ) : null}
            </button>
          ))}
        </div>
        <div style={{ width: 1, height: 22, background: 'var(--rule)' }} />
        <div style={{ position: 'relative', flex: '0 0 auto', minWidth: 220 }}>
          <Icon name="search" size={12} />
          <input
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="جستجو در پروژه‌ها، کارفرما، عضو…"
            style={{
              width: '100%', border: '1px solid var(--rule)', background: 'var(--paper-2)',
              padding: '6px 9px 6px 28px', fontSize: 12, outline: 'none', fontFamily: 'var(--sans)',
            }}
          />
        </div>
        <div style={{ position: 'relative' }}>
          <button className="t-chip" onClick={() => setSortOpen((v) => !v)}
            style={{ display: 'inline-flex', alignItems: 'center', gap: 6, padding: '6px 9px', fontSize: 12, background: 'var(--paper-2)', border: '1px solid var(--rule)', cursor: 'pointer' }}>
            <Icon name="forward" size={11} />
            مرتب‌سازی: <b>{SORT_LABEL[sortKey]}</b>
          </button>
          {sortOpen ? (
            <div style={{
              position: 'absolute', insetInlineEnd: 0, top: '100%', marginTop: 4, zIndex: 20,
              background: 'var(--paper)', border: '1px solid var(--ink)', minWidth: 200,
              boxShadow: '0 10px 28px rgba(0,0,0,.10)',
            }}>
              {(Object.keys(SORT_LABEL) as SortKey[]).map((k) => (
                <button key={k} onClick={() => { setSortKey(k); setSortOpen(false); }}
                  style={{
                    width: '100%', padding: '8px 11px', textAlign: 'start', fontSize: 12,
                    background: sortKey === k ? 'var(--accent-soft)' : 'transparent',
                    border: 'none', borderBottom: '1px solid var(--rule-soft)', cursor: 'pointer',
                  }}>
                  {SORT_LABEL[k]}
                </button>
              ))}
            </div>
          ) : null}
        </div>
        <button className="t-chip" onClick={() => setFilterOpen((v) => !v)}
          style={{ display: 'inline-flex', alignItems: 'center', gap: 6, padding: '6px 9px', fontSize: 12, background: filterOpen ? 'var(--ink)' : 'var(--paper-2)', color: filterOpen ? '#fff' : 'var(--ink)', border: '1px solid ' + (filterOpen ? 'var(--ink)' : 'var(--rule)'), cursor: 'pointer' }}>
          <Icon name="flag" size={11} /> فیلتر
        </button>
        <div style={{ display: 'flex', gap: 0, border: '1px solid var(--rule)', background: 'var(--paper-2)' }}>
          <button onClick={() => setViewMode('grid')} title="نمای کارت"
            style={{ padding: '6px 9px', background: viewMode === 'grid' ? 'var(--ink)' : 'transparent', color: viewMode === 'grid' ? '#fff' : 'var(--ink-2)', border: 'none', cursor: 'pointer' }}>
            <Icon name="dashboard" size={11} />
          </button>
          <button onClick={() => setViewMode('list')} title="نمای فهرستی"
            style={{ padding: '6px 9px', background: viewMode === 'list' ? 'var(--ink)' : 'transparent', color: viewMode === 'list' ? '#fff' : 'var(--ink-2)', border: 'none', cursor: 'pointer' }}>
            <Icon name="menu" size={11} />
          </button>
        </div>
        <div style={{ flex: 1 }} />
        <button className="btn primary" onClick={() => setCreateOpen(true)}>
          <Icon name="plus" size={12} />پروژهٔ جدید
        </button>
      </div>

      {/* Filter chips */}
      {(pinnedOnly || search || tab === 'late') ? (
        <div style={{ display: 'flex', gap: 6, alignItems: 'center', marginBottom: 10, flexWrap: 'wrap' }}>
          <span style={{ fontSize: 11, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>فیلترها:</span>
          {tab === 'late' ? <FilterChip label="دارای تأخیر" onRemove={() => setTab('mine')} /> : null}
          {pinnedOnly ? <FilterChip label="فقط پین‌شده‌ها" onRemove={() => setPinnedOnly(false)} /> : null}
          {search.trim() ? <FilterChip label={`جستجو: ${search.trim()}`} onRemove={() => setSearch('')} /> : null}
          <button onClick={() => { setSearch(''); setPinnedOnly(false); if (tab === 'late') setTab('mine'); }}
            style={{ marginInlineStart: 'auto', fontSize: 11, color: 'var(--warn)', background: 'transparent', border: 'none', cursor: 'pointer', fontFamily: 'var(--sans)' }}>
            پاک‌کردن همه
          </button>
        </div>
      ) : null}

      {groups.length > 0 ? (
        <div className="gchips" style={{ marginBottom: 12 }}>
          {groups.map((g) => (
            <span className="gchip" key={g.id}>
              {g.title}<span className="gc">{faNum(g.projects_count)}</span>
            </span>
          ))}
        </div>
      ) : null}

      {projects === null ? (
        <SkeletonRows count={5} height={120} />
      ) : filtered.length === 0 ? (
        <div className="dcard-empty">پروژه‌ای با این فیلترها یافت نشد.</div>
      ) : viewMode === 'grid' ? (
        <div className="proj-grid anim-stagger" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(300px, 1fr))', gap: 14 }}>
          {filtered.map((p) => <RichProjectCard key={p.id} project={p} onOpen={() => navigate(`/projects/${p.id}`)} onTogglePin={() => void togglePin(p)} />)}
        </div>
      ) : (
        <div style={{ display: 'flex', flexDirection: 'column', gap: 6 }}>
          {filtered.map((p) => (
            <div key={p.id} onClick={() => navigate(`/projects/${p.id}`)}
              style={{ display: 'flex', alignItems: 'center', gap: 12, padding: '11px 14px', background: 'var(--paper)', border: '1px solid var(--rule)', cursor: 'pointer' }}>
              <span style={{ width: 6, height: 30, background: p.color, flex: '0 0 auto' }} />
              <div style={{ flex: 1 }}>
                <div style={{ fontWeight: 600, fontSize: 13.5 }}>{p.title}</div>
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10.5, color: 'var(--ink-3)', marginTop: 3 }}>
                  {faNum(p.tasks_count ?? 0)} وظیفه · {faNum(p.members_count ?? 0)} عضو · {p.type === 'advanced' ? 'پیشرفته' : 'ساده'}
                </div>
              </div>
              <div style={{ width: 120, height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
                <div style={{ position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${p.progress_percent}%`, background: p.progress_percent >= 80 ? 'var(--ok)' : p.progress_percent < 30 ? 'var(--warn)' : 'var(--accent)' }} />
              </div>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 12, color: 'var(--ink-2)', minWidth: 40, textAlign: 'end' }}>
                {faNum(Math.round(p.progress_percent))}٪
              </span>
              <button className={p.is_pinned ? 'pin-btn on' : 'pin-btn'} onClick={(e) => { e.stopPropagation(); void togglePin(p); }} aria-label="پین">
                <Icon name="star" size={13} fill={p.is_pinned} />
              </button>
            </div>
          ))}
        </div>
      )}
      </div>

      {filterOpen ? (
        <aside className="context-aside" style={{
          background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14,
          alignSelf: 'stretch', position: 'sticky', top: 14, height: 'calc(100dvh - 80px)', overflowY: 'auto',
          display: 'flex', flexDirection: 'column', gap: 12,
        }}>
          <div style={{ display: 'flex', alignItems: 'center', marginBottom: 12 }}>
            <h3 style={{ fontSize: 13, flex: 1 }}>فیلتر</h3>
            <button onClick={() => { setPinnedOnly(false); setSearch(''); }}
              style={{ fontSize: 11, color: 'var(--ink-3)', background: 'transparent', border: 'none', cursor: 'pointer' }}>
              بازنشانی
            </button>
          </div>

          <div style={{ marginBottom: 14 }}>
            <h4 style={{ fontSize: 11, color: 'var(--ink-3)', textTransform: 'uppercase', marginBottom: 6, letterSpacing: '.05em' }}>وضعیت</h4>
            <FilterRow label="فعال" count={stats.active} active={tab !== 'archived'} onClick={() => setTab('mine')} dotColor="var(--accent)" />
            <FilterRow label="دارای تأخیر" count={stats.late} active={tab === 'late'} onClick={() => setTab(tab === 'late' ? 'mine' : 'late')} dotColor="var(--warn)" />
            <FilterRow label="تکمیل‌شده" count={stats.done} active={false} onClick={() => undefined} dotColor="var(--ok)" />
            <FilterRow label="آرشیو" count={0} active={tab === 'archived'} onClick={() => setTab('archived')} dotColor="var(--rule-strong)" />
          </div>

          <div>
            <h4 style={{ fontSize: 11, color: 'var(--ink-3)', textTransform: 'uppercase', marginBottom: 6, letterSpacing: '.05em' }}>گزینه‌ها</h4>
            <FilterRow label="فقط پروژه‌های پین‌شده" count={null} active={pinnedOnly} onClick={() => setPinnedOnly((v) => !v)} dotColor={null} />
          </div>
        </aside>
      ) : null}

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

function StatCell({ label, value, sub, icon, variant }: {
  label: string; value: string; sub?: string; icon: string;
  variant?: 'accent' | 'warn' | 'ok';
}) {
  const colors = variant === 'accent' ? { bg: 'var(--accent-soft)', ink: 'var(--accent-ink)', border: 'var(--accent)' }
    : variant === 'warn' ? { bg: 'color-mix(in oklab, var(--warn) 12%, transparent)', ink: 'var(--warn)', border: 'var(--warn)' }
    : variant === 'ok' ? { bg: 'color-mix(in oklab, var(--ok) 12%, transparent)', ink: 'var(--ok)', border: 'var(--ok)' }
    : { bg: 'var(--paper)', ink: 'var(--ink)', border: 'var(--rule)' };

  return (
    <div className="ss-cell anim-fade-up" style={{
      background: colors.bg, border: `1px solid ${colors.border}`, padding: '11px 13px',
      display: 'flex', alignItems: 'center', gap: 10,
    }}>
      <div style={{ flex: 1 }}>
        <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>{label}</div>
        <div style={{ fontSize: 22, fontWeight: 700, color: colors.ink, lineHeight: 1.1, marginTop: 4 }}>
          {value}
          {sub ? <small style={{ fontSize: 11, color: 'var(--ink-3)', fontWeight: 400, marginInlineStart: 5 }}>{sub}</small> : null}
        </div>
      </div>
      <div style={{ color: colors.ink, opacity: .65 }}>
        <Icon name={icon} size={22} />
      </div>
    </div>
  );
}

function FilterChip({ label, onRemove }: { label: string; onRemove: () => void }) {
  return (
    <span style={{
      display: 'inline-flex', alignItems: 'center', gap: 5, padding: '4px 9px',
      background: 'var(--paper-2)', border: '1px solid var(--rule)', fontSize: 11, fontFamily: 'var(--sans)',
    }}>
      {label}
      <button onClick={onRemove} style={{ background: 'transparent', border: 'none', cursor: 'pointer', color: 'var(--ink-3)', display: 'inline-flex' }}>
        <Icon name="close" size={9} />
      </button>
    </span>
  );
}

function FilterRow({ label, count, active, onClick, dotColor }: {
  label: string; count: number | null; active: boolean; onClick: () => void; dotColor: string | null;
}) {
  return (
    <div onClick={onClick} style={{
      display: 'flex', alignItems: 'center', gap: 8, padding: '6px 0',
      cursor: 'pointer', fontSize: 12.5,
    }}>
      <span style={{
        width: 14, height: 14, border: '1.5px solid ' + (active ? 'var(--ink)' : 'var(--rule-strong)'),
        background: active ? 'var(--ink)' : 'transparent', position: 'relative', flex: '0 0 auto',
      }}>
        {active ? <span style={{ position: 'absolute', insetInlineStart: 2, top: 0, color: '#fff', fontSize: 10, lineHeight: 1 }}>✓</span> : null}
      </span>
      {dotColor ? <span style={{ width: 8, height: 8, background: dotColor, flex: '0 0 auto' }} /> : null}
      <span style={{ flex: 1, color: 'var(--ink)' }}>{label}</span>
      {count !== null ? <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>{faNum(count)}</span> : null}
    </div>
  );
}

function RichProjectCard({ project, onOpen, onTogglePin }: {
  project: Project;
  onOpen: () => void;
  onTogglePin: () => void;
}) {
  const isLate = project.progress_percent < 50 && (project.tasks_count ?? 0) > 0 && project.status === 'active';
  const isDone = project.progress_percent >= 100;

  return (
    <article className="pcard anim-fade-up" style={{
      background: 'var(--paper)', border: '1px solid var(--rule)', overflow: 'hidden', position: 'relative',
      display: 'flex', flexDirection: 'column',
    }}>
      <div style={{ height: 4, background: project.color, flex: '0 0 auto' }} />
      <div onClick={onOpen} style={{ padding: '13px 14px 10px', cursor: 'pointer', flex: 1 }}>
        <div style={{ display: 'flex', alignItems: 'flex-start', gap: 8, marginBottom: 5 }}>
          <div style={{ flex: 1 }}>
            <div style={{ fontWeight: 600, fontSize: 14, marginBottom: 3 }}>{project.title}</div>
            <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', display: 'flex', gap: 6 }}>
              <span>{faNum(project.tasks_count ?? 0)} وظیفه</span>
              <span>·</span>
              <span>{faNum(project.members_count ?? 0)} عضو</span>
              <span>·</span>
              <span style={{ color: 'var(--accent-ink)', fontWeight: 500 }}>
                {project.type === 'advanced' ? 'پیشرفته' : 'ساده'}
              </span>
            </div>
          </div>
        </div>

        {project.description ? (
          <div style={{
            fontSize: 11.5, color: 'var(--ink-3)', lineHeight: 1.65, marginBottom: 9,
            overflow: 'hidden', display: '-webkit-box', WebkitLineClamp: 2, WebkitBoxOrient: 'vertical',
          }}>
            {project.description}
          </div>
        ) : null}

        <div style={{ display: 'flex', alignItems: 'center', gap: 7, marginBottom: 7 }}>
          <span style={{
            display: 'inline-flex', alignItems: 'center', gap: 4, padding: '2px 7px',
            background: isLate ? 'color-mix(in oklab, var(--warn) 12%, transparent)'
              : isDone ? 'color-mix(in oklab, var(--ok) 12%, transparent)'
              : 'var(--paper-2)',
            color: isLate ? 'var(--warn)' : isDone ? 'var(--ok)' : 'var(--ink-2)',
            fontSize: 10.5, fontFamily: 'var(--sans)',
          }}>
            <span style={{
              width: 6, height: 6, borderRadius: '50%',
              background: isLate ? 'var(--warn)' : isDone ? 'var(--ok)' : 'var(--accent)',
            }} />
            {isLate ? 'دارای تأخیر' : isDone ? 'تکمیل‌شده' : 'در جریان'}
          </span>
          <div style={{ flex: 1 }} />
          <span style={{ fontFamily: 'var(--mono)', fontSize: 12.5, fontWeight: 600 }}>
            {faNum(Math.round(project.progress_percent))}٪
            <small style={{ fontSize: 9.5, color: 'var(--ink-3)', fontWeight: 400, marginInlineStart: 3 }}>تکمیل</small>
          </span>
        </div>

        <div style={{ height: 6, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
          <div style={{
            position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${project.progress_percent}%`,
            background: isDone ? 'var(--ok)' : isLate ? 'var(--warn)' : 'var(--accent)',
            transition: 'width 600ms ease',
          }} />
        </div>
      </div>

      <div style={{
        display: 'flex', alignItems: 'center', gap: 8, padding: '8px 12px',
        borderTop: '1px solid var(--rule-soft)', background: 'var(--paper-2)',
      }}>
        <div style={{ display: 'flex', gap: -4 }}>
          {(project.members ?? []).slice(0, 4).map((m, i) => (
            <span key={m.id} style={{
              width: 22, height: 22, borderRadius: '50%', background: 'var(--paper)',
              border: '1px solid var(--rule)', display: 'inline-grid', placeItems: 'center',
              fontSize: 9, fontWeight: 600, color: 'var(--ink-2)', marginInlineStart: i > 0 ? -6 : 0,
            }}>{initials(m.full_name)}</span>
          ))}
          {(project.members_count ?? 0) > 4 ? (
            <span style={{
              width: 22, height: 22, borderRadius: '50%', background: 'var(--paper-sunk)',
              border: '1px solid var(--rule)', display: 'inline-grid', placeItems: 'center',
              fontSize: 9, fontWeight: 600, color: 'var(--ink-3)', marginInlineStart: -6,
            }}>+{faNum((project.members_count ?? 0) - 4)}</span>
          ) : null}
        </div>
        <div style={{ flex: 1 }} />
        <button onClick={(e) => { e.stopPropagation(); onTogglePin(); }} aria-label="پین"
          className={project.is_pinned ? 'pin-btn on' : 'pin-btn'}
          style={{
            width: 26, height: 26, border: '1px solid var(--rule)', cursor: 'pointer',
            background: project.is_pinned ? 'var(--accent-soft)' : 'var(--paper)',
            color: project.is_pinned ? 'var(--accent-ink)' : 'var(--ink-3)',
            display: 'inline-grid', placeItems: 'center',
          }}>
          <Icon name="star" size={12} fill={project.is_pinned} />
        </button>
      </div>
    </article>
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
          <button type="submit" className="btn primary" disabled={busy || !title.trim()} aria-busy={busy}>
            {busy ? 'در حال ساخت…' : 'ساخت پروژه'}
          </button>
        </div>
      </form>
    </div>
  );
}
