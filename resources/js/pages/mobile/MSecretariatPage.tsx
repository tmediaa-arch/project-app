import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface LetterRegister {
  id: number;
  serial: string;
  subject: string;
  direction: 'inbound' | 'outbound';
  registered_at: string | null;
}

export function MSecretariatPage() {
  const t = useT();
  const [list, setList] = useState<LetterRegister[] | null>(null);
  const [direction, setDirection] = useState<'all' | 'inbound' | 'outbound'>('all');

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<LetterRegister[]>>('/secretariat', { params: { direction: direction === 'all' ? undefined : direction } })
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, [direction]);

  useEffect(load, [load]);

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={direction === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('all')}>{t('common.all')}</button>
        <button className={direction === 'inbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('inbound')}>وارده</button>
        <button className={direction === 'outbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('outbound')}>صادره</button>
      </div>

      {list === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={62} /></div>
      ) : list.length === 0 ? (
        <div className="m-empty"><span className="ie"><Icon name="archive" size={22} /></span>{t('common.empty')}</div>
      ) : (
        <div className="m-list anim-stagger">
          {list.map((r) => (
            <div className="m-row" key={r.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
              <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 11, fontWeight: 600, color: r.direction === 'outbound' ? 'var(--accent-ink)' : 'var(--ink-2)' }}>
                  {r.serial}
                </span>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                  {r.direction === 'inbound' ? 'وارده' : 'صادره'}
                </span>
              </div>
              <div style={{ fontSize: 13.5 }}>{r.subject}</div>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                {faRelative(r.registered_at)}
              </span>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />
      <button className="m-fab" aria-label="ثبت نامه"><Icon name="plus" size={22} /></button>
    </>
  );
}
