import { useCallback, useEffect, useRef, useState, type FormEvent, type KeyboardEvent } from 'react';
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

interface PollOption { id: number; text: string; votes_count: number }
interface PollQuestion { id: number; text: string; position: number; options: PollOption[] }
interface Poll {
  id: number;
  conversation_id: number;
  title: string;
  description: string | null;
  state: 'draft' | 'started' | 'ended';
  creator_id: number;
  has_voted: boolean;
  my_option_ids: number[];
  questions: PollQuestion[];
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
  const [polls, setPolls] = useState<Poll[]>([]);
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
  const [recording, setRecording] = useState(false);
  const [recSeconds, setRecSeconds] = useState(0);
  const [pollOpen, setPollOpen] = useState(false);
  const [calling, setCalling] = useState(false);
  const endRef = useRef<HTMLDivElement | null>(null);
  const fileRef = useRef<HTMLInputElement | null>(null);
  const imgRef = useRef<HTMLInputElement | null>(null);
  const inputRef = useRef<HTMLInputElement | null>(null);
  const recorderRef = useRef<MediaRecorder | null>(null);
  const chunksRef = useRef<Blob[]>([]);
  const streamRef = useRef<MediaStream | null>(null);
  const timerRef = useRef<number | null>(null);
  const recStartRef = useRef<number>(0);

  const loadPolls = useCallback(() => {
    api.get<Envelope<Poll[]>>('/polls', { params: { conversation_id: conversation.id } })
      .then((r) => setPolls(r.data.data ?? []))
      .catch(() => setPolls([]));
  }, [conversation.id]);

  const load = useCallback(() => {
    api.get<Envelope<Message[]>>(`/conversations/${conversation.id}/messages`, {
      params: searchQ ? { q: searchQ } : undefined,
    })
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }, [conversation.id, searchQ]);

  useEffect(load, [load]);
  useEffect(loadPolls, [loadPolls]);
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

  /* ───── voice recording ───── */
  function stopTimer(): void {
    if (timerRef.current !== null) { window.clearInterval(timerRef.current); timerRef.current = null; }
  }

  async function uploadVoice(blob: Blob): Promise<void> {
    const seconds = Math.round((Date.now() - recStartRef.current) / 1000);
    const fd = new FormData();
    fd.append('file', new File([blob], 'voice.webm', { type: blob.type || 'audio/webm' }));
    if (seconds > 0) fd.append('duration', String(seconds));
    try {
      const r = await api.post<Envelope<Message>>(`/conversations/${conversation.id}/voice`, fd);
      if (r.data.data) setMessages((arr) => [...(arr ?? []), r.data.data!]);
    } catch { /* ignore */ }
  }

