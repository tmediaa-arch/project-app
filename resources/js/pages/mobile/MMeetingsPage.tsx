import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface Meeting {
  id: number;
  type: 'simple' | 'advanced';
  state: 'draft' | 'in_session' | 'signing' | 'operational';
  subject: string;
  held_at: string | null;
  location: string | null;
}

export function MMeetingsPage() {
  const t = useT();
  const [list, setList] = useState<Meeting[] | null>(null);
  const [tab, setTab] = useState<'all' | 'simple' | 'advanced'>('all');

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<Meeting[]>>('/meetings')
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, []);

  useEffect(load, [load]);

  const visible = (list ?? []).filter((m) => tab === 'all' || m.type === tab);

  const STATE_LABEL_KEYS: Record<Meeting['state'], string> = {
    draft: 'meetings.state_draft',
    in_session: 'meetings.state_in_session',
    signing: 'meetings.state_signing',
    operational: 'meetings.state_operational',
  };

  return (
    <>
      <div className="m-chips anim-fade-up">
        <button className={tab === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setTab('all')}>{t('common.all')}</button>
        <button className={tab === 'simple' ? 'm-chip on' : 'm-chip'} onClick={() => setTab('simple')}>{t('meetings.type_simple')}</button>
        <button className={tab === 'advanced' ? 'm-chip on' : 'm-chip'} onClick={() => setTab('advanced')}>{t('meetings.type_advanced')}</button>
      </div>

      {list === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={4} height={62} /></div>
      ) : visible.length === 0 ? (
        <div className="m-empty"><span className="ie"><Icon name="meetings" size={22} /></span>{t('common.empty')}</div>
      ) : (
        <div className="m-list anim-stagger">
          {visible.map((m) => (
            <div className="m-row" key={m.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 5 }}>
              <div style={{ display: 'flex', alignItems: 'baseline', gap: 8 }}>
                <span className="m-chip" style={{ padding: '1px 8px', fontSize: 10, height: 'auto' }}>
                  {m.type === 'advanced' ? t('meetings.type_advanced') : t('meetings.type_simple')}
                </span>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginInlineStart: 'auto' }}>
                  {faRelative(m.held_at)}
                </span>
              </div>
              <div style={{ fontWeight: 600, fontSize: 13.5 }}>{m.subject}</div>
              <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                {t(STATE_LABEL_KEYS[m.state])} {m.location ? `· ${m.location}` : ''}
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />
      <button className="m-fab" aria-label={t('meetings.new_meeting')}>
        <Icon name="plus" size={22} />
      </button>
    </>
  );
}
