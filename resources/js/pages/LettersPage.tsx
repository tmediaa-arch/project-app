import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { RichEditor } from '@/components/RichEditor';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative, initials } from '@/lib/format';

interface Person { id: number; full_name: string }
interface Recipient { user: Person; kind: 'to' | 'cc'; read_at: string | null }
interface Paraph { id: number; kind: string; body: string; author: Person; created_at: string | null }
interface Letter {
  id: number;
  subject: string;
  body: string;
  kind: 'original' | 'reply' | 'forward';
  parent_letter_id: number | null;
  is_archived: boolean;
  is_unread?: boolean;
  author?: Person;
  recipients?: Recipient[];
  recipients_count?: number;
  paraphs?: Paraph[];
  created_at: string | null;
}

type Box = 'inbox' | 'sent' | 'paraphs' | 'archived';

const BOXES: { key: Box; label: string; icon: string }[] = [
  { key: 'inbox', label: 'دریافتی', icon: 'letters' },
  { key: 'sent', label: 'ارسالی', icon: 'forward' },
  { key: 'paraphs', label: 'پاراف‌ها', icon: 'edit' },
  { key: 'archived', label: 'آرشیو', icon: 'archive' },
];

const KIND_LABEL: Record<string, string> = { original: 'نامه', reply: 'پاسخ', forward: 'ارجاع' };

