import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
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

  const load = useCallback(() => {
    setLetters(null);
    api.get<Envelope<Letter[]>>('/letters', { params: { folder } })
      .then((r) => setLetters(r.data.data ?? []))
      .catch(() => setLetters([]));
  }, [folder]);

  useEffect(load, [load]);

  if (selected) {
    return <MLetterView letter={selected} onBack={() => setSelected(null)} />;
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
                {l.subject}
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" aria-label={t('letters.new_letter')}>
        <Icon name="plus" size={22} />
      </button>
    </>
  );
}

function MLetterView({ letter, onBack }: { letter: Letter; onBack: () => void }) {
  // removed unused t
  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader title={letter.subject} subtitle={letter.sender?.full_name ?? ''} onBack={onBack} />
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
            </div>
          </div>
          <div style={{ fontSize: 14, lineHeight: 1.85, whiteSpace: 'pre-wrap' }}>
            {letter.body ?? '—'}
          </div>
        </div>

        <div style={{ display: 'flex', gap: 10, marginTop: 14 }}>
          <button className="m-btn block"><Icon name="reply" size={13} /> پاسخ</button>
          <button className="m-btn block"><Icon name="forward" size={13} /> ارجاع</button>
        </div>
      </div>
    </div>
  );
}
