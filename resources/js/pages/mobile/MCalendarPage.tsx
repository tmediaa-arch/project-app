import { useCallback, useEffect, useMemo, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum } from '@/lib/format';

interface CalEvent {
  id: string;
  title: string;
  start: string;
  end?: string | null;
  type: 'task' | 'meeting' | 'letter';
  color?: string;
}

/**
 * نسخهٔ موبایلِ تقویم — لیستِ ماهانه به‌جای grid (سبک‌تر و touch-friendly).
 */
export function MCalendarPage() {
  const t = useT();
  const [events, setEvents] = useState<CalEvent[] | null>(null);
  const [cursor, setCursor] = useState(() => {
    const d = new Date();
    return new Date(d.getFullYear(), d.getMonth(), 1);
  });

  const range = useMemo(() => {
    const start = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
    const end = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 0);
    return {
      start: start.toISOString().slice(0, 10),
      end: end.toISOString().slice(0, 10),
    };
  }, [cursor]);

  const load = useCallback(() => {
    setEvents(null);
    api.get<Envelope<CalEvent[]>>('/calendar', { params: range })
      .then((r) => setEvents(r.data.data ?? []))
      .catch(() => setEvents([]));
  }, [range]);

  useEffect(load, [load]);

  function nav(delta: number): void {
    setCursor((d) => new Date(d.getFullYear(), d.getMonth() + delta, 1));
  }

  // گروه‌بندی روزانه
  const grouped = useMemo(() => {
    const map = new Map<string, CalEvent[]>();
    for (const e of events ?? []) {
      const key = e.start.slice(0, 10);
      const arr = map.get(key) ?? [];
      arr.push(e);
      map.set(key, arr);
    }
    return [...map.entries()].sort();
  }, [events]);

  return (
    <>
      <div style={{
        display: 'flex', alignItems: 'center', gap: 9, padding: '12px 14px',
        background: 'var(--paper)', borderBottom: '1px solid var(--rule)',
      }} className="anim-fade-up">
        <button className="m-icon-btn" onClick={() => nav(-1)}><Icon name="caret" size={14} /></button>
        <h2 style={{ flex: 1, fontSize: 15, fontWeight: 600, textAlign: 'center' }}>
          {cursor.toLocaleDateString('fa-IR', { month: 'long', year: 'numeric' })}
        </h2>
        <button className="m-icon-btn" onClick={() => nav(1)} style={{ transform: 'scaleX(-1)' }}>
          <Icon name="caret" size={14} />
        </button>
      </div>

      <div className="m-chips">
        <button className="m-chip" onClick={() => setCursor(new Date(new Date().getFullYear(), new Date().getMonth(), 1))}>
          <Icon name="clock" size={11} /> {t('common.today')}
        </button>
      </div>

      {events === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={4} height={68} /></div>
      ) : grouped.length === 0 ? (
        <div className="m-empty"><span className="ie"><Icon name="calendar" size={22} /></span>{t('common.empty')}</div>
      ) : (
        <div className="anim-stagger">
          {grouped.map(([day, list]) => (
            <div key={day}>
              <div className="m-section-h">
                {new Date(day).toLocaleDateString('fa-IR', { weekday: 'long', day: 'numeric', month: 'long' })}
                <span className="c">{faNum(list.length)}</span>
              </div>
              <div className="m-list">
                {list.map((e) => (
                  <div className="m-row" key={e.id}>
                    <span style={{ width: 4, alignSelf: 'stretch', background: e.color ?? 'var(--accent)' }} />
                    <div className="mr-x">
                      <div className="mr-t">{e.title}</div>
                      <div className="mr-s">{
                        e.type === 'task' ? t('nav.tasks')
                          : e.type === 'meeting' ? t('nav.meetings')
                            : t('nav.letters')
                      }</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 24 }} />
    </>
  );
}
