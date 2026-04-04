import { useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { Icon } from '@/components/Icon';
import { faRelative, initials } from '@/lib/format';

interface Member { id: number; full_name: string }
interface Conversation {
  id: number;
  type: 'direct' | 'group' | 'channel';
  title: string | null;
  members_count?: number;
  members?: Member[];
}
interface Message {
  id: number;
  type: string;
  body: string;
  edited_at: string | null;
  sender?: { id: number; full_name: string };
  created_at: string | null;
}

const TYPE_LABEL: Record<string, string> = { direct: 'شخصی', group: 'گروه', channel: 'کانال' };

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
      .then((r) => setConversations(r.data.data ?? []))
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
            <div className="dcard-empty">در حال بارگذاری…</div>
          ) : visible.length === 0 ? (
            <div className="dcard-empty">گفتگویی وجود ندارد.</div>
          ) : (
            visible.map((c) => (
              <div
                key={c.id}
                className={selected?.id === c.id ? 'conv-row on' : 'conv-row'}
                onClick={() => setSelected(c)}
              >
                <span className={`conv-av ${c.type}`}>
                  {c.type === 'direct' ? initials(convName(c)) : convName(c).slice(0, 2)}
                </span>
                <div className="conv-cx">
                  <div className="conv-nm">{convName(c)}</div>
                  <div className="conv-meta">
                    {TYPE_LABEL[c.type]}
                    {c.members_count ? ` · ${c.members_count} عضو` : ''}
                  </div>
                </div>
              </div>
            ))
          )}
        </div>
      </div>

      <div className={selected ? 'chat-main' : 'chat-main hide-m'}>
        {selected ? (
          <ChatThread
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
  const [text, setText] = useState('');
  const [sending, setSending] = useState(false);
  const endRef = useRef<HTMLDivElement | null>(null);

  const load = useCallback(() => {
    api
      .get<Envelope<Message[]>>(`/conversations/${conversation.id}/messages`)
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }, [conversation.id]);

  useEffect(load, [load]);
  useEffect(() => {
    endRef.current?.scrollIntoView();
  }, [messages]);

  async function send(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    setSending(true);
    try {
      await api.post(`/conversations/${conversation.id}/messages`, { body: text, type: 'text' });
      setText('');
      load();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setSending(false);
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
      </div>
      <div className="chat-msgs">
        {messages === null ? (
          <div className="dcard-empty">در حال بارگذاری…</div>
        ) : messages.length === 0 ? (
          <div className="dcard-empty">هنوز پیامی در این گفتگو نیست.</div>
        ) : (
          messages.map((m) => {
            const own = m.sender?.id === user?.id;
            return (
              <div key={m.id} className={own ? 'msg own' : 'msg'}>
                <span className="msg-av">{initials(m.sender?.full_name ?? '؟')}</span>
                <div className="msg-b">
                  <div className="msg-meta">
                    {m.sender?.full_name ?? 'کاربر'} · {faRelative(m.created_at)}
                    {m.edited_at ? <span className="msg-edited">ویرایش‌شده</span> : null}
                  </div>
                  <div className="msg-body">{m.body}</div>
                </div>
              </div>
            );
          })
        )}
        <div ref={endRef} />
      </div>
      <form className="chat-composer" onSubmit={send}>
        <input value={text} onChange={(e) => setText(e.target.value)} placeholder="پیام خود را بنویسید…" />
        <button className="csend" type="submit" disabled={sending || !text.trim()}>
          <Icon name="caret" size={14} />
        </button>
      </form>
    </>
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
