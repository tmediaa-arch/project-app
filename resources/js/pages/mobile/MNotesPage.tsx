import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface Note {
  id: number; title: string; body: string | null; color: string | null;
  state: 'active' | 'archived' | 'deleted';
  image_url?: string | null;
  created_at: string | null;
}

export function MNotesPage() {
  const t = useT();
  const [notes, setNotes] = useState<Note[] | null>(null);
  const [state, setState] = useState<'active' | 'archived' | 'deleted'>('active');
  const [search, setSearch] = useState('');
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setNotes(null);
    api.get<Envelope<Note[]>>('/notes', { params: { state, search: search || undefined } })
      .then((r) => setNotes(r.data.data ?? []))
      .catch((e) => { flash(apiError(e)); setNotes([]); });
  }, [state, search]);

  useEffect(() => {
    const tid = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(tid);
  }, [load, search]);

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={state === 'active' ? 'm-chip on' : 'm-chip'} onClick={() => setState('active')}>
          {t('notes.all_notes')}
        </button>
        <button className={state === 'archived' ? 'm-chip on' : 'm-chip'} onClick={() => setState('archived')}>
          {t('notes.archive')}
        </button>
        <button className={state === 'deleted' ? 'm-chip on' : 'm-chip'} onClick={() => setState('deleted')}>
          {t('notes.trash')}
        </button>
      </div>

      <div className="m-field">
        <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder={t('notes.placeholder_search')} />
      </div>

      {notes === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={4} height={80} /></div>
      ) : notes.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="notes" size={22} /></span>
          {t('common.empty')}
        </div>
      ) : (
        <div className="m-pad anim-stagger">
          {notes.map((n) => (
            <div
              key={n.id}
              className="anim-fade-up"
              style={{
                background: n.color || 'var(--paper)',
                border: '1px solid var(--rule)',
                marginBottom: 11,
                padding: 13,
                cursor: 'pointer',
              }}
            >
              {n.image_url ? (
                <img src={n.image_url} alt={n.title} style={{ width: '100%', height: 140, objectFit: 'cover', marginBottom: 10 }} />
              ) : null}
              <div style={{ fontSize: 14, fontWeight: 600, marginBottom: 5 }}>{n.title}</div>
              {n.body ? (
                <div style={{
                  fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.7, whiteSpace: 'pre-line',
                  display: '-webkit-box', WebkitLineClamp: 4, WebkitBoxOrient: 'vertical', overflow: 'hidden',
                }}>
                  {n.body}
                </div>
              ) : null}
              <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginTop: 8 }}>
                {faRelative(n.created_at)}
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label="یادداشت جدید">
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MNewNoteSheet onClose={() => setCreateOpen(false)} onCreated={() => { setCreateOpen(false); load(); flash('یادداشت ساخته شد.'); }} flash={flash} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

function MNewNoteSheet({ onClose, onCreated, flash }: {
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const [title, setTitle] = useState('');
  const [body, setBody] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    setBusy(true);
    try {
      await api.post('/notes', { title, body: body || null });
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
          <h3>یادداشتِ تازه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field">
            <label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder={t('notes.placeholder_title')} />
          </div>
          <div className="m-field">
            <label>متن</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={5} placeholder={t('notes.placeholder_body')} />
          </div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim()}>
              {busy ? t('common.saving') : t('notes.save')}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
