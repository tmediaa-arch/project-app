import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';
import { MobileSubHeader } from '@/components/MobileShell';

interface Letter {
  id: number; subject: string;
  body?: string | null;
  kind: 'original' | 'reply' | 'forward';
  priority: 'normal' | 'high' | 'urgent';
  read_at?: string | null;
  created_at: string | null;
  sender?: { full_name: string };
  recipients?: Array<{ id: number; full_name: string }>;
}
interface Paraph {
  id: number;
  body: string;
  author?: { full_name: string };
  created_at: string | null;
}

const FOLDERS: Array<['inbox' | 'sent' | 'paraphs' | 'archive', string]> = [
  ['inbox', 'letters.inbox'],
  ['sent', 'letters.sent'],
  ['paraphs', 'letters.paraphs'],
  ['archive', 'letters.archive'],
];

export function MLettersPage() {
  const t = useT();
  const [letters, setLetters] = useState<Letter[] | null>(null);
  const [folder, setFolder] = useState<'inbox' | 'sent' | 'paraphs' | 'archive'>('inbox');
  const [selected, setSelected] = useState<Letter | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setLetters(null);
    api.get<Envelope<Letter[]>>('/letters', { params: { folder } })
      .then((r) => setLetters(r.data.data ?? []))
      .catch(() => setLetters([]));
  }, [folder]);

  useEffect(load, [load]);

  if (selected) {
    return <MLetterView letter={selected} onBack={() => setSelected(null)} onChanged={load} flash={flash} />;
  }

  return (
    <>
      <div className="m-chips anim-fade-up">
        {FOLDERS.map(([k, key]) => (
          <button key={k} className={folder === k ? 'm-chip on' : 'm-chip'} onClick={() => setFolder(k)}>
            {t(key)}
          </button>
        ))}
      </div>

      {letters === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={68} /></div>
      ) : letters.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="letters" size={22} /></span>
          {t('common.empty')}
        </div>
      ) : (
        <div className="m-list anim-stagger">
          {letters.map((l) => (
            <div className="m-row" key={l.id} onClick={() => setSelected(l)} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline', gap: 8 }}>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>
                  {l.sender?.full_name ?? '—'}
                </span>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>
                  {faRelative(l.created_at)}
                </span>
              </div>
              <div className="mr-t" style={{
                fontWeight: l.read_at ? 500 : 700,
                color: l.priority === 'urgent' ? 'var(--warn)' : 'var(--ink)',
              }}>
                {l.priority === 'urgent' ? '🔴 ' : l.priority === 'high' ? '⚡ ' : ''}
                {l.subject}
              </div>
              {l.kind !== 'original' ? (
                <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--accent-ink)' }}>
                  ↪ {l.kind === 'reply' ? t('letters.kind_reply') : t('letters.kind_forward')}
                </span>
              ) : null}
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" aria-label={t('letters.new_letter')} onClick={() => setCreateOpen(true)}>
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MNewLetterSheet onClose={() => setCreateOpen(false)} onCreated={() => { setCreateOpen(false); load(); flash('نامه ساخته شد.'); }} flash={flash} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

/* ───────── Letter View ───────── */

function MLetterView({ letter, onBack, onChanged, flash }: {
  letter: Letter;
  onBack: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [full, setFull] = useState<Letter | null>(null);
  const [paraphs, setParaphs] = useState<Paraph[] | null>(null);
  const [replyOpen, setReplyOpen] = useState(false);
  const [forwardOpen, setForwardOpen] = useState(false);
  const [paraphText, setParaphText] = useState('');

  useEffect(() => {
    api.get<Envelope<Letter & { paraphs?: Paraph[] }>>(`/letters/${letter.id}`)
      .then((r) => { setFull(r.data.data ?? null); setParaphs(r.data.data?.paraphs ?? []); })
      .catch(() => undefined);
  }, [letter.id]);

  async function archive(): Promise<void> {
    try {
      await api.post(`/letters/${letter.id}/archive`);
      flash('بایگانی شد.');
      onChanged();
      onBack();
    } catch (e) { flash(apiError(e)); }
  }

  async function addParaph(): Promise<void> {
    if (!paraphText.trim()) return;
    try {
      await api.post(`/letters/${letter.id}/paraphs`, { body: paraphText });
      const r = await api.get<Envelope<Letter & { paraphs?: Paraph[] }>>(`/letters/${letter.id}`);
      setParaphs(r.data.data?.paraphs ?? []);
      setParaphText('');
      flash('پاراف ثبت شد.');
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={letter.subject}
        subtitle={letter.sender?.full_name ?? ''}
        onBack={onBack}
        right={<button className="m-tb-btn" onClick={() => void archive()}><Icon name="archive" size={18} /></button>}
      />

      <div style={{ flex: 1, overflowY: 'auto', padding: 16 }}>
        <div className="anim-fade-up" style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 16 }}>
          <div style={{ display: 'flex', gap: 11, marginBottom: 13, paddingBottom: 11, borderBottom: '1px solid var(--rule-soft)' }}>
            <div style={{
              width: 36, height: 36, borderRadius: '50%', background: 'var(--paper-sunk)',
              border: '1px solid var(--rule)', display: 'grid', placeItems: 'center',
              fontWeight: 600, fontSize: 12,
            }}>
              {(letter.sender?.full_name ?? '?').charAt(0)}
            </div>
            <div style={{ flex: 1 }}>
              <div style={{ fontWeight: 600 }}>{letter.sender?.full_name ?? '—'}</div>
              <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 2 }}>
                {faRelative(letter.created_at)}
              </div>
              {full?.recipients ? (
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 2 }}>
                  به: {full.recipients.map((r) => r.full_name).join('، ')}
                </div>
              ) : null}
            </div>
          </div>
          <div style={{ fontSize: 14, lineHeight: 1.85, whiteSpace: 'pre-wrap' }}>
            {full?.body ?? letter.body ?? '—'}
          </div>
        </div>

        {paraphs && paraphs.length > 0 ? (
          <>
            <div className="m-section-h">پاراف‌ها</div>
            <div className="m-list anim-stagger">
              {paraphs.map((p) => (
                <div className="m-row" key={p.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
                  <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                    <span style={{ fontWeight: 600, fontSize: 12 }}>{p.author?.full_name ?? '—'}</span>
                    <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>{faRelative(p.created_at)}</span>
                  </div>
                  <div style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.7 }}>{p.body}</div>
                </div>
              ))}
            </div>
          </>
        ) : null}

        <div style={{ display: 'flex', gap: 7, padding: 14 }}>
          <input value={paraphText} onChange={(e) => setParaphText(e.target.value)} placeholder="افزودنِ پاراف…"
            style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '9px 11px', fontSize: 13, outline: 'none' }} />
          <button className="m-icon-btn" disabled={!paraphText.trim()} onClick={() => void addParaph()}
            style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
            <Icon name="send" size={13} />
          </button>
        </div>

        <div style={{ display: 'flex', gap: 10, padding: 14, paddingTop: 0 }}>
          <button className="m-btn block" onClick={() => setReplyOpen(true)}><Icon name="reply" size={13} /> پاسخ</button>
          <button className="m-btn block" onClick={() => setForwardOpen(true)}><Icon name="forward" size={13} /> ارجاع</button>
        </div>
      </div>

      {replyOpen ? <MLetterReplySheet letterId={letter.id} mode="reply" onClose={() => setReplyOpen(false)} onSent={() => { setReplyOpen(false); flash('پاسخ ارسال شد.'); onChanged(); }} flash={flash} /> : null}
      {forwardOpen ? <MLetterReplySheet letterId={letter.id} mode="forward" onClose={() => setForwardOpen(false)} onSent={() => { setForwardOpen(false); flash('ارجاع شد.'); onChanged(); }} flash={flash} /> : null}
    </div>
  );
}

