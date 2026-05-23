import React, { useCallback, useEffect, useRef, useState, type FormEvent, type KeyboardEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { echo } from '@/lib/echo';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { VoiceRecorder } from '@/components/VoiceRecorder';
import { VoicePlayer } from '@/components/VoicePlayer';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/pages/chat.css';

interface Member { id: number; full_name: string }
interface MemberRead { user_id: number; last_read_message_id: number | null }
interface Message {
  id: number;
  type: string;
  body: string;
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
  members_count?: number;
  members?: Member[];
  member_reads?: MemberRead[];
  pinned_message?: Message | null;
  my_role?: string | null;
  channel?: string;
  presence_channel?: string;
  unread_count?: number;
  notifications_enabled?: boolean;
  last_message?: {
    id: number;
    type: string;
    body: string;
    sender_name: string | null;
    created_at: string | null;
  } | null;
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

const TYPE_LABEL: Record<string, string> = { direct: 'شخصی', group: 'گروه', channel: 'کانال' };

const EMOJI_LIST = [
  '😀', '😁', '😂', '🤣', '😊', '😍', '😎', '🤔',
  '😢', '😭', '😡', '😱', '😴', '🤝', '👍', '👎',
  '👌', '🙏', '👏', '🔥', '💯', '❤️', '🎉', '✨',
  '🚀', '⭐', '☑️', '⏰', '📌', '📎', '✏️', '📞',
];

/** نمایشِ متنِ پیام با رنگ‌بندیِ هشتگ و منشن (آیتم #356). */
function renderMessageBody(body: string): React.ReactNode {
  if (!body) return null;
  // الگو: #هشتگ یا @منشن (شامل کاراکترهای فارسی)
  const parts = body.split(/(#[؀-ۿA-Za-z0-9_]+|@[؀-ۿA-Za-z0-9_]+)/g);
  return parts.map((p, i) => {
    if (p.startsWith('#')) {
      return <span key={i} style={{ color: 'var(--accent)', fontWeight: 500 }}>{p}</span>;
    }
    if (p.startsWith('@')) {
      return <span key={i} style={{ color: 'var(--accent-ink)', background: 'var(--accent-soft)', padding: '0 4px', borderRadius: 3 }}>{p}</span>;
    }
    return <React.Fragment key={i}>{p}</React.Fragment>;
  });
}

/** کلاسِ رنگِ پایدارِ آواتارِ شخصی بر اساس hash نام (c0..c7). */
function avatarColorClass(name: string): string {
  let h = 0;
  for (let i = 0; i < name.length; i++) h = (h * 31 + name.charCodeAt(i)) >>> 0;
  return 'c' + (h % 8);
}

function sameDay(a: string | null, b: string | null): boolean {
  if (!a || !b) return false;
  const da = new Date(a); const db = new Date(b);
  return da.getFullYear() === db.getFullYear()
    && da.getMonth() === db.getMonth()
    && da.getDate() === db.getDate();
}

function formatDateLabel(iso: string | null): string {
  if (!iso) return '';
  const d = new Date(iso);
  const today = new Date();
  const yest = new Date(); yest.setDate(today.getDate() - 1);
  if (d.toDateString() === today.toDateString()) return 'امروز';
  if (d.toDateString() === yest.toDateString()) return 'دیروز';
  return d.toLocaleDateString('fa-IR', { day: 'numeric', month: 'long', year: 'numeric' });
}

export function ChatPage() {
  const { user } = useAuth();
  const [conversations, setConversations] = useState<Conversation[] | null>(null);
  const [tab, setTab] = useState<'all' | 'groups' | 'direct'>('all');
  const [selected, setSelected] = useState<Conversation | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  function convName(c: Conversation): string {
    if (c.title) return c.title;
    const other = (c.members ?? []).find((m) => m.id !== user?.id);
    return other?.full_name ?? 'گفتگوی شخصی';
  }

  const loadConversations = useCallback(() => {
    api
      .get<Envelope<Conversation[]>>('/conversations')
      .then((r) => {
        const list = r.data.data ?? [];
        setConversations(list);
        // اگر URL پارامترِ conversation داشت، آن گفتگو را به‌صورتِ خودکار باز کن.
        const params = new URLSearchParams(window.location.search);
        const cid = params.get('conversation');
        if (cid) {
          const found = list.find((c) => String(c.id) === cid);
          if (found) setSelected(found);
        }
      })
      .catch(() => setConversations([]));
  }, []);

  useEffect(loadConversations, [loadConversations]);

  const visible = (conversations ?? []).filter((c) => {
    if (tab === 'all') return true;
    if (tab === 'direct') return c.type === 'direct';
    return c.type === 'group' || c.type === 'channel';
  });

  return (
    <div className="chat">
      <div className={selected ? 'conv-list hide-m' : 'conv-list'}>
        <div className="conv-list-h">
          <div className="clt">
            <h2>گفتگوها</h2>
            <button className="btn-sm" onClick={() => setCreateOpen(true)}>
              <Icon name="plus" size={12} />
            </button>
          </div>
        </div>
        <div className="conv-tabs">
          <button className={tab === 'all' ? 'conv-tab on' : 'conv-tab'} onClick={() => setTab('all')}>همه</button>
          <button className={tab === 'groups' ? 'conv-tab on' : 'conv-tab'} onClick={() => setTab('groups')}>گروه‌ها</button>
          <button className={tab === 'direct' ? 'conv-tab on' : 'conv-tab'} onClick={() => setTab('direct')}>شخصی</button>
        </div>
        <div className="conv-scroll">
          {conversations === null ? (
            <SkeletonRows count={6} height={56} />
          ) : visible.length === 0 ? (
            <div className="dcard-empty">گفتگویی وجود ندارد.</div>
          ) : (
            visible.map((c) => {
              const name = convName(c);
              const colorClass = c.type === 'direct' ? avatarColorClass(name) : c.type;
              const unread = c.unread_count ?? 0;
              const preview = c.last_message
                ? (c.last_message.type === 'voice' ? '🎤 پیام صوتی'
                  : c.last_message.type === 'image' ? '🖼 تصویر'
                  : c.last_message.type === 'file' ? '📎 فایل'
                  : c.last_message.body)
                : 'هنوز پیامی نیست';
              const time = c.last_message?.created_at ? faRelative(c.last_message.created_at) : '';
              return (
                <div
                  key={c.id}
                  className={selected?.id === c.id ? 'conv-row on' : 'conv-row'}
                  onClick={() => setSelected(c)}
                >
                  <span className={`conv-av ${colorClass}`}>
                    {c.type === 'direct' ? initials(name) : name.slice(0, 2)}
                  </span>
                  <div className="conv-cx">
                    <div className="conv-r1">
                      <div className="conv-nm">{name}</div>
                      {c.notifications_enabled === false ? (
                        <span className="conv-mute" title="بی‌صدا">🔕</span>
                      ) : null}
                      {c.pinned_message ? (
                        <span className="conv-pin" title="پیامِ سنجاق‌شده"><Icon name="pin" size={10} /></span>
                      ) : null}
                      <span className="conv-time">{time}</span>
                    </div>
                    <div className="conv-r2">
                      <div className={unread > 0 ? 'conv-prev unread' : 'conv-prev'}>{preview}</div>
                      {unread > 0 ? (
                        <span className="conv-badge">{faNum(unread > 99 ? '۹۹+' : String(unread))}</span>
                      ) : null}
                    </div>
                  </div>
                </div>
              );
            })
          )}
        </div>
      </div>

      <div className={selected ? 'chat-main' : 'chat-main hide-m'}>
        {selected ? (
          <ChatThread
            key={selected.id}
            conversation={selected}
            title={convName(selected)}
            onBack={() => setSelected(null)}
            flash={flash}
          />
        ) : (
          <div className="chat-empty">یک گفتگو را برای مشاهدهٔ پیام‌ها انتخاب کنید.</div>
        )}
      </div>

      {createOpen ? (
        <NewConversationModal
          onClose={() => setCreateOpen(false)}
          onCreated={() => { setCreateOpen(false); loadConversations(); flash('گفتگو ساخته شد.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function ChatThread({ conversation, title, onBack, flash }: {
  conversation: Conversation;
  title: string;
  onBack: () => void;
  flash: (t: string) => void;
}) {
  const { user } = useAuth();
  const [messages, setMessages] = useState<Message[] | null>(null);
  const [polls, setPolls] = useState<Poll[]>([]);
  const [text, setText] = useState('');
  const [sending, setSending] = useState(false);
  const [pollOpen, setPollOpen] = useState(false);
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [recording, setRecording] = useState(false);
  const [pinned, setPinned] = useState<Message | null>(conversation.pinned_message ?? null);
  const [taskFor, setTaskFor] = useState<Message | null>(null);
  const [onlineIds, setOnlineIds] = useState<number[]>([]);
  const [othersLastRead, setOthersLastRead] = useState(() =>
    (conversation.member_reads ?? [])
      .filter((r) => r.user_id !== user?.id)
      .reduce((max, r) => Math.max(max, r.last_read_message_id ?? 0), 0),
  );
  const [replyingTo, setReplyingTo] = useState<Message | null>(null);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [editText, setEditText] = useState('');
  const [emojiOpen, setEmojiOpen] = useState(false);
  const [mentionOpen, setMentionOpen] = useState(false);
  const [mentionFilter, setMentionFilter] = useState('');
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [typingUsers, setTypingUsers] = useState<{ id: number; name: string }[]>([]);
  const endRef = useRef<HTMLDivElement | null>(null);
  const fileInputRef = useRef<HTMLInputElement | null>(null);
  const imgInputRef = useRef<HTMLInputElement | null>(null);
  const composerRef = useRef<HTMLInputElement | null>(null);
  const lastMarkedRef = useRef(0);
  const lastTypingRef = useRef(0);
  const presenceChannelRef = useRef<{ whisper: (e: string, p: unknown) => void } | null>(null);

  const canPost =
    conversation.type !== 'channel' ||
    user?.role === 'owner' ||
    user?.role === 'admin' ||
    conversation.my_role === 'admin';

  const load = useCallback(() => {
    api
      .get<Envelope<Message[]>>(`/conversations/${conversation.id}/messages`, {
        params: searchQuery ? { q: searchQuery } : undefined,
      })
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }, [conversation.id, searchQuery]);

  const loadPolls = useCallback(() => {
    api
      .get<Envelope<Poll[]>>('/polls', { params: { conversation_id: conversation.id } })
      .then((r) => setPolls(r.data.data ?? []))
      .catch(() => setPolls([]));
  }, [conversation.id]);

  useEffect(load, [load]);
  useEffect(loadPolls, [loadPolls]);
  useEffect(() => {
    endRef.current?.scrollIntoView();
  }, [messages]);

  const appendMessage = useCallback((m: Message) => {
    setMessages((prev) => {
      const list = prev ?? [];
      if (list.some((x) => x.id === m.id)) return list;
      return [...list, m];
    });
  }, []);

  // اشتراکِ کانالِ خصوصیِ گفتگو — دریافتِ بی‌درنگِ پیام و رسیدِ خواندن.
  useEffect(() => {
    const client = echo;
    const channel = conversation.channel;
    if (!client || !channel) return;
    const ch = client.private(channel);
    ch.listen('.message.sent', (e: { message: Message }) => appendMessage(e.message));
    ch.listen('.message.read', (e: { user_id: number; last_read_message_id: number }) => {
      if (e.user_id !== user?.id) {
        setOthersLastRead((prev) => Math.max(prev, e.last_read_message_id));
      }
    });
    return () => { client.leave(channel); };
  }, [conversation.channel, appendMessage, user?.id]);

  // پیوستن به کانالِ حضور — نمایشِ کاربرانِ آنلاین + typing.
  useEffect(() => {
    const client = echo;
    const channel = conversation.presence_channel;
    if (!client || !channel) return;
    const ch = client.join(channel)
      .here((users: { id: number }[]) => setOnlineIds(users.map((u) => u.id)))
      .joining((u: { id: number }) => setOnlineIds((prev) => (prev.includes(u.id) ? prev : [...prev, u.id])))
      .leaving((u: { id: number }) => setOnlineIds((prev) => prev.filter((id) => id !== u.id)))
      .listenForWhisper('typing', (e: { id: number; name: string }) => {
        if (e.id === user?.id) return;
        setTypingUsers((prev) => {
          if (prev.some((t) => t.id === e.id)) return prev;
          return [...prev, e];
        });
        window.setTimeout(() => {
          setTypingUsers((prev) => prev.filter((t) => t.id !== e.id));
        }, 3000);
      });
    presenceChannelRef.current = ch as { whisper: (e: string, p: unknown) => void };
    return () => { client.leave(channel); presenceChannelRef.current = null; };
  }, [conversation.presence_channel, user?.id]);

  function emitTyping(): void {
    const now = Date.now();
    if (now - lastTypingRef.current < 1800) return;
    lastTypingRef.current = now;
    presenceChannelRef.current?.whisper('typing', {
      id: user?.id ?? 0,
      name: user?.full_name ?? '',
    });
  }

  // علامت‌گذاریِ آخرین پیامِ دریافتی به‌عنوان خوانده‌شده.
  useEffect(() => {
    if (!messages || messages.length === 0) return;
    const last = messages[messages.length - 1];
    if (last.sender?.id === user?.id || last.id <= lastMarkedRef.current) return;
    lastMarkedRef.current = last.id;
    api.post(`/conversations/${conversation.id}/messages/${last.id}/read`).catch(() => {});
  }, [messages, conversation.id, user?.id]);

  async function send(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    setSending(true);
    try {
      const r = await api.post<Envelope<Message>>(
        `/conversations/${conversation.id}/messages`,
        {
          body: text,
          type: 'text',
          reply_to_id: replyingTo?.id ?? null,
        },
      );
      setText('');
      setReplyingTo(null);
      if (r.data.data) appendMessage(r.data.data);
    } catch (err) {
      flash(apiError(err));
    } finally {
      setSending(false);
    }
  }

  async function startEdit(m: Message): Promise<void> {
    setEditingId(m.id);
    setEditText(m.body);
  }

  async function saveEdit(): Promise<void> {
    if (editingId === null || !editText.trim()) return;
    try {
      const r = await api.put<Envelope<Message>>(
        `/conversations/${conversation.id}/messages/${editingId}`,
        { body: editText },
      );
      if (r.data.data) {
        const updated = r.data.data;
        setMessages((prev) => (prev ?? []).map((x) => (x.id === updated.id ? updated : x)));
      }
      setEditingId(null);
      setEditText('');
    } catch (err) {
      flash(apiError(err));
    }
  }

  async function uploadAttachment(file: File): Promise<void> {
    const fd = new FormData();
    fd.append('file', file);
    if (replyingTo) fd.append('reply_to_id', String(replyingTo.id));
    try {
      const r = await api.post<Envelope<Message>>(
        `/conversations/${conversation.id}/attachments`,
        fd,
      );
      if (r.data.data) appendMessage(r.data.data);
      setReplyingTo(null);
    } catch (err) {
      flash(apiError(err));
    }
  }

  function onPickFile(e: React.ChangeEvent<HTMLInputElement>): void {
    const file = e.target.files?.[0];
    if (file) void uploadAttachment(file);
    e.target.value = '';
  }

  function insertEmoji(emoji: string): void {
    setText((t) => t + emoji);
    setEmojiOpen(false);
    composerRef.current?.focus();
  }

  async function startCall(): Promise<void> {
    try {
      const r = await api.post<Envelope<{ link: string }>>(`/conversations/${conversation.id}/call`);
      const link = r.data.data?.link;
      if (link) {
        window.open(link, '_blank', 'noopener,noreferrer');
        load();
      } else {
        flash('لینکِ تماس دریافت نشد.');
      }
    } catch (err) {
      flash(apiError(err));
    }
  }

  async function pinMessage(m: Message): Promise<void> {
    try {
      await api.post(`/conversations/${conversation.id}/messages/${m.id}/pin`);
      setPinned(m);
    } catch (err) {
      flash(apiError(err));
    }
  }

  async function unpinMessage(): Promise<void> {
    try {
      await api.delete(`/conversations/${conversation.id}/pin`);
      setPinned(null);
    } catch (err) {
      flash(apiError(err));
    }
  }

  async function deleteMessage(m: Message): Promise<void> {
    if (!window.confirm('این پیام حذف شود؟')) return;
    try {
      await api.delete(`/conversations/${conversation.id}/messages/${m.id}`);
      setMessages((prev) => (prev ?? []).filter((x) => x.id !== m.id));
      if (pinned?.id === m.id) setPinned(null);
    } catch (err) {
      flash(apiError(err));
    }
  }

  async function sendVoice(blob: Blob, seconds: number): Promise<void> {
    setRecording(false);
    const fd = new FormData();
    fd.append('file', new File([blob], 'voice.webm', { type: blob.type || 'audio/webm' }));
    if (seconds > 0) fd.append('duration', String(seconds));
    try {
      const r = await api.post<Envelope<Message>>(`/conversations/${conversation.id}/voice`, fd);
      if (r.data.data) appendMessage(r.data.data);
    } catch (err) {
      flash(apiError(err));
    }
  }

  return (
    <>
      <div className="chat-head">
        <button className="btn-sm hide-m-inv" onClick={onBack} style={{ display: 'inline-grid' }}>
          <Icon name="caret" size={13} />
        </button>
        <h3>{title}</h3>
        <span className="chm">{TYPE_LABEL[conversation.type]}</span>
        {onlineIds.length > 0 ? (
          <span className="chm online"><span className="online-dot" />{faNum(onlineIds.length)} آنلاین</span>
        ) : null}
        <button className="btn-sm" onClick={startCall} title="تماس صوتی/تصویری">
          <Icon name="phone" size={13} />
        </button>
        <button className={searchOpen ? 'btn-sm on' : 'btn-sm'} onClick={() => setSearchOpen((v) => !v)} title="جستجو در گفتگو">
          <Icon name="search" size={13} />
        </button>
        <button className="btn-sm" onClick={() => setPollOpen(true)}>نظرسنجی</button>
        {conversation.type !== 'direct' ? (
          <button className="btn-sm" onClick={() => setSettingsOpen(true)} title="تنظیمات گروه">
            <Icon name="settings" size={13} />
          </button>
        ) : null}
      </div>
      {searchOpen ? (
        <div className="chat-search">
          <Icon name="search" size={13} />
          <input
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder="جستجو در پیام‌های این گفتگو…"
            autoFocus
          />
          {searchQuery ? (
            <button className="btn-sm" onClick={() => setSearchQuery('')} title="پاک‌کردنِ جستجو">
              <Icon name="close" size={12} />
            </button>
          ) : null}
        </div>
      ) : null}
      {pinned ? (
        <div className="chat-pinned">
          <Icon name="pin" size={12} />
          <div className="pin-cx">
            <span className="pin-lbl">پیامِ سنجاق‌شده</span>
            <span className="pin-body">{pinned.type === 'voice' ? 'پیامِ صوتی' : pinned.body}</span>
          </div>
          <button className="btn-sm" onClick={unpinMessage} title="برداشتنِ سنجاق">
            <Icon name="close" size={12} />
          </button>
        </div>
      ) : null}
      <div
        className="chat-msgs"
        onDragOver={(e) => { e.preventDefault(); e.dataTransfer.dropEffect = 'copy'; }}
        onDrop={(e) => {
          e.preventDefault();
          const file = e.dataTransfer.files?.[0];
          if (file) void uploadAttachment(file);
        }}
        onPaste={(e) => {
          // پیست تصویر از کلیپ‌بورد (آیتم #349)
          const items = e.clipboardData?.items;
          if (!items) return;
          for (const item of Array.from(items)) {
            if (item.type.startsWith('image/')) {
              const file = item.getAsFile();
              if (file) { void uploadAttachment(file); e.preventDefault(); break; }
            }
          }
        }}
      >
        {polls.length > 0 ? (
          <div className="poll-strip">
            {polls.map((p) => (
              <PollCard key={p.id} poll={p} currentUserId={user?.id ?? 0} onChanged={loadPolls} flash={flash} />
            ))}
          </div>
        ) : null}
        {messages === null ? (
          <SkeletonRows count={5} height={48} />
        ) : messages.length === 0 ? (
          <div className="dcard-empty">{searchQuery ? 'پیامی با این عبارت یافت نشد.' : 'هنوز پیامی در این گفتگو نیست.'}</div>
        ) : (
          messages.map((m, i) => {
            const prev = i > 0 ? messages[i - 1] : null;
            const showDateSep = !prev || !sameDay(prev.created_at, m.created_at);
            const dateSepEl = showDateSep ? (
              <div className="msg-date-sep" key={`d-${m.id}`}>
                <span className="dlbl">{formatDateLabel(m.created_at)}</span>
              </div>
            ) : null;
            if (m.type === 'call') {
              return (
                <React.Fragment key={`m-${m.id}`}>
                  {dateSepEl}
                  <div className="msg-call">
                    <Icon name="phone" size={13} />
                    <span>{m.body}</span>
                    <button className="btn-sm" onClick={startCall}>پیوستن به تماس</button>
                  </div>
                </React.Fragment>
              );
            }
            const own = m.sender?.id === user?.id;
            const canDelete = own || user?.role === 'owner' || user?.role === 'admin';
            const canEdit = own && othersLastRead < m.id;
            const isImage = m.type === 'image' && m.attachment;
            const isVideo = m.type === 'video' && m.attachment;
            const isFile = m.type === 'file' && m.attachment;
            return (
              <React.Fragment key={`m-${m.id}`}>
                {dateSepEl}
                <div className={own ? 'msg own anim-fade-up' : 'msg anim-fade-up'}>
                  <span className={`msg-av${m.sender && onlineIds.includes(m.sender.id) ? ' online' : ''}`}>
                    {initials(m.sender?.full_name ?? '؟')}
                  </span>
                  <div className="msg-b">
                    <div className="msg-meta">
                      {m.sender?.full_name ?? 'کاربر'} · {faRelative(m.created_at)}
                      {m.edited_at ? <span className="msg-edited">ویرایش‌شده</span> : null}
                    </div>
                    {m.reply_to ? (
                      <div className="msg-quote">
                        <div className="mq-x">
                          <div className="mq-name">{m.reply_to.sender_name ?? 'کاربر'}</div>
                          <div className="mq-body">{m.reply_to.type === 'voice' ? 'پیامِ صوتی' : m.reply_to.body}</div>
                        </div>
                      </div>
                    ) : null}
                    {editingId === m.id ? (
                      <form className="msg-edit-form" onSubmit={(e) => { e.preventDefault(); void saveEdit(); }}>
                        <input value={editText} onChange={(e) => setEditText(e.target.value)} autoFocus />
                        <button type="submit" title="ذخیره"><Icon name="check" size={13} /></button>
                        <button type="button" title="لغو" onClick={() => { setEditingId(null); setEditText(''); }}>
                          <Icon name="close" size={13} />
                        </button>
                      </form>
                    ) : m.type === 'voice' && m.attachment ? (
                      <div className="msg-body">
                        <VoicePlayer variant="desktop" src={m.attachment.url} />
                      </div>
                    ) : (
                      <div className="msg-body">
                        {renderMessageBody(m.body)}
                        {isImage && m.attachment ? (
                          <img src={m.attachment.url} alt={m.body} className="msg-attach-img" />
                        ) : null}
                        {isVideo && m.attachment ? (
                          <video src={m.attachment.url} className="msg-attach-vid" controls />
                        ) : null}
                        {isFile && m.attachment ? (
                          <a href={m.attachment.url} target="_blank" rel="noreferrer" className="msg-attach-link">
                            <Icon name="paperclip" size={12} />
                            {m.body || 'فایل'}
                          </a>
                        ) : null}
                      </div>
                    )}
                    {own && othersLastRead >= m.id ? (
                      <div className="msg-seen"><Icon name="check" size={10} /> دیده شد</div>
                    ) : null}
                  </div>
                  <div className="msg-actions">
                    <button type="button" title="پاسخ" onClick={() => { setReplyingTo(m); composerRef.current?.focus(); }}>
                      <Icon name="reply" size={12} />
                    </button>
                    {canEdit ? (
                      <button type="button" title="ویرایش" onClick={() => void startEdit(m)}>
                        <Icon name="edit" size={12} />
                      </button>
                    ) : null}
                    <button type="button" title="سنجاق" onClick={() => pinMessage(m)}>
                      <Icon name="pin" size={12} />
                    </button>
                    <button type="button" title="تبدیل به وظیفه" onClick={() => setTaskFor(m)}>
                      <Icon name="tasks" size={12} />
                    </button>
                    {canDelete ? (
                      <button type="button" title="حذف" onClick={() => deleteMessage(m)}>
                        <Icon name="trash" size={12} />
                      </button>
                    ) : null}
                  </div>
                </div>
              </React.Fragment>
            );
          })
        )}
        <div ref={endRef} />
        {typingUsers.length > 0 ? (
          <div className="typing-row">
            <span className="anim-typing"><i /><i /><i /></span>
            <span>{typingUsers.map((t) => t.name).join('، ')} در حال نوشتن…</span>
          </div>
        ) : null}
      </div>
      {replyingTo && !recording ? (
        <div className="reply-bar">
          <div className="rb-bar" />
          <div className="rb-x">
            <span className="rb-lbl">پاسخ به {replyingTo.sender?.full_name ?? 'کاربر'}</span>
            <span className="rb-body">{replyingTo.type === 'voice' ? 'پیامِ صوتی' : replyingTo.body}</span>
          </div>
          <button className="rb-close anim-press" onClick={() => setReplyingTo(null)} title="انصراف">
            <Icon name="close" size={12} />
          </button>
        </div>
      ) : null}
      {!canPost ? (
        <div className="chat-composer readonly">فقط مدیرانِ کانال می‌توانند در این کانال پیام بفرستند.</div>
      ) : recording ? (
        <div className="chat-composer recording">
          <VoiceRecorder
            variant="desktop"
            onSend={(blob, seconds) => sendVoice(blob, seconds)}
            onCancel={() => setRecording(false)}
          />
        </div>
      ) : (
        <form className="chat-composer" onSubmit={send}>
          <div className="composer-tools">
            <button type="button" title="پیوستِ فایل" onClick={() => fileInputRef.current?.click()}>
              <Icon name="paperclip" size={15} />
            </button>
            <button type="button" title="تصویر/ویدئو" onClick={() => imgInputRef.current?.click()}>
              <Icon name="image" size={15} />
            </button>
            <button type="button" title="ایموجی" className={emojiOpen ? 'on' : ''}
              onClick={() => { setEmojiOpen((v) => !v); setMentionOpen(false); }}>
              <Icon name="smile" size={15} />
            </button>
            {conversation.type !== 'direct' ? (
              <button type="button" title="منشن" className={mentionOpen ? 'on' : ''}
                onClick={() => {
                  if (!mentionOpen) {
                    setMentionFilter('');
                    setText((t) => (t.endsWith('@') ? t : t + '@'));
                  }
                  setMentionOpen((v) => !v);
                  setEmojiOpen(false);
                  composerRef.current?.focus();
                }}>
                <Icon name="at" size={15} />
              </button>
            ) : null}
          </div>
          <input
            ref={composerRef}
            value={text}
            onChange={(e) => {
              const v = e.target.value;
              setText(v);
              emitTyping();
              const lastAt = v.lastIndexOf('@');
              if (lastAt >= 0 && conversation.type !== 'direct') {
                const afterAt = v.slice(lastAt + 1);
                if (!afterAt.includes(' ')) {
                  setMentionFilter(afterAt);
                  setMentionOpen(true);
                } else {
                  setMentionOpen(false);
                }
              } else {
                setMentionOpen(false);
              }
            }}
            onKeyDown={(e: KeyboardEvent<HTMLInputElement>) => {
              if (e.key === 'Escape') {
                setReplyingTo(null);
                setEmojiOpen(false);
                setMentionOpen(false);
              }
            }}
            placeholder={replyingTo ? `پاسخ به ${replyingTo.sender?.full_name ?? ''}…` : 'پیام خود را بنویسید…'}
          />
          <input type="file" ref={fileInputRef} onChange={onPickFile} style={{ display: 'none' }}
            accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,.csv" />
          <input type="file" ref={imgInputRef} onChange={onPickFile} style={{ display: 'none' }}
            accept="image/*,video/*" />
          <button type="button" className="cmic" onClick={() => setRecording(true)} title="پیامِ صوتی">
            <Icon name="mic" size={15} />
          </button>
          <button className="csend" type="submit" disabled={sending || !text.trim()}>
            <Icon name="caret" size={14} />
          </button>
          {emojiOpen ? (
            <div className="emoji-pop">
              {EMOJI_LIST.map((e) => (
                <button key={e} type="button" onClick={() => insertEmoji(e)}>{e}</button>
              ))}
            </div>
          ) : null}
          {mentionOpen ? (
            <MentionPopover
              members={conversation.members ?? []}
              currentUserId={user?.id ?? 0}
              filter={mentionFilter}
              onPick={(name) => {
                setText((t) => {
                  const lastAt = t.lastIndexOf('@');
                  if (lastAt < 0) return t + '@' + name + ' ';
                  return t.slice(0, lastAt) + '@' + name + ' ';
                });
                setMentionOpen(false);
                composerRef.current?.focus();
              }}
              onClose={() => setMentionOpen(false)}
            />
          ) : null}
        </form>
      )}
      {settingsOpen ? (
        <GroupSettingsModal
          conversation={conversation}
          onClose={() => setSettingsOpen(false)}
          onSaved={() => { setSettingsOpen(false); flash('گفتگو به‌روزرسانی شد.'); }}
          flash={flash}
        />
      ) : null}
      {pollOpen ? (
        <CreatePollModal
          conversationId={conversation.id}
          onClose={() => setPollOpen(false)}
          onCreated={() => { setPollOpen(false); loadPolls(); flash('نظرسنجی ساخته شد.'); }}
        />
      ) : null}
      {taskFor ? (
        <MessageToTaskModal
          conversationId={conversation.id}
          message={taskFor}
          onClose={() => setTaskFor(null)}
          onCreated={() => { setTaskFor(null); flash('وظیفه از پیام ساخته شد.'); }}
        />
      ) : null}
    </>
  );
}

function MentionPopover({ members, currentUserId, filter, onPick, onClose }: {
  members: Member[];
  currentUserId: number;
  filter: string;
  onPick: (name: string) => void;
  onClose: () => void;
}) {
  const filtered = members
    .filter((m) => m.id !== currentUserId)
    .filter((m) => !filter || m.full_name.toLowerCase().includes(filter.toLowerCase()));

  useEffect(() => {
    const onEsc = (e: globalThis.KeyboardEvent) => { if (e.key === 'Escape') onClose(); };
    document.addEventListener('keydown', onEsc);
    return () => document.removeEventListener('keydown', onEsc);
  }, [onClose]);

  return (
    <div className="mention-pop">
      <div className="mp-h">منشن — {filtered.length} عضو</div>
      {filtered.length === 0 ? (
        <div className="mp-empty">عضو مطابقی یافت نشد.</div>
      ) : filtered.map((m) => (
        <div className="mp-r" key={m.id} onClick={() => onPick(m.full_name.replace(/\s+/g, '_'))}>
          <span className="av">{initials(m.full_name)}</span>
          <span>{m.full_name}</span>
        </div>
      ))}
    </div>
  );
}

function MessageToTaskModal({ conversationId, message, onClose, onCreated }: {
  conversationId: number;
  message: Message;
  onClose: () => void;
  onCreated: () => void;
}) {
  const [projects, setProjects] = useState<{ id: number; title: string }[]>([]);
  const [projectId, setProjectId] = useState<number | ''>('');
  const [title, setTitle] = useState(message.type === 'voice' ? 'پیگیریِ پیامِ صوتی' : message.body.slice(0, 80));
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    api.get<Envelope<{ id: number; title: string }[]>>('/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (projectId === '') { setError('پروژه را انتخاب کنید.'); return; }
    setBusy(true);
    try {
      await api.post(`/conversations/${conversationId}/messages/${message.id}/to-task`, {
        project_id: projectId,
        title: title.trim() || undefined,
      });
      onCreated();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>تبدیل پیام به وظیفه</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>پروژهٔ مقصد</label>
            <select value={projectId} onChange={(e) => setProjectId(e.target.value ? Number(e.target.value) : '')} required>
              <option value="">— انتخابِ پروژه —</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="fld"><label>عنوانِ وظیفه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} maxLength={255} required /></div>
          <div className="fld" style={{ marginBottom: 0 }}><label>متنِ پیام</label>
            <div className="msg-task-src">{message.type === 'voice' ? 'پیامِ صوتی' : message.body}</div></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || projectId === '' || !title.trim()}>
            {busy ? 'در حال ساخت…' : 'ساخت وظیفه'}
          </button>
        </div>
      </form>
    </div>
  );
}

function PollCard({ poll, currentUserId, onChanged, flash }: {
  poll: Poll;
  currentUserId: number;
  onChanged: () => void;
  flash: (t: string) => void;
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
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function close(): Promise<void> {
    try {
      await api.post(`/polls/${poll.id}/close`);
      onChanged();
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="poll-card">
      <div className="poll-h">
        <span className="pl-ic">نظرسنجی</span>
        <span className="pl-title">{poll.title}</span>
        {poll.state === 'started' && poll.creator_id === currentUserId ? (
          <button className="pl-close" onClick={close}>پایان</button>
        ) : poll.state === 'ended' ? (
          <span className="pl-ic">پایان‌یافته</span>
        ) : null}
      </div>
      {poll.questions.map((q) => {
        const total = q.options.reduce((s, o) => s + o.votes_count, 0);
        return (
          <div className="poll-q" key={q.id}>
            <div className="pq-t">{q.text}</div>
            {q.options.map((o) => {
              const mine = poll.my_option_ids.includes(o.id);
              const isPicked = picked[q.id] === o.id;
              const pct = total > 0 ? Math.round((o.votes_count / total) * 100) : 0;
              if (showResults) {
                return (
                  <div className={mine ? 'poll-opt ro chosen' : 'poll-opt ro'} key={o.id}>
                    <span className="poll-fill" style={{ width: `${pct}%` }} />
                    <span className="po-t">{o.text}{mine ? ' ✓' : ''}</span>
                    <span className="po-n">{pct}٪ · {o.votes_count}</span>
                  </div>
                );
              }
              return (
                <div
                  className={isPicked ? 'poll-opt chosen' : 'poll-opt'}
                  key={o.id}
                  onClick={() => setPicked((p) => ({ ...p, [q.id]: o.id }))}
                >
                  {isPicked ? <span className="poll-fill" style={{ width: '100%' }} /> : null}
                  <span className="po-t">{o.text}</span>
                </div>
              );
            })}
          </div>
        );
      })}
      {!showResults ? (
        <div className="poll-foot">
          <button
            className="btn-sm"
            disabled={busy || Object.keys(picked).length !== poll.questions.length}
            onClick={submitVote}
          >
            ثبت رأی
          </button>
        </div>
      ) : null}
    </div>
  );
}

function CreatePollModal({ conversationId, onClose, onCreated }: {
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
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>نظرسنجیِ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>عنوان</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} required /></div>
          <div className="fld"><label>پرسش (اختیاری)</label>
            <input type="text" value={question} onChange={(e) => setQuestion(e.target.value)} placeholder="در نبودِ پرسش، عنوان استفاده می‌شود" /></div>
          <div className="fld" style={{ marginBottom: 0 }}><label>گزینه‌ها</label>
            {options.map((o, i) => (
              <div className="ck-edit" key={i}>
                <span className="box" />
                <span style={{ flex: 1, fontSize: 12.5 }}>{o}</span>
                <button type="button" className="ck-x" onClick={() => setOptions((p) => p.filter((_, x) => x !== i))}>
                  <Icon name="close" size={11} />
                </button>
              </div>
            ))}
            <input
              value={draft}
              onChange={(e) => setDraft(e.target.value)}
              onKeyDown={addOption}
              placeholder="+ افزودن گزینه (Enter)"
              style={{ width: '100%', border: '1px dashed var(--rule)', background: 'transparent', padding: '6px 9px', fontSize: 12, fontFamily: 'var(--sans)', outline: 'none' }}
            />
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim() || options.length < 2}>
            {busy ? 'در حال ساخت…' : 'ساخت نظرسنجی'}
          </button>
        </div>
      </form>
    </div>
  );
}

function NewConversationModal({ onClose, onCreated }: { onClose: () => void; onCreated: () => void }) {
  const [type, setType] = useState<'direct' | 'group' | 'channel'>('group');
  const [title, setTitle] = useState('');
  const [members, setMembers] = useState<Member[]>([]);
  const [picked, setPicked] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    api.get<Envelope<Member[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await api.post('/conversations', {
        type,
        title: type === 'direct' ? null : title,
        member_ids: picked,
      });
      onCreated();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>گفتگوی جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>نوع گفتگو</label>
            <div className="seg">
              <button type="button" className={type === 'direct' ? 'on' : ''} onClick={() => setType('direct')}>شخصی</button>
              <button type="button" className={type === 'group' ? 'on' : ''} onClick={() => setType('group')}>گروه</button>
              <button type="button" className={type === 'channel' ? 'on' : ''} onClick={() => setType('channel')}>کانال</button>
            </div>
          </div>
          {type !== 'direct' ? (
            <div className="fld"><label>عنوان</label>
              <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="مثلاً: تیم محصول" /></div>
          ) : null}
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>{type === 'direct' ? 'مخاطب' : 'اعضا'}</label>
            <div style={{ maxHeight: 200, overflowY: 'auto', border: '1px solid var(--rule)' }}>
              {members.map((m) => (
                <label className="ckline" key={m.id} style={{ padding: '8px 10px', borderBottom: '1px solid var(--rule-soft)' }}>
                  <input
                    type={type === 'direct' ? 'radio' : 'checkbox'}
                    name="member"
                    checked={picked.includes(m.id)}
                    onChange={(e) => {
                      if (type === 'direct') setPicked(e.target.checked ? [m.id] : []);
                      else setPicked((p) => e.target.checked ? [...p, m.id] : p.filter((x) => x !== m.id));
                    }}
                  />
                  {m.full_name}
                </label>
              ))}
            </div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || picked.length === 0}>
            {busy ? 'در حال ساخت…' : 'ساخت گفتگو'}
          </button>
        </div>
      </form>
    </div>
  );
}

interface GalleryAttachment {
  url: string;
  mime_type: string | null;
  size_bytes: number;
}
interface GalleryMessage {
  id: number;
  type: string;
  body: string;
  sender?: { id: number; full_name: string };
  attachment?: GalleryAttachment | null;
  created_at: string | null;
}

type GsSection = 'general' | 'members' | 'pinned' | 'media' | 'notifications';

function GroupSettingsModal({ conversation, onClose, onSaved, flash }: {
  conversation: Conversation;
  onClose: () => void;
  onSaved: () => void;
  flash: (t: string) => void;
}) {
  const { user } = useAuth();
  const [section, setSection] = useState<GsSection>('general');
  const [title, setTitle] = useState(conversation.title ?? '');
  const [members, setMembers] = useState<Member[]>(conversation.members ?? []);
  const [memberRoles, setMemberRoles] = useState<Record<number, string>>({});
  const [notifEnabled, setNotifEnabled] = useState(true);
  const [media, setMedia] = useState<GalleryMessage[] | null>(null);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<GalleryMessage[]>>(`/conversations/${conversation.id}/attachments`)
      .then((r) => setMedia(r.data.data ?? []))
      .catch(() => setMedia([]));
  }, [conversation.id]);

  async function saveTitle(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    setBusy(true);
    try {
      await api.put(`/conversations/${conversation.id}`, { title: title.trim() });
      flash('عنوان به‌روزرسانی شد.');
      onSaved();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function changeRole(uid: number, role: 'admin' | 'member'): Promise<void> {
    try {
      await api.put(`/conversations/${conversation.id}/members/${uid}/role`, { role });
      setMemberRoles((s) => ({ ...s, [uid]: role }));
      flash('نقشِ عضو تغییر کرد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function removeMember(uid: number): Promise<void> {
    if (!window.confirm('این عضو از گفتگو حذف شود؟')) return;
    try {
      await api.delete(`/conversations/${conversation.id}/members/${uid}`);
      setMembers((s) => s.filter((m) => m.id !== uid));
      flash('عضو حذف شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function toggleNotifications(): Promise<void> {
    const next = !notifEnabled;
    setNotifEnabled(next);
    try {
      await api.put(`/conversations/${conversation.id}/notifications`, { notifications_enabled: next });
    } catch (err) {
      setNotifEnabled(!next);
      flash(apiError(err));
    }
  }

  const isAdmin = user?.role === 'owner' || user?.role === 'admin' || conversation.my_role === 'admin';

  return (
    <>
      <div className="drawer-scrim" onClick={onClose} />
      <aside className="drawer" style={{ width: 380 }}>
        <div className="drawer-h">
          <h3>تنظیمات {conversation.type === 'channel' ? 'کانال' : 'گروه'}</h3>
          <button className="drawer-x" onClick={onClose} aria-label="بستن">
            <Icon name="close" size={14} />
          </button>
        </div>
        <div className="ps-tabs" style={{ display: 'flex', borderBottom: '1px solid var(--rule)', overflowX: 'auto' }}>
          <button type="button" className={section === 'general' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('general')}>
            <Icon name="settings" size={12} />عمومی
          </button>
          <button type="button" className={section === 'members' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('members')}>
            <Icon name="crm" size={12} />اعضا
          </button>
          <button type="button" className={section === 'pinned' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('pinned')}>
            <Icon name="pin" size={12} />سنجاق‌شده
          </button>
          <button type="button" className={section === 'media' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('media')}>
            <Icon name="import" size={12} />رسانه
          </button>
          <button type="button" className={section === 'notifications' ? 'ps-tab on' : 'ps-tab'} onClick={() => setSection('notifications')}>
            <Icon name="bell" size={12} />اعلان‌ها
          </button>
        </div>
        <div className="drawer-body" style={{ padding: 14 }}>
          {section === 'general' ? (
            <form onSubmit={saveTitle}>
              <div className="fld"><label>عنوانِ گفتگو</label>
                <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} required /></div>
              <div style={{ marginTop: 12, textAlign: 'left' }}>
                <button type="submit" className="btn primary" disabled={busy || !title.trim()}>
                  {busy ? 'در حال ذخیره…' : 'ذخیرهٔ عنوان'}
                </button>
              </div>
            </form>
          ) : null}

          {section === 'members' ? (
            <>
              {members.length === 0 ? (
                <div className="dcard-empty">عضوی نیست.</div>
              ) : members.map((m) => {
                const role = memberRoles[m.id] ?? 'member';
                return (
                  <div key={m.id} className="msg-actions" style={{ opacity: 1, padding: '8px 0', borderBottom: '1px solid var(--rule-soft)', justifyContent: 'flex-start' }}>
                    <span style={{ flex: 1, fontSize: 13 }}>{m.full_name}</span>
                    {isAdmin && m.id !== user?.id ? (
                      <>
                        <select value={role} onChange={(e) => changeRole(m.id, e.target.value as 'admin' | 'member')}
                          style={{ border: '1px solid var(--rule)', padding: '3px 6px', fontSize: 11 }}>
                          <option value="member">عضو</option>
                          <option value="admin">ادمین</option>
                        </select>
                        <button onClick={() => removeMember(m.id)} title="حذفِ عضو">
                          <Icon name="trash" size={12} />
                        </button>
                      </>
                    ) : (
                      <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                        {role === 'admin' ? 'ادمین' : 'عضو'}
                      </span>
                    )}
                  </div>
                );
              })}
            </>
          ) : null}

          {section === 'pinned' ? (
            <>
              {conversation.pinned_message ? (
                <div style={{ border: '1px solid var(--rule)', background: 'var(--accent-soft)', padding: 11 }}>
                  <div style={{ display: 'flex', alignItems: 'center', gap: 6, marginBottom: 6 }}>
                    <Icon name="pin" size={12} />
                    <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--accent-ink)' }}>سنجاق‌شده</span>
                    <span style={{ marginInlineStart: 'auto', fontSize: 10, color: 'var(--ink-3)' }}>
                      {conversation.pinned_message.sender?.full_name ?? ''}
                    </span>
                  </div>
                  <div style={{ fontSize: 12.5, lineHeight: 1.7, whiteSpace: 'pre-wrap' }}>
                    {conversation.pinned_message.type === 'voice' ? '🎤 پیامِ صوتی' : conversation.pinned_message.body}
                  </div>
                </div>
              ) : (
                <div className="dcard-empty">پیامِ سنجاق‌شده‌ای نیست.</div>
              )}
            </>
          ) : null}

          {section === 'media' ? (
            <>
              {media === null ? (
                <SkeletonRows count={4} height={48} />
              ) : media.length === 0 ? (
                <div className="dcard-empty">پیوستی در این گفتگو نیست.</div>
              ) : (
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(140px, 1fr))', gap: 8 }}>
                  {media.map((m) => (
                    <a key={m.id} href={m.attachment?.url ?? '#'} target="_blank" rel="noreferrer"
                      style={{ display: 'block', border: '1px solid var(--rule)', padding: 8, fontSize: 11.5, textDecoration: 'none', color: 'inherit', background: 'var(--paper-2)' }}>
                      <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-4)', marginBottom: 4 }}>
                        {m.type === 'voice' ? 'پیامِ صوتی' : 'پیوست'}
                      </div>
                      <div style={{ fontWeight: 600, marginBottom: 4 }}>{m.sender?.full_name ?? 'کاربر'}</div>
                      <div style={{ color: 'var(--ink-3)', fontSize: 10.5 }}>{faRelative(m.created_at)}</div>
                      {m.type === 'voice' && m.attachment ? (
                        <div style={{ marginTop: 6 }}>
                          <VoicePlayer variant="desktop" src={m.attachment.url} />
                        </div>
                      ) : null}
                    </a>
                  ))}
                </div>
              )}
            </>
          ) : null}

          {section === 'notifications' ? (
            <>
              <p style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.85 }}>
                وضعیتِ دریافتِ اعلانِ این گفتگو برای شما تنظیم می‌شود.
              </p>
              <label className="ckline ps-line" style={{ marginTop: 12 }}>
                <input type="checkbox" checked={notifEnabled} onChange={toggleNotifications} />
                <span>اعلانِ پیام‌های این گفتگو فعال باشد</span>
              </label>
            </>
          ) : null}
        </div>
      </aside>
    </>
  );
}
