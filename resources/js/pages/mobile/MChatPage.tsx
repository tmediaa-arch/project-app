import { useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative, initials } from '@/lib/format';
import { MobileSubHeader } from '@/components/MobileShell';

interface Member { id: number; full_name: string }
interface Message {
  id: number; type: string; body: string;
  edited_at: string | null;
  sender?: { id: number; full_name: string };
  attachment?: { url: string; mime_type: string | null; size_bytes: number } | null;
  reply_to_id?: number | null;
  reply_to?: { id: number; body: string; type: string; sender_name: string | null } | null;
  created_at: string | null;
}
interface Conversation {
  id: number;
  type: 'direct' | 'group' | 'channel';
  title: string | null;
  pinned_message?: Message | null;
  members?: Member[];
}

const EMOJIS = ['😀','😁','😂','😊','😍','😎','🤔','😢','😡','👍','👎','👌','🙏','👏','🔥','💯','❤️','🎉','✨','🚀','⭐','📌','📞','✏️'];

export function MChatPage() {
  const { user } = useAuth();
  const t = useT();
  const [conversations, setConversations] = useState<Conversation[] | null>(null);
  const [selected, setSelected] = useState<Conversation | null>(null);
  const [tab, setTab] = useState<'all' | 'groups' | 'direct'>('all');
  const [createOpen, setCreateOpen] = useState(false);

  const load = useCallback(() => {
    api.get<Envelope<Conversation[]>>('/conversations')
      .then((r) => setConversations(r.data.data ?? []))
      .catch(() => setConversations([]));
  }, []);

  useEffect(load, [load]);

  function name(c: Conversation): string {
    if (c.title) return c.title;
    const other = (c.members ?? []).find((m) => m.id !== user?.id);
    return other?.full_name ?? 'گفتگو';
  }

  const visible = (conversations ?? []).filter((c) => {
    if (tab === 'all') return true;
    if (tab === 'direct') return c.type === 'direct';
    return c.type === 'group' || c.type === 'channel';
  });

  if (selected) {
    return <MChatThread conversation={selected} title={name(selected)} onBack={() => setSelected(null)} />;
  }

  return (
    <>
      <div className="m-tabs anim-fade-up">
        <button className={tab === 'all' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('all')}>{t('chat.tab_all')}</button>
        <button className={tab === 'groups' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('groups')}>{t('chat.tab_groups')}</button>
        <button className={tab === 'direct' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('direct')}>{t('chat.tab_direct')}</button>
      </div>

      {conversations === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={64} /></div>
      ) : visible.length === 0 ? (
        <div className="m-empty">
          <span className="ie"><Icon name="chat" size={22} /></span>
          {t('common.empty')}
        </div>
      ) : (
        <div className="m-list anim-stagger">
          {visible.map((c) => (
            <div className="m-row" key={c.id} onClick={() => setSelected(c)}>
              <span className="mr-ic" style={{
                background: c.type === 'group' ? 'var(--accent-soft)' : c.type === 'channel' ? 'var(--ink)' : 'var(--paper-sunk)',
                color: c.type === 'channel' ? '#fff' : c.type === 'group' ? 'var(--accent-ink)' : 'var(--ink-2)',
                borderRadius: '50%', fontSize: 11, fontWeight: 600,
              }}>{initials(name(c))}</span>
              <div className="mr-x">
                <div className="mr-t">{name(c)}</div>
                <div className="mr-s">
                  {c.type === 'direct' ? t('chat.type_direct') : c.type === 'group' ? t('chat.type_group') : t('chat.type_channel')}
                  {c.pinned_message ? ` · 📌 ${c.pinned_message.body.slice(0, 30)}` : ''}
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label={t('chat.new_conversation')}>
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MNewConversationSheet onClose={() => setCreateOpen(false)} onCreated={() => { setCreateOpen(false); load(); }} />
      ) : null}
    </>
  );
}

/* ───────── Thread (full-screen) ───────── */

function MChatThread({ conversation, title, onBack }: {
  conversation: Conversation;
  title: string;
  onBack: () => void;
}) {
  const { user } = useAuth();
  const t = useT();
  const [messages, setMessages] = useState<Message[] | null>(null);
  const [text, setText] = useState('');
  const [sending, setSending] = useState(false);
  const [pinned, setPinned] = useState<Message | null>(conversation.pinned_message ?? null);
  const [replyingTo, setReplyingTo] = useState<Message | null>(null);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [editText, setEditText] = useState('');
  const [emojiOpen, setEmojiOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQ, setSearchQ] = useState('');
  const [actionFor, setActionFor] = useState<Message | null>(null);
  const endRef = useRef<HTMLDivElement | null>(null);
  const fileRef = useRef<HTMLInputElement | null>(null);
  const imgRef = useRef<HTMLInputElement | null>(null);
  const inputRef = useRef<HTMLInputElement | null>(null);

  const load = useCallback(() => {
    api.get<Envelope<Message[]>>(`/conversations/${conversation.id}/messages`, {
      params: searchQ ? { q: searchQ } : undefined,
    })
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }, [conversation.id, searchQ]);

  useEffect(load, [load]);
  useEffect(() => { if (!searchQ) endRef.current?.scrollIntoView(); }, [messages, searchQ]);

  async function send(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    setSending(true);
    try {
      const r = await api.post<Envelope<Message>>(`/conversations/${conversation.id}/messages`, {
        body: text, type: 'text', reply_to_id: replyingTo?.id ?? null,
      });
      setText('');
      setReplyingTo(null);
      if (r.data.data) setMessages((arr) => [...(arr ?? []), r.data.data!]);
    } catch { /* ignore */ }
    finally { setSending(false); }
  }

  async function uploadFile(file: File): Promise<void> {
    const fd = new FormData();
    fd.append('file', file);
    if (replyingTo) fd.append('reply_to_id', String(replyingTo.id));
    try {
      const r = await api.post<Envelope<Message>>(`/conversations/${conversation.id}/attachments`, fd);
      if (r.data.data) setMessages((arr) => [...(arr ?? []), r.data.data!]);
      setReplyingTo(null);
    } catch { /* ignore */ }
  }

  async function startEdit(m: Message): Promise<void> {
    setEditingId(m.id);
    setEditText(m.body);
    setActionFor(null);
  }

  async function saveEdit(): Promise<void> {
    if (editingId === null || !editText.trim()) return;
    try {
      const r = await api.put<Envelope<Message>>(`/conversations/${conversation.id}/messages/${editingId}`, { body: editText });
      if (r.data.data) {
        const updated = r.data.data;
        setMessages((arr) => (arr ?? []).map((x) => x.id === updated.id ? updated : x));
      }
    } catch { /* ignore */ }
    setEditingId(null);
  }

  async function pinMsg(m: Message): Promise<void> {
    try { await api.post(`/conversations/${conversation.id}/messages/${m.id}/pin`); setPinned(m); setActionFor(null); }
    catch { /* ignore */ }
  }
  async function unpinMsg(): Promise<void> {
    try { await api.delete(`/conversations/${conversation.id}/pin`); setPinned(null); }
    catch { /* ignore */ }
  }
  async function deleteMsg(m: Message): Promise<void> {
    if (!window.confirm('این پیام حذف شود؟')) return;
    try {
      await api.delete(`/conversations/${conversation.id}/messages/${m.id}`);
      setMessages((arr) => (arr ?? []).filter((x) => x.id !== m.id));
      if (pinned?.id === m.id) setPinned(null);
      setActionFor(null);
    } catch { /* ignore */ }
  }

  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={title}
        subtitle={conversation.type === 'direct' ? t('chat.type_direct') : conversation.type === 'group' ? t('chat.type_group') : t('chat.type_channel')}
        onBack={onBack}
        right={
          <>
            <button className="m-tb-btn" onClick={() => setSearchOpen((v) => !v)}><Icon name="search" size={18} /></button>
            <button className="m-tb-btn"><Icon name="phone" size={18} /></button>
            <button className="m-tb-btn"><Icon name="more" size={18} /></button>
          </>
        }
      />

      {searchOpen ? (
        <div style={{ display: 'flex', gap: 7, padding: 8, background: 'var(--paper-2)', borderBottom: '1px solid var(--rule)' }}>
          <input
            value={searchQ} onChange={(e) => setSearchQ(e.target.value)}
            placeholder={t('chat.search_in_chat')} autoFocus
            style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper)', padding: '7px 10px', fontSize: 13 }}
          />
          <button className="m-icon-btn" onClick={() => { setSearchQ(''); setSearchOpen(false); }}><Icon name="close" size={13} /></button>
        </div>
      ) : null}

      {pinned ? (
        <div style={{ display: 'flex', alignItems: 'center', gap: 8, padding: '8px 14px', background: 'var(--accent-soft)', borderBottom: '1px solid var(--rule)' }}>
          <Icon name="pin" size={13} />
          <div style={{ flex: 1, minWidth: 0 }}>
            <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--accent-ink)' }}>سنجاق</div>
            <div style={{ fontSize: 12, whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis' }}>
              {pinned.type === 'voice' ? '🎤 پیامِ صوتی' : pinned.body}
            </div>
          </div>
          <button className="m-icon-btn" onClick={() => void unpinMsg()}><Icon name="close" size={12} /></button>
        </div>
      ) : null}

      <div style={{ flex: 1, overflowY: 'auto', padding: 14, display: 'flex', flexDirection: 'column', gap: 8 }}>
        {messages === null ? (
          <SkeletonRows count={6} height={48} />
        ) : messages.length === 0 ? (
          <div className="m-empty">{searchQ ? t('chat.no_results') : t('chat.no_messages')}</div>
        ) : messages.map((m, i) => {
          const own = m.sender?.id === user?.id;
          const prev = i > 0 ? messages[i - 1] : null;
          const showDate = !prev || !sameDay(prev.created_at, m.created_at);
          return (
            <Fragment key={m.id}>
              {showDate ? (
                <div style={{ alignSelf: 'center', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)',
                  background: 'var(--paper)', padding: '3px 10px', border: '1px solid var(--rule)', borderRadius: 10, margin: '4px 0' }}>
                  {dateLabel(m.created_at)}
                </div>
              ) : null}
              <div className="anim-fade-up" style={{
                alignSelf: own ? 'flex-end' : 'flex-start', maxWidth: '78%',
                background: own ? 'var(--accent-soft)' : 'var(--paper)',
                border: '1px solid var(--rule)', padding: '8px 11px', cursor: 'pointer',
              }}
                onClick={() => setActionFor(m)}>
                {!own ? (
                  <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginBottom: 3 }}>
                    {m.sender?.full_name}
                  </div>
                ) : null}
                {m.reply_to ? (
                  <div style={{ borderInlineStart: '3px solid var(--accent)', padding: '4px 7px', background: 'var(--paper-2)', marginBottom: 5, fontSize: 11 }}>
                    <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--accent-ink)' }}>{m.reply_to.sender_name}</div>
                    <div style={{ whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis' }}>
                      {m.reply_to.type === 'voice' ? '🎤 پیامِ صوتی' : m.reply_to.body}
                    </div>
                  </div>
                ) : null}
                {editingId === m.id ? (
                  <div style={{ display: 'flex', gap: 5 }}>
                    <input value={editText} onChange={(e) => setEditText(e.target.value)} autoFocus
                      style={{ flex: 1, border: '1px solid var(--ink)', background: 'var(--paper)', padding: '5px 9px', fontSize: 13, outline: 'none' }} />
                    <button className="m-icon-btn" style={{ width: 28, height: 28 }} onClick={() => void saveEdit()}><Icon name="check" size={13} /></button>
                    <button className="m-icon-btn" style={{ width: 28, height: 28 }} onClick={() => setEditingId(null)}><Icon name="close" size={13} /></button>
                  </div>
                ) : m.type === 'voice' && m.attachment ? (
                  <audio controls src={m.attachment.url} style={{ height: 36, maxWidth: 220, display: 'block' }} />
                ) : m.type === 'image' && m.attachment ? (
                  <img src={m.attachment.url} alt="" style={{ maxWidth: '100%', maxHeight: 260, display: 'block' }} />
                ) : m.type === 'file' && m.attachment ? (
                  <a href={m.attachment.url} target="_blank" rel="noreferrer" style={{ display: 'inline-flex', alignItems: 'center', gap: 6, padding: '6px 10px', background: 'var(--paper-2)', border: '1px solid var(--rule)', fontSize: 12 }}>
                    <Icon name="paperclip" size={12} />{m.body || 'فایل'}
                  </a>
                ) : (
                  <div style={{ fontSize: 13.5, lineHeight: 1.6, whiteSpace: 'pre-wrap', wordBreak: 'break-word' }}>{m.body}</div>
                )}
                <div style={{ fontFamily: 'var(--mono)', fontSize: 8.5, color: 'var(--ink-3)', marginTop: 4, textAlign: 'end' }}>
                  {faRelative(m.created_at)} {m.edited_at ? '· ویرایش‌شده' : ''}
                </div>
              </div>
            </Fragment>
          );
        })}
        <div ref={endRef} />
      </div>

      {replyingTo ? (
        <div style={{ display: 'flex', gap: 9, padding: '7px 12px', background: 'var(--paper-2)', borderTop: '1px solid var(--rule)' }}>
          <span style={{ width: 3, alignSelf: 'stretch', background: 'var(--accent)' }} />
          <div style={{ flex: 1, minWidth: 0 }}>
            <div style={{ fontSize: 10, color: 'var(--accent-ink)', fontFamily: 'var(--mono)' }}>پاسخ به {replyingTo.sender?.full_name}</div>
            <div style={{ fontSize: 12, whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis' }}>{replyingTo.body}</div>
          </div>
          <button className="m-icon-btn" style={{ width: 28, height: 28 }} onClick={() => setReplyingTo(null)}><Icon name="close" size={12} /></button>
        </div>
      ) : null}

      <form onSubmit={send} style={{
        display: 'flex', gap: 6, padding: 8, borderTop: '1px solid var(--rule)', background: 'var(--paper)',
        paddingBottom: 'calc(8px + env(safe-area-inset-bottom))', position: 'relative',
      }}>
        <button type="button" className="m-icon-btn" onClick={() => fileRef.current?.click()}><Icon name="paperclip" size={14} /></button>
        <button type="button" className="m-icon-btn" onClick={() => imgRef.current?.click()}><Icon name="image" size={14} /></button>
        <button type="button" className="m-icon-btn" onClick={() => setEmojiOpen((v) => !v)}><Icon name="smile" size={14} /></button>
        <input
          ref={inputRef}
          value={text} onChange={(e) => setText(e.target.value)}
          placeholder={t('chat.placeholder_message')}
          style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '9px 11px', fontSize: 14, outline: 'none', fontFamily: 'var(--sans)' }}
        />
        <input type="file" ref={fileRef} style={{ display: 'none' }} onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadFile(f); e.target.value = ''; }} />
        <input type="file" accept="image/*,video/*" ref={imgRef} style={{ display: 'none' }} onChange={(e) => { const f = e.target.files?.[0]; if (f) void uploadFile(f); e.target.value = ''; }} />
        <button type="submit" disabled={sending || !text.trim()} className="m-icon-btn"
          style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
          <Icon name="send" size={14} />
        </button>

        {emojiOpen ? (
          <div style={{
            position: 'absolute', bottom: 'calc(100% + 4px)', insetInlineStart: 8, width: 280,
            background: 'var(--paper)', border: '1px solid var(--ink)', padding: 9,
            display: 'grid', gridTemplateColumns: 'repeat(8, 1fr)', gap: 3, zIndex: 30,
          }} className="anim-scale-in">
            {EMOJIS.map((e) => (
              <button key={e} type="button" style={{ width: 28, height: 28, fontSize: 18, border: 'none', background: 'transparent', cursor: 'pointer' }}
                onClick={() => { setText((t) => t + e); setEmojiOpen(false); inputRef.current?.focus(); }}>
                {e}
              </button>
            ))}
          </div>
        ) : null}
      </form>

      {actionFor ? (
        <div className="m-drawer">
          <div className="ds-scrim" onClick={() => setActionFor(null)} />
          <div className="m-sheet">
            <div className="m-dgrab" />
            <div className="m-dbody">
              <div className="m-list">
                <div className="m-row" onClick={() => { setReplyingTo(actionFor); setActionFor(null); inputRef.current?.focus(); }}>
                  <span className="mr-ic"><Icon name="reply" size={16} /></span>
                  <div className="mr-x"><div className="mr-t">پاسخ</div></div>
                </div>
                {actionFor.sender?.id === user?.id ? (
                  <div className="m-row" onClick={() => void startEdit(actionFor)}>
                    <span className="mr-ic"><Icon name="edit" size={16} /></span>
                    <div className="mr-x"><div className="mr-t">ویرایش</div></div>
                  </div>
                ) : null}
                <div className="m-row" onClick={() => void pinMsg(actionFor)}>
                  <span className="mr-ic"><Icon name="pin" size={16} /></span>
                  <div className="mr-x"><div className="mr-t">سنجاق</div></div>
                </div>
                <div className="m-row" onClick={() => {
                  if (navigator.clipboard) navigator.clipboard.writeText(actionFor.body);
                  setActionFor(null);
                }}>
                  <span className="mr-ic"><Icon name="copy" size={16} /></span>
                  <div className="mr-x"><div className="mr-t">کپی متن</div></div>
                </div>
                <div className="m-row" onClick={() => void deleteMsg(actionFor)} style={{ color: 'var(--warn)' }}>
                  <span className="mr-ic" style={{ color: 'var(--warn)' }}><Icon name="trash" size={16} /></span>
                  <div className="mr-x"><div className="mr-t" style={{ color: 'var(--warn)' }}>حذف</div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      ) : null}
    </div>
  );
}