  async function startRecording(): Promise<void> {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      streamRef.current = stream;
      const recorder = new MediaRecorder(stream);
      chunksRef.current = [];
      recorder.ondataavailable = (ev) => { if (ev.data.size > 0) chunksRef.current.push(ev.data); };
      recorder.onstop = () => {
        stream.getTracks().forEach((t) => t.stop());
        streamRef.current = null;
        if (chunksRef.current.length > 0) {
          void uploadVoice(new Blob(chunksRef.current, { type: recorder.mimeType || 'audio/webm' }));
        }
      };
      recorder.start();
      recorderRef.current = recorder;
      recStartRef.current = Date.now();
      setRecording(true);
      setRecSeconds(0);
      timerRef.current = window.setInterval(() => setRecSeconds((s) => s + 1), 1000);
    } catch {
      /* عدم دسترسی به میکروفون — silently ignore */
    }
  }

  function stopRecording(): void {
    recorderRef.current?.stop();
    recorderRef.current = null;
    setRecording(false);
    stopTimer();
  }

  function cancelRecording(): void {
    const recorder = recorderRef.current;
    if (recorder) { recorder.onstop = null; recorder.stop(); }
    streamRef.current?.getTracks().forEach((t) => t.stop());
    streamRef.current = null;
    recorderRef.current = null;
    chunksRef.current = [];
    setRecording(false);
    stopTimer();
  }

  /* ───── call ───── */
  async function startCall(): Promise<void> {
    setCalling(true);
    try {
      const r = await api.post<Envelope<{ link: string }>>(`/conversations/${conversation.id}/call`);
      const link = r.data.data?.link;
      if (link) {
        window.open(link, '_blank', 'noopener,noreferrer');
        load();
      }
    } catch { /* ignore */ }
    finally { setCalling(false); }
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
            <button className="m-tb-btn" onClick={() => setPollOpen(true)} aria-label="نظرسنجی"><Icon name="poll" size={18} /></button>
            <button className="m-tb-btn" disabled={calling} onClick={() => void startCall()} aria-label="تماس">
              <Icon name="phone" size={18} />
            </button>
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
        {polls.length > 0 ? (
          <div style={{ display: 'flex', flexDirection: 'column', gap: 8, marginBottom: 4 }}>
            {polls.map((p) => (
              <MPollCard key={p.id} poll={p} currentUserId={user?.id ?? 0} onChanged={loadPolls} />
            ))}
          </div>
        ) : null}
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

      {recording ? (
        <div style={{
          display: 'flex', gap: 8, alignItems: 'center', padding: 10, borderTop: '1px solid var(--rule)',
          background: 'var(--paper)', paddingBottom: 'calc(10px + env(safe-area-inset-bottom))',
        }}>
          <button type="button" className="m-icon-btn" onClick={cancelRecording} aria-label="انصراف">
            <Icon name="trash" size={14} />
          </button>
          <span style={{
            width: 10, height: 10, borderRadius: '50%', background: 'var(--warn)',
            animation: 'm-pulse 1.1s ease-in-out infinite',
          }} />
          <span style={{ fontFamily: 'var(--mono)', fontSize: 13, color: 'var(--ink-2)' }}>
            {formatRec(recSeconds)}
          </span>
          <span style={{ flex: 1, fontSize: 12, color: 'var(--ink-3)' }}>در حالِ ضبط…</span>
          <button type="button" className="m-icon-btn" onClick={stopRecording}
            style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }} aria-label="ارسال">
            <Icon name="send" size={14} />
          </button>
        </div>
      ) : (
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
        {text.trim() ? (
          <button type="submit" disabled={sending} className="m-icon-btn"
            style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
            <Icon name="send" size={14} />
          </button>
        ) : (
          <button type="button" className="m-icon-btn" onClick={() => void startRecording()} aria-label="ضبطِ صدا">
            <Icon name="mic" size={14} />
          </button>
        )}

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
      )}

      {pollOpen ? (
        <MCreatePollSheet
          conversationId={conversation.id}
          onClose={() => setPollOpen(false)}
          onCreated={() => { setPollOpen(false); loadPolls(); }}
        />
      ) : null}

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

function formatRec(s: number): string {
  const m = Math.floor(s / 60); const r = s % 60;
  return `${String(m).padStart(2, '0')}:${String(r).padStart(2, '0')}`;
}

/* ───────── Poll card (mobile) ───────── */

