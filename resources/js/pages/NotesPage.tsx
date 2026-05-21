import { useCallback, useEffect, useRef, useState, type FormEvent, type KeyboardEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { RichEditor } from '@/components/RichEditor';
import { SkeletonRows } from '@/components/Skeleton';

interface ChecklistItem { id: number; text: string; is_done: boolean; position: number }
interface NoteLabel { id: number; title: string; color: string }
interface Note {
  id: number;
  title: string;
  body: string | null;
  color: string | null;
  state: 'active' | 'archived' | 'deleted';
  image_url?: string | null;
  image_path?: string | null;
  checklist_items?: ChecklistItem[];
  labels?: NoteLabel[];
  created_at: string | null;
}

type NoteState = 'active' | 'archived' | 'deleted';

const PALETTE: { bg: string; border: string }[] = [
  { bg: '', border: '' },
  { bg: '#fefce8', border: '#fde68a' },
  { bg: '#f0fdf4', border: '#bbf7d0' },
  { bg: '#eff6ff', border: '#bfdbfe' },
  { bg: '#fdf2f8', border: '#fbcfe8' },
  { bg: '#faf5ff', border: '#e9d5ff' },
];

function borderFor(bg: string | null): string {
  return PALETTE.find((p) => p.bg === (bg ?? ''))?.border ?? '';
}

function noteText(n: Note): string {
  const lines = [n.title];
  if (n.body) lines.push(n.body);
  for (const it of n.checklist_items ?? []) lines.push(`${it.is_done ? '✓' : '○'} ${it.text}`);
  return lines.join('\n');
}

export function NotesPage() {
  const [notes, setNotes] = useState<Note[] | null>(null);
  const [labels, setLabels] = useState<NoteLabel[]>([]);
  const [activeLabel, setActiveLabel] = useState<number | null>(null);
  const [state, setState] = useState<NoteState>('active');
  const [search, setSearch] = useState('');
  const [editing, setEditing] = useState<Note | null>(null);
  const [labelMgrOpen, setLabelMgrOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const load = useCallback(() => {
    setNotes(null);
    api
      .get<Envelope<Note[]>>('/notes', { params: {
        state, search: search || undefined, label_id: activeLabel ?? undefined,
      } })
      .then((r) => setNotes(r.data.data ?? []))
      .catch(() => setNotes([]));
  }, [state, search, activeLabel]);

  useEffect(() => {
    const t = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(t);
  }, [load, search]);

  const loadLabels = useCallback(() => {
    api.get<Envelope<NoteLabel[]>>('/note-labels')
      .then((r) => setLabels(r.data.data ?? []))
      .catch(() => setLabels([]));
  }, []);

  useEffect(loadLabels, [loadLabels]);

  async function archive(n: Note): Promise<void> {
    try {
      await api.post(`/notes/${n.id}/archive`);
      load();
      flash('یادداشت آرشیو شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function restore(n: Note): Promise<void> {
    try {
      await api.post(`/notes/${n.id}/restore`);
      load();
      flash('یادداشت بازیابی شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function remove(n: Note): Promise<void> {
    try {
      await api.delete(`/notes/${n.id}`);
      load();
      flash('یادداشت حذف شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function copy(n: Note): Promise<void> {
    try {
      await navigator.clipboard.writeText(noteText(n));
      flash('متنِ یادداشت کپی شد.');
    } catch { flash('کپی ممکن نشد.'); }
  }

  async function toggleItem(n: Note, item: ChecklistItem): Promise<void> {
    setNotes((list) => (list ?? []).map((x) => x.id !== n.id ? x : {
      ...x,
      checklist_items: (x.checklist_items ?? []).map((c) => c.id === item.id ? { ...c, is_done: !c.is_done } : c),
    }));
    try {
      await api.put(`/notes/${n.id}/checklist/${item.id}`, { is_done: !item.is_done });
    } catch (err) {
      flash(apiError(err));
      load();
    }
  }

  return (
    <div className="notes-wrap">
      <div className="pg-head">
        <h1>یادداشت‌ها</h1>
        <div className="sub">یادداشت‌های شخصیِ خصوصی — تنها شما آن‌ها را می‌بینید</div>
      </div>

      <NoteComposer onCreated={() => { setState('active'); load(); flash('یادداشت ساخته شد.'); }} flash={flash} />

      <div className="notes-filter">
        <button className={state === 'active' ? 'fbar-btn on' : 'fbar-btn'} onClick={() => { setState('active'); setActiveLabel(null); }}>
          <Icon name="notes" size={13} /> همهٔ یادداشت‌ها
        </button>
        <button className={state === 'archived' ? 'fbar-btn on' : 'fbar-btn'} onClick={() => setState('archived')}>
          <Icon name="archive" size={13} /> آرشیو
        </button>
        <button className={state === 'deleted' ? 'fbar-btn on' : 'fbar-btn'} onClick={() => setState('deleted')}>
          <Icon name="trash" size={13} /> حذف‌شده‌ها
        </button>

        <span className="fbar-divider" />

        {labels.map((l) => (
          <button
            key={l.id}
            className={activeLabel === l.id ? 'lbl-pill on anim-press' : 'lbl-pill anim-press'}
            style={{ '--lbl-c': l.color } as React.CSSProperties}
            onClick={() => setActiveLabel(activeLabel === l.id ? null : l.id)}
          >
            <span className="lbl-dot" />
            {l.title}
          </button>
        ))}
        <button className="lbl-add anim-press" onClick={() => setLabelMgrOpen(true)} title="مدیریتِ برچسب‌ها">
          <Icon name="plus" size={11} /> برچسبِ جدید
        </button>

        <input
          className="notes-search"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          placeholder="جستجو در یادداشت‌ها…"
        />
      </div>

      {notes === null ? (
        <SkeletonRows count={5} height={56} />
      ) : notes.length === 0 ? (
        <div className="dcard-empty">یادداشتی یافت نشد.</div>
      ) : (
        <div className="notes-grid">
          {notes.map((n) => (
            <div
              key={n.id}
              className={state === 'active' ? 'note-card cl anim-fade-up' : 'note-card anim-fade-up'}
              style={{ background: n.color || undefined, borderColor: borderFor(n.color) || undefined }}
              onClick={state === 'active' ? () => setEditing(n) : undefined}
            >
              {n.image_url ? (
                <div className="nc-img"><img src={n.image_url} alt={n.title} /></div>
              ) : null}
              <div className="nc-body">
                <div className="nc-title">{n.title}</div>
                {(n.labels ?? []).length > 0 ? (
                  <div className="nc-labels">
                    {(n.labels ?? []).map((l) => (
                      <span key={l.id} className="lbl-mini" style={{ background: l.color }}>{l.title}</span>
                    ))}
                  </div>
                ) : null}
                {n.body ? <div className="nc-text">{n.body}</div> : null}
                {(n.checklist_items ?? []).length > 0 ? (
                  <div className="nc-check">
                    {(n.checklist_items ?? []).map((it) => (
                      <div key={it.id} className={it.is_done ? 'nc-ci done' : 'nc-ci'}>
                        <span
                          className="box"
                          onClick={(e) => { e.stopPropagation(); if (state === 'active') toggleItem(n, it); }}
                        />
                        <span>{it.text}</span>
                      </div>
                    ))}
                  </div>
                ) : null}
              </div>
              <div className="nc-bar" onClick={(e) => e.stopPropagation()}>
                {state === 'active' ? (
                  <>
                    <button title="کپی محتوا" onClick={() => copy(n)}><Icon name="copy" size={13} /></button>
                    <button title="ویرایش" onClick={() => setEditing(n)}><Icon name="edit" size={13} /></button>
                    <span className="sp" />
                    <button title="آرشیو" onClick={() => archive(n)}><Icon name="archive" size={13} /></button>
                    <button className="danger" title="حذف" onClick={() => remove(n)}><Icon name="trash" size={13} /></button>
                  </>
                ) : (
                  <>
                    <button title="کپی محتوا" onClick={() => copy(n)}><Icon name="copy" size={13} /></button>
                    <span className="sp" />
                    <button title="بازیابی" onClick={() => restore(n)}><Icon name="restore" size={13} /></button>
                    {state === 'archived' ? (
                      <button className="danger" title="حذف" onClick={() => remove(n)}><Icon name="trash" size={13} /></button>
                    ) : null}
                  </>
                )}
              </div>
            </div>
          ))}
        </div>
      )}

      {editing ? (
        <NoteEditModal
          note={editing}
          labels={labels}
          onClose={() => setEditing(null)}
          onSaved={() => { setEditing(null); load(); }}
          flash={flash}
        />
      ) : null}
      {labelMgrOpen ? (
        <LabelManagerModal
          labels={labels}
          onClose={() => setLabelMgrOpen(false)}
          onChanged={() => loadLabels()}
          flash={flash}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function ColorSwatches({ value, onPick }: { value: string; onPick: (c: string) => void }) {
  return (
    <div className="an-swatches">
      {PALETTE.map((p) => (
        <button
          key={p.bg || 'none'}
          type="button"
          className={value === p.bg ? 'sw on' : 'sw'}
          style={{ background: p.bg || 'var(--paper)', borderColor: p.border || 'var(--rule-strong)' }}
          onClick={() => onPick(p.bg)}
        />
      ))}
    </div>
  );
}

function NoteComposer({ onCreated, flash }: { onCreated: () => void; flash: (t: string) => void }) {
  const [title, setTitle] = useState('');
  const [body, setBody] = useState('');
  const [color, setColor] = useState('');
  const [items, setItems] = useState<string[]>([]);
  const [draft, setDraft] = useState('');
  const [busy, setBusy] = useState(false);

  function addItem(e: KeyboardEvent<HTMLInputElement>): void {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    if (!draft.trim()) return;
    setItems((p) => [...p, draft.trim()]);
    setDraft('');
  }

  function reset(): void {
    setTitle(''); setBody(''); setColor(''); setItems([]); setDraft('');
  }

  async function save(e: FormEvent): Promise<void> {
    e.preventDefault();
    if ((!title.trim() && !body.trim() && items.length === 0) || busy) return;
    setBusy(true);
    try {
      await api.post('/notes', {
        title: title.trim(),
        body: body.trim() || null,
        color: color || null,
        checklist_items: items,
      });
      reset();
      onCreated();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <form className="add-note" onSubmit={save}>
      <div className="an-top">
        <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="عنوانِ یادداشت…" />
      </div>
      <textarea value={body} onChange={(e) => setBody(e.target.value)} placeholder="متنِ یادداشت…" />
      {items.length > 0 ? (
        <div style={{ padding: '0 14px 8px' }}>
          {items.map((it, i) => (
            <div className="ck-edit" key={i}>
              <span className="box" />
              <span style={{ flex: 1, fontSize: 12.5 }}>{it}</span>
              <button type="button" className="ck-x" onClick={() => setItems((p) => p.filter((_, x) => x !== i))}>
                <Icon name="close" size={11} />
              </button>
            </div>
          ))}
        </div>
      ) : null}
      <div style={{ padding: '0 14px 8px' }}>
        <input
          value={draft}
          onChange={(e) => setDraft(e.target.value)}
          onKeyDown={addItem}
          placeholder="+ افزودن ردیفِ چک‌لیست (Enter)"
          style={{ width: '100%', border: '1px dashed var(--rule)', background: 'transparent', padding: '6px 9px', fontSize: 12, fontFamily: 'var(--sans)', outline: 'none' }}
        />
      </div>
      <div className="an-foot">
        <ColorSwatches value={color} onPick={setColor} />
        <button className="btn primary" type="submit" disabled={busy || (!title.trim() && !body.trim() && items.length === 0)} style={{ marginInlineStart: 'auto' }} aria-busy={busy}>
          {busy ? 'در حال ذخیره…' : 'ذخیرهٔ یادداشت'}
        </button>
      </div>
    </form>
  );
}

function NoteEditModal({ note, labels, onClose, onSaved, flash }: {
  note: Note;
  labels: NoteLabel[];
  onClose: () => void;
  onSaved: () => void;
  flash: (t: string) => void;
}) {
  const [title, setTitle] = useState(note.title);
  const [body, setBody] = useState(note.body ?? '');
  const [color, setColor] = useState(note.color ?? '');
  const [items, setItems] = useState<ChecklistItem[]>(note.checklist_items ?? []);
  const [draft, setDraft] = useState('');
  const [imageUrl, setImageUrl] = useState(note.image_url ?? '');
  const [attachedLabels, setAttachedLabels] = useState<NoteLabel[]>(note.labels ?? []);
  const [busy, setBusy] = useState(false);
  const imgInputRef = useRef<HTMLInputElement | null>(null);

  async function uploadImage(file: File): Promise<void> {
    const fd = new FormData();
    fd.append('file', file);
    try {
      const r = await api.post<Envelope<Note>>(`/notes/${note.id}/image`, fd);
      if (r.data.data?.image_url) setImageUrl(r.data.data.image_url);
    } catch (err) { flash(apiError(err)); }
  }

  async function removeImage(): Promise<void> {
    try {
      await api.delete(`/notes/${note.id}/image`);
      setImageUrl('');
    } catch (err) { flash(apiError(err)); }
  }

  async function toggleLabel(l: NoteLabel): Promise<void> {
    const has = attachedLabels.some((x) => x.id === l.id);
    try {
      if (has) {
        await api.delete(`/notes/${note.id}/labels/${l.id}`);
        setAttachedLabels((arr) => arr.filter((x) => x.id !== l.id));
      } else {
        await api.post(`/notes/${note.id}/labels`, { label_id: l.id });
        setAttachedLabels((arr) => [...arr, l]);
      }
    } catch (err) { flash(apiError(err)); }
  }

  async function addItem(e: KeyboardEvent<HTMLInputElement>): Promise<void> {
    if (e.key !== 'Enter' || !draft.trim()) return;
    e.preventDefault();
    try {
      const r = await api.post<Envelope<ChecklistItem>>(`/notes/${note.id}/checklist`, { text: draft.trim() });
      if (r.data.data) setItems((p) => [...p, r.data.data as ChecklistItem]);
      setDraft('');
    } catch (err) { flash(apiError(err)); }
  }

  async function toggleItem(item: ChecklistItem): Promise<void> {
    setItems((p) => p.map((c) => c.id === item.id ? { ...c, is_done: !c.is_done } : c));
    try {
      await api.put(`/notes/${note.id}/checklist/${item.id}`, { is_done: !item.is_done });
    } catch (err) { flash(apiError(err)); }
  }

  async function renameItem(item: ChecklistItem, text: string): Promise<void> {
    if (text.trim() === item.text || !text.trim()) return;
    try {
      await api.put(`/notes/${note.id}/checklist/${item.id}`, { text: text.trim() });
    } catch (err) { flash(apiError(err)); }
  }

  async function deleteItem(item: ChecklistItem): Promise<void> {
    setItems((p) => p.filter((c) => c.id !== item.id));
    try {
      await api.delete(`/notes/${note.id}/checklist/${item.id}`);
    } catch (err) { flash(apiError(err)); }
  }

  async function save(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || busy) return;
    setBusy(true);
    try {
      await api.put(`/notes/${note.id}`, { title: title.trim(), body: body.trim() || null, color: color || null });
      onSaved();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={save}>
        <div className="mbox-h"><h3>ویرایشِ یادداشت</h3></div>
        <div className="mbox-b">
          <div className="fld"><label>عنوان</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} /></div>
          <div className="fld"><label>متن</label>
            <RichEditor value={body} onChange={setBody} minHeight={140} compact /></div>
          <div className="fld"><label>رنگ</label>
            <ColorSwatches value={color} onPick={setColor} /></div>

          <div className="fld">
            <label>تصویرِ یادداشت</label>
            <div style={{ display: 'flex', gap: 8, alignItems: 'center' }}>
              {imageUrl ? (
                <img src={imageUrl} alt="" style={{ width: 80, height: 60, objectFit: 'cover', border: '1px solid var(--rule)' }} />
              ) : (
                <span className="wl-ph" style={{ width: 80, height: 60 }}><Icon name="image" size={18} /></span>
              )}
              <button type="button" className="btn anim-press" onClick={() => imgInputRef.current?.click()}>
                <Icon name="upload" size={12} /> {imageUrl ? 'تغییر تصویر' : 'بارگذاری تصویر'}
              </button>
              {imageUrl ? (
                <button type="button" className="btn anim-press" onClick={() => void removeImage()}>حذف</button>
              ) : null}
              <input ref={imgInputRef} type="file" accept="image/*" style={{ display: 'none' }}
                onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadImage(f); e.target.value = ''; }} />
            </div>
          </div>

          {labels.length > 0 ? (
            <div className="fld">
              <label>برچسب‌ها</label>
              <div style={{ display: 'flex', gap: 6, flexWrap: 'wrap' }}>
                {labels.map((l) => {
                  const on = attachedLabels.some((x) => x.id === l.id);
                  return (
                    <button
                      type="button"
                      key={l.id}
                      className={on ? 'lbl-pill on anim-press' : 'lbl-pill anim-press'}
                      style={{ '--lbl-c': l.color } as React.CSSProperties}
                      onClick={() => void toggleLabel(l)}
                    >
                      <span className="lbl-dot" /> {l.title}
                    </button>
                  );
                })}
              </div>
            </div>
          ) : null}
          <div className="fld" style={{ marginBottom: 0 }}><label>چک‌لیست</label>
            {items.map((it) => (
              <div className="ck-edit" key={it.id}>
                <button
                  type="button"
                  className={it.is_done ? 'box on' : 'box'}
                  onClick={() => toggleItem(it)}
                />
                <input
                  defaultValue={it.text}
                  onBlur={(e) => renameItem(it, e.target.value)}
                />
                <button type="button" className="ck-x" onClick={() => deleteItem(it)}>
                  <Icon name="close" size={11} />
                </button>
              </div>
            ))}
            <div className="ck-edit">
              <span className="box" />
              <input
                value={draft}
                onChange={(e) => setDraft(e.target.value)}
                onKeyDown={addItem}
                placeholder="افزودن ردیف (Enter)"
              />
            </div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>بستن</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim()} aria-busy={busy}>
            {busy ? 'در حال ذخیره…' : 'به‌روزرسانی'}
          </button>
        </div>
      </form>
    </div>
  );
}

function LabelManagerModal({ labels, onClose, onChanged, flash }: {
  labels: NoteLabel[];
  onClose: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const PALETTE_COLORS = ['#fbbf24', '#34d399', '#60a5fa', '#f472b6', '#a78bfa', '#fb923c', '#94a3b8'];
  const [title, setTitle] = useState('');
  const [color, setColor] = useState(PALETTE_COLORS[0]);
  const [busy, setBusy] = useState(false);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || busy) return;
    setBusy(true);
    try {
      await api.post('/note-labels', { title: title.trim(), color });
      setTitle('');
      onChanged();
    } catch (err) { flash(apiError(err)); }
    finally { setBusy(false); }
  }

  async function remove(l: NoteLabel): Promise<void> {
    try {
      await api.delete(`/note-labels/${l.id}`);
      onChanged();
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <div className="mbox anim-modal" onClick={(e) => e.stopPropagation()}>
        <div className="mbox-h"><h3>مدیریتِ برچسب‌ها</h3></div>
        <div className="mbox-b">
          <form className="fld" onSubmit={add}>
            <label>برچسبِ جدید</label>
            <div className="rowedit">
              <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="نام برچسب…" />
              <button type="submit" className="btn primary anim-press" disabled={busy || !title.trim()} aria-busy={busy}>افزودن</button>
            </div>
            <div style={{ display: 'flex', gap: 6, marginTop: 8, flexWrap: 'wrap' }}>
              {PALETTE_COLORS.map((c) => (
                <button
                  key={c}
                  type="button"
                  className={color === c ? 'swatch on' : 'swatch'}
                  style={{ background: c, width: 24, height: 24 }}
                  onClick={() => setColor(c)}
                />
              ))}
            </div>
          </form>

          {labels.length === 0 ? (
            <div className="dcard-empty">برچسبی تعریف نکرده‌اید.</div>
          ) : (
            <div className="fld anim-stagger" style={{ marginBottom: 0 }}>
              <label>برچسب‌های موجود</label>
              {labels.map((l) => (
                <div className="set-row" key={l.id}>
                  <span className="lbl-pill" style={{ '--lbl-c': l.color } as React.CSSProperties}>
                    <span className="lbl-dot" /> {l.title}
                  </span>
                  <button className="mrm anim-press" style={{ marginInlineStart: 'auto' }} onClick={() => void remove(l)}>
                    حذف
                  </button>
                </div>
              ))}
            </div>
          )}
        </div>
        <div className="mbox-f">
          <button type="button" className="btn anim-press" onClick={onClose}>بستن</button>
        </div>
      </div>
    </div>
  );
}
