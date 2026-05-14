import { useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import { api, type Envelope } from '@/lib/api';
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
  created_at: string | null;
}
interface Conversation {
  id: number;
  type: 'direct' | 'group' | 'channel';
  title: string | null;
  members?: Member[];
}

export function MChatPage() {
  const { user } = useAuth();
  const t = useT();
  const [conversations, setConversations] = useState<Conversation[] | null>(null);
  const [selected, setSelected] = useState<Conversation | null>(null);
  const [tab, setTab] = useState<'all' | 'groups' | 'direct'>('all');

  useEffect(() => {
    api.get<Envelope<Conversation[]>>('/conversations')
      .then((r) => setConversations(r.data.data ?? []))
      .catch(() => setConversations([]));
  }, []);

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
        <button className={tab === 'all' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('all')}>
          {t('chat.tab_all')}
        </button>
        <button className={tab === 'groups' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('groups')}>
          {t('chat.tab_groups')}
        </button>
        <button className={tab === 'direct' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('direct')}>
          {t('chat.tab_direct')}
        </button>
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
              <span className="mr-ic" style={{ background: c.type === 'group' ? 'var(--accent-soft)' : c.type === 'channel' ? 'var(--ink)' : 'var(--paper-sunk)', color: c.type === 'channel' ? '#fff' : 'var(--ink-2)', borderRadius: '50%', fontSize: 11, fontWeight: 600 }}>
                {initials(name(c))}
              </span>
              <div className="mr-x">
                <div className="mr-t">{name(c)}</div>
                <div className="mr-s">
                  {c.type === 'direct' ? t('chat.type_direct') : c.type === 'group' ? t('chat.type_group') : t('chat.type_channel')}
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 24 }} />
    </>
  );
}

/** نمای ترد یک گفتگو — full-screen (بدون bnav). */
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
  const endRef = useRef<HTMLDivElement | null>(null);

  const load = useCallback(() => {
    api.get<Envelope<Message[]>>(`/conversations/${conversation.id}/messages`)
      .then((r) => setMessages((r.data.data ?? []).slice().reverse()))
      .catch(() => setMessages([]));
  }, [conversation.id]);

  useEffect(load, [load]);
  useEffect(() => { endRef.current?.scrollIntoView(); }, [messages]);

  async function send(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    setSending(true);
    try {
      const r = await api.post<Envelope<Message>>(`/conversations/${conversation.id}/messages`, { body: text, type: 'text' });
      setText('');
      if (r.data.data) setMessages((arr) => [...(arr ?? []), r.data.data!]);
    } catch { /* ignore */ }
    finally { setSending(false); }
  }

  // این view بنیاد .m-app را override می‌کند تا full-screen بدون bnav باشد
  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={title}
        subtitle={conversation.type === 'direct' ? t('chat.type_direct') : conversation.type === 'group' ? t('chat.type_group') : t('chat.type_channel')}
        onBack={onBack}
        right={<button className="m-tb-btn"><Icon name="phone" size={18} /></button>}
      />

      <div style={{ flex: 1, overflowY: 'auto', padding: 14, display: 'flex', flexDirection: 'column', gap: 8 }}>
        {messages === null ? (
          <SkeletonRows count={6} height={48} />
        ) : messages.length === 0 ? (
          <div className="m-empty">{t('chat.no_messages')}</div>
        ) : messages.map((m) => {
          const own = m.sender?.id === user?.id;
          return (
            <div key={m.id} className="anim-fade-up" style={{
              alignSelf: own ? 'flex-end' : 'flex-start', maxWidth: '78%',
              background: own ? 'var(--accent-soft)' : 'var(--paper)',
              border: '1px solid var(--rule)', padding: '8px 11px',
            }}>
              {!own ? (
                <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)', marginBottom: 3 }}>
                  {m.sender?.full_name} · {faRelative(m.created_at)}
                </div>
              ) : null}
              <div style={{ fontSize: 13.5, lineHeight: 1.6, whiteSpace: 'pre-wrap', wordBreak: 'break-word' }}>
                {m.body}
              </div>
              {own ? (
                <div style={{ fontFamily: 'var(--mono)', fontSize: 8.5, color: 'var(--ink-3)', marginTop: 3, textAlign: 'end' }}>
                  {faRelative(m.created_at)} {m.edited_at ? '· ویرایش‌شده' : ''}
                </div>
              ) : null}
            </div>
          );
        })}
        <div ref={endRef} />
      </div>

      <form onSubmit={send} style={{ display: 'flex', gap: 8, padding: 10, borderTop: '1px solid var(--rule)', background: 'var(--paper)', paddingBottom: 'calc(10px + env(safe-area-inset-bottom))' }}>
        <input
          value={text}
          onChange={(e) => setText(e.target.value)}
          placeholder={t('chat.placeholder_message')}
          style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '10px 12px', fontSize: 14, outline: 'none', fontFamily: 'var(--sans)' }}
        />
        <button type="submit" disabled={sending || !text.trim()} className="m-icon-btn" style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)', width: 42, height: 42 }}>
          <Icon name="send" size={16} />
        </button>
      </form>
    </div>
  );
}