function MPollCard({ poll, currentUserId, onChanged }: {
  poll: Poll;
  currentUserId: number;
  onChanged: () => void;
}) {
  const [picked, setPicked] = useState<Record<number, number>>({});
  const [busy, setBusy] = useState(false);
  const showResults = poll.has_voted || poll.state === 'ended';

  async function submitVote(): Promise<void> {
    const optionIds = Object.values(picked);
    if (optionIds.length !== poll.questions.length || busy) return;
    setBusy(true);
    try {
      await api.post(`/polls/${poll.id}/vote`, { option_ids: optionIds });
      onChanged();
    } catch { /* ignore */ }
    finally { setBusy(false); }
  }

  async function close(): Promise<void> {
    try { await api.post(`/polls/${poll.id}/close`); onChanged(); }
    catch { /* ignore */ }
  }

  return (
    <div className="anim-fade-up" style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 11 }}>
      <div style={{ display: 'flex', alignItems: 'center', gap: 7, marginBottom: 7 }}>
        <Icon name="poll" size={13} />
        <span style={{ fontWeight: 600, fontSize: 13, flex: 1 }}>{poll.title}</span>
        {poll.state === 'started' && poll.creator_id === currentUserId ? (
          <button onClick={() => void close()} className="m-icon-btn" style={{ fontFamily: 'var(--mono)', fontSize: 9, padding: '3px 7px', width: 'auto', height: 'auto' }}>
            پایان
          </button>
        ) : poll.state === 'ended' ? (
          <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>پایان‌یافته</span>
        ) : null}
      </div>
      {poll.questions.map((q) => {
        const total = q.options.reduce((s, o) => s + o.votes_count, 0);
        return (
          <div key={q.id} style={{ marginBottom: 8 }}>
            <div style={{ fontSize: 12, color: 'var(--ink-2)', marginBottom: 6 }}>{q.text}</div>
            <div style={{ display: 'flex', flexDirection: 'column', gap: 4 }}>
              {q.options.map((o) => {
                const mine = poll.my_option_ids.includes(o.id);
                const isPicked = picked[q.id] === o.id;
                const pct = total > 0 ? Math.round((o.votes_count / total) * 100) : 0;
                if (showResults) {
                  return (
                    <div key={o.id} style={{
                      position: 'relative', border: '1px solid var(--rule)', padding: '7px 9px',
                      background: mine ? 'var(--accent-soft)' : 'var(--paper-2)', overflow: 'hidden',
                    }}>
                      <span style={{ position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${pct}%`, background: 'var(--paper-sunk)', opacity: 0.7 }} />
                      <div style={{ position: 'relative', display: 'flex', fontSize: 12 }}>
                        <span style={{ flex: 1 }}>{o.text}{mine ? ' ✓' : ''}</span>
                        <span style={{ fontFamily: 'var(--mono)', color: 'var(--ink-3)' }}>{pct}٪ · {o.votes_count}</span>
                      </div>
                    </div>
                  );
                }
                return (
                  <div key={o.id} onClick={() => setPicked((p) => ({ ...p, [q.id]: o.id }))} style={{
                    border: isPicked ? '1px solid var(--ink)' : '1px solid var(--rule)',
                    background: isPicked ? 'var(--accent-soft)' : 'var(--paper-2)',
                    padding: '7px 9px', fontSize: 12, cursor: 'pointer',
                  }}>
                    {o.text}
                  </div>
                );
              })}
            </div>
          </div>
        );
      })}
      {!showResults ? (
        <button className="m-btn primary block" disabled={busy || Object.keys(picked).length !== poll.questions.length}
          onClick={() => void submitVote()}>
          ثبتِ رأی
        </button>
      ) : null}
    </div>
  );
}

/* ───────── Create-Poll sheet (mobile) ───────── */

function MCreatePollSheet({ conversationId, onClose, onCreated }: {
  conversationId: number;
  onClose: () => void;
  onCreated: () => void;
}) {
  const [title, setTitle] = useState('');
  const [question, setQuestion] = useState('');
  const [options, setOptions] = useState<string[]>([]);
  const [draft, setDraft] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  function addOption(e: KeyboardEvent<HTMLInputElement>): void {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    if (!draft.trim()) return;
    setOptions((p) => [...p, draft.trim()]);
    setDraft('');
  }

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (options.length < 2) { setError('حداقل دو گزینه لازم است.'); return; }
    setBusy(true);
    try {
      await api.post('/polls', {
        conversation_id: conversationId,
        title,
        questions: [{ text: question || title, options }],
      });
      onCreated();
    } catch (err) { setError(apiError(err)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>نظرسنجیِ جدید</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <form className="m-dbody" onSubmit={submit}>
          {error ? <div style={{ margin: '0 14px 8px', padding: 8, background: 'var(--warn-soft, #fee)', color: 'var(--warn)', fontSize: 12 }}>{error}</div> : null}
          <div className="m-field">
            <label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus required />
          </div>
          <div className="m-field">
            <label>پرسش (اختیاری)</label>
            <input value={question} onChange={(e) => setQuestion(e.target.value)} placeholder="در نبودِ پرسش، عنوان استفاده می‌شود" />
          </div>
          <div className="m-field">
            <label>گزینه‌ها</label>
            {options.map((o, i) => (
              <div key={i} style={{ display: 'flex', alignItems: 'center', gap: 6, padding: '5px 0', borderBottom: '1px solid var(--rule-soft)' }}>
                <span style={{ flex: 1, fontSize: 13 }}>{o}</span>
                <button type="button" className="m-icon-btn" style={{ width: 24, height: 24 }}
                  onClick={() => setOptions((p) => p.filter((_, x) => x !== i))}>
                  <Icon name="close" size={11} />
                </button>
              </div>
            ))}
            <input
              value={draft}
              onChange={(e) => setDraft(e.target.value)}
              onKeyDown={addOption}
              placeholder="+ افزودن گزینه (Enter)"
              style={{ width: '100%', border: '1px dashed var(--rule)', background: 'transparent', padding: '8px 9px', fontSize: 13, marginTop: 7, outline: 'none' }}
            />
          </div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim() || options.length < 2}>
              {busy ? 'در حال ساخت…' : 'ساختِ نظرسنجی'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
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