/* ───────── New Conversation Sheet ───────── */

function MNewConversationSheet({ onClose, onCreated }: { onClose: () => void; onCreated: () => void }) {
  const t = useT();
  const [type, setType] = useState<'group' | 'channel'>('group');
  const [title, setTitle] = useState('');
  const [members, setMembers] = useState<Member[]>([]);
  const [picked, setPicked] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<Member[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  async function submit(): Promise<void> {
    if (!title.trim()) return;
    setBusy(true);
    try {
      await api.post('/conversations', { type, title, member_ids: picked });
      onCreated();
    } catch (e) { /* ignore */ void apiError(e); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>{t('chat.new_conversation')}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div style={{ display: 'flex', gap: 8, padding: 14 }}>
            <button type="button" className={type === 'group' ? 'm-chip on' : 'm-chip'} onClick={() => setType('group')}>{t('chat.type_group')}</button>
            <button type="button" className={type === 'channel' ? 'm-chip on' : 'm-chip'} onClick={() => setType('channel')}>{t('chat.type_channel')}</button>
          </div>
          <div className="m-field"><label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: تیم محصول" /></div>
          <div className="m-section-h">اعضا</div>
          <div className="m-list">
            {members.map((m) => {
              const on = picked.includes(m.id);
              return (
                <div className="m-row" key={m.id} onClick={() => setPicked((arr) => on ? arr.filter((id) => id !== m.id) : [...arr, m.id])}>
                  <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(m.full_name)}</span>
                  <div className="mr-x"><div className="mr-t">{m.full_name}</div></div>
                  {on ? <Icon name="check" size={16} /> : null}
                </div>
              );
            })}
          </div>
          <div style={{ padding: 14 }}>
            <button className="m-btn primary block" disabled={busy || !title.trim() || picked.length === 0} onClick={() => void submit()}>
              {busy ? '…' : t('common.create')}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

function Fragment({ children }: { children: React.ReactNode }) {
  return <>{children}</>;
}

function sameDay(a: string | null, b: string | null): boolean {
  if (!a || !b) return false;
  const da = new Date(a); const db = new Date(b);
  return da.getFullYear() === db.getFullYear()
    && da.getMonth() === db.getMonth()
    && da.getDate() === db.getDate();
}

function dateLabel(iso: string | null): string {
  if (!iso) return '';
  const d = new Date(iso);
  const today = new Date();
  const yest = new Date(); yest.setDate(today.getDate() - 1);
  if (d.toDateString() === today.toDateString()) return 'امروز';
  if (d.toDateString() === yest.toDateString()) return 'دیروز';
  return d.toLocaleDateString('fa-IR', { day: 'numeric', month: 'long', year: 'numeric' });
}