export function LettersPage() {
  const [box, setBox] = useState<Box>('inbox');
  const [search, setSearch] = useState('');
  const [letters, setLetters] = useState<Letter[] | null>(null);
  const [selectedId, setSelectedId] = useState<number | null>(null);
  const [letter, setLetter] = useState<Letter | null>(null);
  const [modal, setModal] = useState<'compose' | 'reply' | 'forward' | null>(null);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const loadList = useCallback(() => {
    setLetters(null);
    api
      .get<Envelope<Letter[]>>('/letters', { params: { box, search: search || undefined } })
      .then((r) => setLetters(r.data.data ?? []))
      .catch(() => setLetters([]));
  }, [box, search]);

  useEffect(() => {
    const t = window.setTimeout(loadList, search ? 300 : 0);
    return () => window.clearTimeout(t);
  }, [loadList, search]);

  const openLetter = useCallback((id: number) => {
    setSelectedId(id);
    setLetter(null);
    api
      .get<Envelope<Letter>>(`/letters/${id}`)
      .then((r) => {
        setLetter(r.data.data ?? null);
        setLetters((list) => (list ?? []).map((l) => l.id === id ? { ...l, is_unread: false } : l));
      })
      .catch((err) => flash(apiError(err)));
  }, []);

  async function archive(): Promise<void> {
    if (!letter) return;
    try {
      await api.post(`/letters/${letter.id}/archive`);
      flash('نامه آرشیو شد.');
      loadList();
      setLetter({ ...letter, is_archived: true });
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="letters">
      <div className={selectedId ? 'lt-inbox hide-m' : 'lt-inbox'}>
        <div className="lt-h">
          <div className="title-row">
            <h2>نامه‌ها</h2>
            <button className="btn primary" onClick={() => setModal('compose')}>
              <Icon name="plus" size={11} /> نامهٔ جدید
            </button>
          </div>
          <div className="lt-search">
            <Icon name="search" size={12} />
            <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="جستجو در نامه‌ها…" />
          </div>
        </div>
        <div className="lt-folders">
          {BOXES.map((b) => (
            <button
              key={b.key}
              className={box === b.key ? 'lt-folder on' : 'lt-folder'}
              onClick={() => { setBox(b.key); setSelectedId(null); setLetter(null); }}
            >
              <Icon name={b.icon} size={13} /> {b.label}
            </button>
          ))}
        </div>
        <div className="lt-list">
          {letters === null ? (
            <SkeletonRows count={5} height={56} />
          ) : letters.length === 0 ? (
            <div className="dcard-empty">نامه‌ای وجود ندارد.</div>
          ) : (
            letters.map((l) => (
              <div
                key={l.id}
                className={`letter-row ${l.is_unread ? 'unread' : ''} ${selectedId === l.id ? 'on' : ''}`}
                onClick={() => openLetter(l.id)}
              >
                <div className="row1">
                  <span className={`lt-kind ${l.kind}`}>{KIND_LABEL[l.kind]}</span>
                  {l.is_unread ? <span className="lt-dot" /> : null}
                  <span className="when">{faRelative(l.created_at)}</span>
                </div>
                <div className="lr-from">{l.author?.full_name ?? 'نامشخص'}</div>
                <div className="lr-sub">{l.subject}</div>
              </div>
            ))
          )}
        </div>
      </div>

      <div className={selectedId ? 'lt-view' : 'lt-view hide-m'}>
        {!selectedId ? (
          <div className="lt-empty">یک نامه را برای مشاهده انتخاب کنید.</div>
        ) : letter === null ? (
          <div className="lt-empty" style={{ display: 'flex', flexDirection: 'column', gap: 14, padding: 24 }}>
            <div style={{ display: 'flex', alignItems: 'center', gap: 10, color: 'var(--ink-3)', fontSize: 13 }}>
              <span className="btn-spinner" />
              <span>در حالِ بارگذاریِ نامه…</span>
            </div>
            <SkeletonRows count={4} height={42} />
          </div>
        ) : (
          <>
            <div className="lv-toolbar">
              <button className="btn hide-m-inv" onClick={() => setSelectedId(null)}>
                <Icon name="caret" size={13} />
              </button>
              <button className="btn" onClick={() => setModal('reply')}>
                <Icon name="reply" size={12} /> پاسخ
              </button>
              <button className="btn" onClick={() => setModal('forward')}>
                <Icon name="forward" size={12} /> ارجاع
              </button>
              {!letter.is_archived ? (
                <button className="btn" onClick={archive}>
                  <Icon name="archive" size={12} /> آرشیو
                </button>
              ) : (
                <span className="lt-kind" style={{ marginInlineStart: 4 }}>آرشیو شده</span>
              )}
            </div>
            <LetterView letter={letter} />
            <div className="lv-paper" style={{ marginTop: -30 }}>
              <ParaphsSection
                letter={letter}
                onChanged={() => openLetter(letter.id)}
                flash={flash}
              />
            </div>
          </>
        )}
      </div>

      {modal === 'compose' ? (
        <ComposeModal
          onClose={() => setModal(null)}
          onSent={() => { setModal(null); setBox('sent'); flash('نامه ارسال شد.'); }}
        />
      ) : null}
      {modal === 'reply' && letter ? (
        <ReplyModal
          letter={letter}
          onClose={() => setModal(null)}
          onSent={() => { setModal(null); flash('پاسخ ارسال شد.'); }}
        />
      ) : null}
      {modal === 'forward' && letter ? (
        <ForwardModal
          letter={letter}
          onClose={() => setModal(null)}
          onSent={() => { setModal(null); flash('نامه ارجاع شد.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function LetterView({ letter }: { letter: Letter }) {
  const to = (letter.recipients ?? []).filter((r) => r.kind === 'to');
  const cc = (letter.recipients ?? []).filter((r) => r.kind === 'cc');
  return (
    <div className="lv-paper">
      <div className="lv-head">
        <div className="lv-subject">{letter.subject}</div>
      </div>
      <div className="lv-meta">
        <span className="k">فرستنده</span>
        <span className="v">{letter.author?.full_name ?? 'نامشخص'}</span>
        <span className="k">گیرندگان</span>
        <span className="v">{to.map((r) => r.user.full_name).join('، ') || '—'}</span>
        {cc.length > 0 ? (
          <>
            <span className="k">رونوشت</span>
            <span className="v">{cc.map((r) => r.user.full_name).join('، ')}</span>
          </>
        ) : null}
        <span className="k">تاریخ</span>
        <span className="v">{faRelative(letter.created_at)}</span>
      </div>
      <div className="lv-body">{letter.body}</div>
      {(letter.recipients ?? []).length > 0 ? (
        <div className="lv-sec">
          <h4>رسید خواندن</h4>
          {(letter.recipients ?? []).map((r) => (
            <div className="receipt-row" key={r.user.id}>
              <span className="msg-av">{initials(r.user.full_name)}</span>
              <span>{r.user.full_name}</span>
              <span className={r.read_at ? 'rr-when' : 'rr-when unread'}>
                {r.read_at ? `خوانده · ${faRelative(r.read_at)}` : 'خوانده‌نشده'}
              </span>
            </div>
          ))}
        </div>
      ) : null}
    </div>
  );
}

function ParaphsSection({ letter, onChanged, flash }: {
  letter: Letter;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [text, setText] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim() || busy) return;
    setBusy(true);
    try {
      await api.post(`/letters/${letter.id}/paraphs`, { body: text.trim(), kind: 'comment' });
      setText('');
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="lv-sec" style={{ borderTop: 'none' }}>
      <h4>پاراف‌ها</h4>
      {(letter.paraphs ?? []).length === 0 ? (
        <div className="dcard-empty" style={{ padding: '8px 0' }}>پارافی ثبت نشده است.</div>
      ) : (
        (letter.paraphs ?? []).map((p) => (
          <div className="paraf" key={p.id}>
            <div className="paraf-h">
              <span className="pa-name">{p.author?.full_name ?? 'کاربر'}</span>
              <span className="pa-when">{faRelative(p.created_at)}</span>
            </div>
            <div className="paraf-body">{p.body}</div>
          </div>
        ))
      )}
      <form className="paraf-compose" onSubmit={submit}>
        <input value={text} onChange={(e) => setText(e.target.value)} placeholder="افزودن پاراف…" />
        <button className="btn primary" type="submit" disabled={busy || !text.trim()} aria-busy={busy}>ثبت</button>
      </form>
    </div>
  );
}

function MemberPicker({ label, picked, onChange }: {
  label: string;
  picked: number[];
  onChange: (ids: number[]) => void;
}) {
  const [members, setMembers] = useState<Person[] | null>(null);
  const [q, setQ] = useState('');

  useEffect(() => {
    api.get<Envelope<Person[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  const filtered = (members ?? []).filter((m) => {
    if (!q.trim()) return true;
    return m.full_name.toLowerCase().includes(q.toLowerCase().trim());
  });

  return (
    <div className="fld">
      <label>{label}{picked.length > 0 ? <span style={{ marginInlineStart: 8, fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--accent-ink)' }}>{picked.length} انتخاب‌شده</span> : null}</label>
      <input
        type="text"
        value={q}
        onChange={(e) => setQ(e.target.value)}
        placeholder="جستجوی نام…"
        style={{ width: '100%', border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '7px 10px', fontSize: 12, marginBottom: 6, outline: 'none' }}
      />
      <div className="recip-pick" style={{
        border: '1px solid var(--rule)', background: 'var(--paper)',
        maxHeight: 180, overflowY: 'auto',
      }}>
        {members === null ? (
          <div style={{ padding: 12, fontSize: 12, color: 'var(--ink-3)', textAlign: 'center' }}>در حال بارگذاری…</div>
        ) : filtered.length === 0 ? (
          <div style={{ padding: 12, fontSize: 12, color: 'var(--ink-3)', textAlign: 'center' }}>
            {members.length === 0 ? 'عضوی در میزکار یافت نشد.' : 'هیچ‌کس با این نام نیست.'}
          </div>
        ) : filtered.map((m) => (
          <label className="ckline" key={m.id} style={{ display: 'flex', alignItems: 'center', gap: 8, padding: '7px 10px', borderBottom: '1px solid var(--rule-soft)', cursor: 'pointer', fontSize: 13 }}>
            <input
              type="checkbox"
              checked={picked.includes(m.id)}
              onChange={(e) => onChange(e.target.checked ? [...picked, m.id] : picked.filter((x) => x !== m.id))}
            />
            <span>{m.full_name}</span>
          </label>
        ))}
      </div>
    </div>
  );
}

function ComposeModal({ onClose, onSent }: { onClose: () => void; onSent: () => void }) {
  const [subject, setSubject] = useState('');
  const [body, setBody] = useState('');
  const [to, setTo] = useState<number[]>([]);
  const [cc, setCc] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (to.length === 0) { setError('حداقل یک گیرنده انتخاب کنید.'); return; }
    setBusy(true);
    try {
      await api.post('/letters', { subject, body, recipient_ids: to, cc_ids: cc });
      onSent();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" style={{ width: 480 }} onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>نامهٔ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>موضوع</label>
            <input type="text" value={subject} onChange={(e) => setSubject(e.target.value)} required /></div>
          <div className="fld"><label>متن نامه</label>
            <RichEditor value={body} onChange={setBody} minHeight={180} placeholder="متنِ نامه را اینجا بنویسید…" /></div>
          <MemberPicker label="گیرندگان" picked={to} onChange={setTo} />
          <MemberPicker label="رونوشت (اختیاری)" picked={cc} onChange={setCc} />
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !subject.trim() || !body.trim()} aria-busy={busy}>
            {busy ? 'در حال ارسال…' : 'ارسال نامه'}
          </button>
        </div>
      </form>
    </div>
  );
}

function ReplyModal({ letter, onClose, onSent }: { letter: Letter; onClose: () => void; onSent: () => void }) {
  const [body, setBody] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post(`/letters/${letter.id}/reply`, { body });
      onSent();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" style={{ width: 460 }} onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>پاسخ به: {letter.subject}</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld" style={{ marginBottom: 0 }}><label>متن پاسخ</label>
            <RichEditor value={body} onChange={setBody} minHeight={180} placeholder="متنِ نامه را اینجا بنویسید…" /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !body.trim()} aria-busy={busy}>
            {busy ? 'در حال ارسال…' : 'ارسال پاسخ'}
          </button>
        </div>
      </form>
    </div>
  );
}

function ForwardModal({ letter, onClose, onSent }: { letter: Letter; onClose: () => void; onSent: () => void }) {
  const [body, setBody] = useState('');
  const [to, setTo] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (to.length === 0) { setError('حداقل یک گیرنده انتخاب کنید.'); return; }
    setBusy(true);
    try {
      await api.post(`/letters/${letter.id}/forward`, { body, recipient_ids: to });
      onSent();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" style={{ width: 460 }} onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ارجاع: {letter.subject}</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>متن ارجاع</label>
            <RichEditor value={body} onChange={setBody} minHeight={180} placeholder="متنِ نامه را اینجا بنویسید…" /></div>
          <MemberPicker label="گیرندگان ارجاع" picked={to} onChange={setTo} />
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !body.trim()} aria-busy={busy}>
            {busy ? 'در حال ارجاع…' : 'ارجاع نامه'}
          </button>
        </div>
      </form>
    </div>
  );
}
