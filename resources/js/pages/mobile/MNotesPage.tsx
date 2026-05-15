import { useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface ChecklistItem { id: number; text: string; is_done: boolean }
interface NoteLabel { id: number; title: string; color: string }
interface Note {
  id: number;
  title: string;
  body: string | null;
  color: string | null;
  state: 'active' | 'archived' | 'deleted';
  image_url?: string | null;
  checklist_items?: ChecklistItem[];
  labels?: NoteLabel[];
  created_at: string | null;
}

const PALETTE = ['', '#fefce8', '#f0fdf4', '#eff6ff', '#fdf2f8', '#faf5ff'];

export function MNotesPage() {
  const t = useT();
  const [notes, setNotes] = useState<Note[] | null>(null);
  const [labels, setLabels] = useState<NoteLabel[]>([]);
  const [activeLabel, setActiveLabel] = useState<number | null>(null);
  const [state, setState] = useState<'active' | 'archived' | 'deleted'>('active');
  const [search, setSearch] = useState('');
  const [openNote, setOpenNote] = useState<Note | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [labelMgrOpen, setLabelMgrOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setNotes(null);
    api.get<Envelope<Note[]>>('/notes', {
      params: { state, search: search || undefined, label_id: activeLabel ?? undefined },
    })
      .then((r) => setNotes(r.data.data ?? []))
      .catch(() => setNotes([]));
  }, [state, search, activeLabel]);

  useEffect(() => {
    const tid = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(tid);
  }, [load, search]);

  const loadLabels = useCallback(() => {
    api.get<Envelope<NoteLabel[]>>('/note-labels')
      .then((r) => setLabels(r.data.data ?? []))
      .catch(() => setLabels([]));
  }, []);

  useEffect(loadLabels, [loadLabels]);

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={state === 'active' ? 'm-chip on' : 'm-chip'} onClick={() => { setState('active'); setActiveLabel(null); }}>
          <Icon name="notes" size={11} /> {t('notes.all_notes')}
        </button>
        <button className={state === 'archived' ? 'm-chip on' : 'm-chip'} onClick={() => setState('archived')}>
          {t('notes.archive')}
        </button>
        <button className={state === 'deleted' ? 'm-chip on' : 'm-chip'} onClick={() => setState('deleted')}>
          {t('notes.trash')}
        </button>
        <span style={{ width: 1, background: 'var(--rule)', alignSelf: 'stretch', margin: '0 4px' }} />
        {labels.map((l) => (
          <button key={l.id}
            className={activeLabel === l.id ? 'm-chip on' : 'm-chip'}
            onClick={() => setActiveLabel(activeLabel === l.id ? null : l.id)}>
            <span style={{ width: 8, height: 8, borderRadius: '50%', background: l.color, flex: '0 0 auto' }} />
            {l.title}
          </button>
        ))}
        <button className="m-chip" onClick={() => setLabelMgrOpen(true)}>
          <Icon name="plus" size={11} /> برچسب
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
                cursor: 'pointer',
                overflow: 'hidden',
              }}
              onClick={() => setOpenNote(n)}
            >
              {n.image_url ? (
                <img src={n.image_url} alt={n.title} style={{ width: '100%', height: 140, objectFit: 'cover' }} />
              ) : null}
              <div style={{ padding: 13 }}>
                {(n.labels ?? []).length > 0 ? (
                  <div style={{ display: 'flex', flexWrap: 'wrap', gap: 4, marginBottom: 6 }}>
                    {(n.labels ?? []).map((l) => (
                      <span key={l.id} style={{
                        background: l.color, color: '#fff',
                        fontFamily: 'var(--mono)', fontSize: 9, padding: '1px 7px',
                      }}>
                        {l.title}
                      </span>
                    ))}
                  </div>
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
                {(n.checklist_items ?? []).length > 0 ? (
                  <div style={{ marginTop: 8 }}>
                    {(n.checklist_items ?? []).slice(0, 3).map((it) => (
                      <div key={it.id} style={{
                        fontSize: 12, padding: '2px 0', display: 'flex', gap: 6, alignItems: 'center',
                        color: it.is_done ? 'var(--ink-3)' : 'var(--ink-2)',
                        textDecoration: it.is_done ? 'line-through' : 'none',
                      }}>
                        <span style={{ width: 11, height: 11, border: '1.5px solid', borderColor: it.is_done ? 'var(--ok)' : 'var(--rule-strong)', background: it.is_done ? 'var(--ok)' : 'transparent' }} />
                        {it.text}
                      </div>
                    ))}
                  </div>
                ) : null}
                <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginTop: 8 }}>
                  {faRelative(n.created_at)}
                </div>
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
        <MNoteSheet
          labels={labels}
          onClose={() => setCreateOpen(false)}
          onSaved={() => { setCreateOpen(false); load(); flash('یادداشت ساخته شد.'); }}
          flash={flash}
        />
      ) : null}

      {openNote ? (
        <MNoteSheet
          note={openNote}
          labels={labels}
          onClose={() => setOpenNote(null)}
          onSaved={() => { setOpenNote(null); load(); flash('یادداشت ذخیره شد.'); }}
          flash={flash}
        />
      ) : null}

      {labelMgrOpen ? (
        <MLabelManagerSheet
          labels={labels}
          onClose={() => setLabelMgrOpen(false)}
          onChanged={loadLabels}
          flash={flash}
        />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

/* ───────────── Note Create/Edit Sheet ───────────── */

function MNoteSheet({ note, labels, onClose, onSaved, flash }: {
  note?: Note;
  labels: NoteLabel[];
  onClose: () => void;
  onSaved: () => void;
  flash: (t: string) => void;
}) {
  const t = useT();
  const isEdit = note !== undefined;
  const [title, setTitle] = useState(note?.title ?? '');
  const [body, setBody] = useState(note?.body ?? '');
  const [color, setColor] = useState(note?.color ?? '');
  const [imageUrl, setImageUrl] = useState(note?.image_url ?? '');
  const [items, setItems] = useState<ChecklistItem[]>(note?.checklist_items ?? []);
  const [attachedLabels, setAttachedLabels] = useState<NoteLabel[]>(note?.labels ?? []);
  const [newItem, setNewItem] = useState('');
  const [busy, setBusy] = useState(false);
  const imgRef = useRef<HTMLInputElement | null>(null);

  async function save(): Promise<void> {
    if (!title.trim()) return;
    setBusy(true);
    try {
      if (isEdit) {
        await api.put(`/notes/${note!.id}`, { title, body: body || null, color: color || null });
      } else {
        await api.post('/notes', {
          title, body: body || null, color: color || null,
          checklist_items: items.map((i) => i.text),
        });
      }
      onSaved();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function uploadImage(file: File): Promise<void> {
    if (!isEdit) {
      flash('ابتدا یادداشت را ذخیره کنید، سپس تصویر بارگذاری شود.');
      return;
    }
    const fd = new FormData();
    fd.append('file', file);
    try {
      const r = await api.post<Envelope<Note>>(`/notes/${note!.id}/image`, fd);
      if (r.data.data?.image_url) setImageUrl(r.data.data.image_url);
    } catch (e) { flash(apiError(e)); }
  }

  async function removeImage(): Promise<void> {
    if (!isEdit) return;
    try {
      await api.delete(`/notes/${note!.id}/image`);
      setImageUrl('');
    } catch (e) { flash(apiError(e)); }
  }

  async function toggleLabel(l: NoteLabel): Promise<void> {
    if (!isEdit) return;
    const has = attachedLabels.some((x) => x.id === l.id);
    try {
      if (has) {
        await api.delete(`/notes/${note!.id}/labels/${l.id}`);
        setAttachedLabels((arr) => arr.filter((x) => x.id !== l.id));
      } else {
        await api.post(`/notes/${note!.id}/labels`, { label_id: l.id });
        setAttachedLabels((arr) => [...arr, l]);
      }
    } catch (e) { flash(apiError(e)); }
  }

  async function toggleCheck(item: ChecklistItem): Promise<void> {
    setItems((arr) => arr.map((c) => c.id === item.id ? { ...c, is_done: !c.is_done } : c));
    if (isEdit) {
      try { await api.put(`/notes/${note!.id}/checklist/${item.id}`, { is_done: !item.is_done }); }
      catch (e) { flash(apiError(e)); }
    }
  }

  async function addCheck(): Promise<void> {
    if (!newItem.trim()) return;
    if (isEdit) {
      try {
        const r = await api.post<Envelope<ChecklistItem>>(`/notes/${note!.id}/checklist`, { text: newItem });
        if (r.data.data) setItems((arr) => [...arr, r.data.data!]);
      } catch (e) { flash(apiError(e)); }
    } else {
      setItems((arr) => [...arr, { id: -Date.now(), text: newItem, is_done: false }]);
    }
    setNewItem('');
  }

  async function archive(): Promise<void> {
    if (!isEdit) return;
    try {
      await api.post(`/notes/${note!.id}/archive`);
      onSaved();
    } catch (e) { flash(apiError(e)); }
  }

  async function remove(): Promise<void> {
    if (!isEdit) return;
    if (!window.confirm('حذف این یادداشت؟')) return;
    try {
      await api.delete(`/notes/${note!.id}`);
      onSaved();
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '94dvh', background: color || 'var(--paper)' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{isEdit ? 'ویرایش یادداشت' : 'یادداشتِ تازه'}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          {imageUrl ? (
            <div style={{ position: 'relative' }}>
              <img src={imageUrl} alt="" style={{ width: '100%', maxHeight: 220, objectFit: 'cover' }} />
              <button onClick={() => void removeImage()} style={{
                position: 'absolute', top: 9, insetInlineEnd: 9, width: 30, height: 30,
                borderRadius: '50%', background: 'rgba(0,0,0,.6)', color: '#fff', border: 'none', cursor: 'pointer',
              }}>
                <Icon name="trash" size={13} />
              </button>
            </div>
          ) : null}
          <div className="m-field">
            <label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder={t('notes.placeholder_title')} />
          </div>
          <div className="m-field">
            <label>متن</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={5} placeholder={t('notes.placeholder_body')} />
          </div>

          <div className="m-section-h">رنگ</div>
          <div style={{ display: 'flex', gap: 9, padding: '0 14px 14px' }}>
            {PALETTE.map((c) => (
              <button key={c || 'none'} type="button" onClick={() => setColor(c)}
                style={{
                  width: 36, height: 36, background: c || 'var(--paper-2)',
                  border: '1px solid', borderColor: color === c ? 'var(--ink)' : 'var(--rule)',
                  outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 1,
                  cursor: 'pointer',
                }} />
            ))}
          </div>

          <div className="m-section-h">چک‌لیست</div>
          <div className="m-list">
            {items.map((it) => (
              <div className="m-row" key={it.id} onClick={() => void toggleCheck(it)}>
                <span style={{
                  width: 18, height: 18, background: it.is_done ? 'var(--ok)' : 'var(--paper)',
                  border: '1.5px solid', borderColor: it.is_done ? 'var(--ok)' : 'var(--rule-strong)',
                  display: 'grid', placeItems: 'center', color: '#fff',
                }}>
                  {it.is_done ? <Icon name="check" size={10} /> : null}
                </span>
                <div className="mr-x">
                  <div className="mr-t" style={{
                    textDecoration: it.is_done ? 'line-through' : 'none',
                    color: it.is_done ? 'var(--ink-3)' : 'var(--ink)',
                  }}>{it.text}</div>
                </div>
              </div>
            ))}
            <div className="m-row" style={{ gap: 8 }}>
              <input value={newItem} onChange={(e) => setNewItem(e.target.value)}
                onKeyDown={(e) => { if (e.key === 'Enter') void addCheck(); }}
                placeholder="+ افزودنِ ردیف…"
                style={{ flex: 1, border: '1px dashed var(--rule)', background: 'transparent', padding: '7px 9px', fontSize: 13, outline: 'none', fontFamily: 'var(--sans)' }} />
              <button className="m-icon-btn" onClick={() => void addCheck()}><Icon name="plus" size={14} /></button>
            </div>
          </div>

          {isEdit ? (
            <>
              <div className="m-section-h">برچسب‌ها</div>
              <div style={{ display: 'flex', flexWrap: 'wrap', gap: 6, padding: '0 14px 14px' }}>
                {labels.map((l) => {
                  const on = attachedLabels.some((x) => x.id === l.id);
                  return (
                    <button key={l.id} type="button" onClick={() => void toggleLabel(l)}
                      className={on ? 'm-chip on' : 'm-chip'}>
                      <span style={{ width: 8, height: 8, borderRadius: '50%', background: l.color, flex: '0 0 auto' }} />
                      {l.title}
                    </button>
                  );
                })}
                {labels.length === 0 ? <span style={{ fontSize: 11.5, color: 'var(--ink-3)' }}>برچسبی تعریف نشده.</span> : null}
              </div>

              <div className="m-section-h">تصویر</div>
              <div style={{ padding: '0 14px 14px' }}>
                <input ref={imgRef} type="file" accept="image/*" style={{ display: 'none' }}
                  onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadImage(f); e.target.value = ''; }} />
                <button className="m-btn block" onClick={() => imgRef.current?.click()}>
                  <Icon name="upload" size={12} /> {imageUrl ? 'تغییر تصویر' : 'بارگذاری تصویر'}
                </button>
              </div>
            </>
          ) : null}

          <div style={{ padding: 14, display: 'flex', gap: 9, paddingBottom: 'calc(14px + env(safe-area-inset-bottom))' }}>
            {isEdit ? (
              <>
                <button className="m-btn" onClick={() => void remove()} style={{ borderColor: 'var(--warn)', color: 'var(--warn)' }}>
                  <Icon name="trash" size={12} />
                </button>
                <button className="m-btn block" onClick={() => void archive()}>
                  <Icon name="archive" size={12} /> آرشیو
                </button>
              </>
            ) : null}
            <button className="m-btn primary block" onClick={() => void save()} disabled={busy || !title.trim()}>
              {busy ? t('common.saving') : t('common.save')}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

/* ───────────── Label Manager Sheet ───────────── */

function MLabelManagerSheet({ labels, onClose, onChanged, flash }: {
  labels: NoteLabel[];
  onClose: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const COLORS = ['#fbbf24', '#34d399', '#60a5fa', '#f472b6', '#a78bfa', '#fb923c'];
  const [title, setTitle] = useState('');
  const [color, setColor] = useState(COLORS[0]);
  const [busy, setBusy] = useState(false);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || busy) return;
    setBusy(true);
    try {
      await api.post('/note-labels', { title, color });
      setTitle('');
      onChanged();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function remove(l: NoteLabel): Promise<void> {
    try {
      await api.delete(`/note-labels/${l.id}`);
      onChanged();
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '80dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>برچسب‌های یادداشت</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <form onSubmit={add} className="m-dbody">
          <div className="m-field">
            <label>برچسبِ تازه</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="نام برچسب" />
          </div>
          <div style={{ display: 'flex', gap: 9, padding: '0 14px 12px' }}>
            {COLORS.map((c) => (
              <button key={c} type="button" onClick={() => setColor(c)} style={{
                width: 32, height: 32, background: c, border: 'none', cursor: 'pointer',
                outline: color === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2,
              }} />
            ))}
          </div>
          <div style={{ padding: '0 14px 14px' }}>
            <button type="submit" className="m-btn primary block" disabled={!title.trim() || busy}>
              {busy ? '…' : 'افزودن'}
            </button>
          </div>

          {labels.length > 0 ? (
            <>
              <div className="m-section-h">برچسب‌های موجود</div>
              <div className="m-list">
                {labels.map((l) => (
                  <div className="m-row" key={l.id}>
                    <span style={{ width: 14, height: 14, borderRadius: '50%', background: l.color }} />
                    <div className="mr-x"><div className="mr-t">{l.title}</div></div>
                    <button className="m-icon-btn" onClick={() => void remove(l)} style={{ color: 'var(--warn)' }}>
                      <Icon name="trash" size={12} />
                    </button>
                  </div>
                ))}
              </div>
            </>
          ) : null}
        </form>
      </div>
    </div>
  );
}