function MLetterReplySheet({ letterId, mode, onClose, onSent, flash }: {
  letterId: number;
  mode: 'reply' | 'forward';
  onClose: () => void;
  onSent: () => void;
  flash: (t: string) => void;
}) {
  const [body, setBody] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!body.trim()) return;
    setBusy(true);
    try {
      await api.post(`/letters/${letterId}/${mode}`, { body });
      onSent();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '90dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>{mode === 'reply' ? 'پاسخ به نامه' : 'ارجاعِ نامه'}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>متن</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={6} autoFocus /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !body.trim()}>
              {busy ? '…' : 'ارسال'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

function MNewLetterSheet({ onClose, onCreated, flash }: {
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const [subject, setSubject] = useState('');
  const [body, setBody] = useState('');
  const [priority, setPriority] = useState<'normal' | 'high' | 'urgent'>('normal');
  const [members, setMembers] = useState<Array<{ id: number; full_name: string }>>([]);
  const [picked, setPicked] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<Array<{ id: number; full_name: string }>>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!subject.trim() || picked.length === 0) return;
    setBusy(true);
    try {
      await api.post('/letters', { subject, body, priority, recipient_ids: picked });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '94dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>نامهٔ تازه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>موضوع</label>
            <input value={subject} onChange={(e) => setSubject(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>اولویت</label>
            <div style={{ display: 'flex', gap: 8 }}>
              {(['normal', 'high', 'urgent'] as const).map((p) => (
                <button key={p} type="button"
                  className={priority === p ? 'm-chip on' : 'm-chip'}
                  onClick={() => setPriority(p)}>
                  {p === 'normal' ? 'عادی' : p === 'high' ? 'مهم' : 'فوری'}
                </button>
              ))}
            </div>
          </div>
          <div className="m-field"><label>متن</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={5} /></div>
          <div className="m-section-h">گیرندگان</div>
          <div className="m-list">
            {members.map((m) => {
              const on = picked.includes(m.id);
              return (
                <div className="m-row" key={m.id} onClick={() => setPicked((arr) => on ? arr.filter((id) => id !== m.id) : [...arr, m.id])}>
                  <div className="mr-x"><div className="mr-t">{m.full_name}</div></div>
                  {on ? <Icon name="check" size={16} /> : null}
                </div>
              );
            })}
          </div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !subject.trim() || picked.length === 0}>
              {busy ? '…' : 'ارسال نامه'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
