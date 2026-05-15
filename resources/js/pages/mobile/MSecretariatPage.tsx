import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { Skeleton, SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { faNum, faRelative } from '@/lib/format';

interface LetterRegister {
  id: number;
  serial: string;
  subject: string;
  direction: 'inbound' | 'outbound';
  registered_at: string | null;
  external_party?: string | null;
  original_number?: string | null;
}
interface Series {
  id: number;
  title: string;
  prefix: string;
  direction: 'inbound' | 'outbound';
  next_number: number;
}
interface Stats {
  inbound_total: number;
  outbound_total: number;
  today_count: number;
}

export function MSecretariatPage() {
  const t = useT();
  const [list, setList] = useState<LetterRegister[] | null>(null);
  const [stats, setStats] = useState<Stats | null>(null);
  const [direction, setDirection] = useState<'all' | 'inbound' | 'outbound'>('all');
  const [registerOpen, setRegisterOpen] = useState(false);
  const [seriesOpen, setSeriesOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<LetterRegister[]>>('/secretariat', { params: { direction: direction === 'all' ? undefined : direction } })
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, [direction]);

  useEffect(load, [load]);

  useEffect(() => {
    api.get<Envelope<Stats>>('/secretariat/stats')
      .then((r) => setStats(r.data.data ?? null))
      .catch(() => setStats(null));
  }, []);

  return (
    <>
      <div className="m-kpis">
        {stats === null ? (
          <>
            <div className="m-kpi"><Skeleton height={11} style={{ width: '60%' }} /><Skeleton height={20} style={{ marginTop: 8 }} /></div>
            <div className="m-kpi"><Skeleton height={11} style={{ width: '60%' }} /><Skeleton height={20} style={{ marginTop: 8 }} /></div>
          </>
        ) : (
          <>
            <div className="m-kpi"><div className="k">وارده</div><div className="v">{faNum(stats.inbound_total)}</div></div>
            <div className="m-kpi"><div className="k">صادره</div><div className="v">{faNum(stats.outbound_total)}</div></div>
          </>
        )}
      </div>

      <div className="m-chips anim-fade-up">
        <button className={direction === 'all' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('all')}>{t('common.all')}</button>
        <button className={direction === 'inbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('inbound')}>وارده</button>
        <button className={direction === 'outbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('outbound')}>صادره</button>
        <button className="m-chip" onClick={() => setSeriesOpen(true)} style={{ marginInlineStart: 'auto' }}>
          <Icon name="settings" size={11} /> سری‌ها
        </button>
      </div>

      {list === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={68} /></div>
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
                  {r.direction === 'inbound' ? '⬇ وارده' : '⬆ صادره'}
                </span>
              </div>
              <div style={{ fontSize: 13.5 }}>{r.subject}</div>
              <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', display: 'flex', gap: 9 }}>
                {r.external_party ? <span>{r.external_party}</span> : null}
                {r.original_number ? <span>· شمارهٔ مبدأ: {r.original_number}</span> : null}
                <span style={{ marginInlineStart: 'auto' }}>{faRelative(r.registered_at)}</span>
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setRegisterOpen(true)} aria-label="ثبت نامه">
        <Icon name="plus" size={22} />
      </button>

      {registerOpen ? (
        <MRegisterSheet onClose={() => setRegisterOpen(false)} onRegistered={() => { setRegisterOpen(false); load(); flash('نامه ثبت شد.'); }} flash={flash} />
      ) : null}

      {seriesOpen ? (
        <MSeriesSheet onClose={() => setSeriesOpen(false)} flash={flash} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

function MRegisterSheet({ onClose, onRegistered, flash }: {
  onClose: () => void;
  onRegistered: () => void;
  flash: (t: string) => void;
}) {
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('inbound');
  const [series, setSeries] = useState<Series[]>([]);
  const [seriesId, setSeriesId] = useState<number | ''>('');
  const [subject, setSubject] = useState('');
  const [externalParty, setExternalParty] = useState('');
  const [originalNumber, setOriginalNumber] = useState('');
  const [registeredAt, setRegisteredAt] = useState('');
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<Series[]>>('/secretariat/series')
      .then((r) => setSeries(r.data.data ?? []))
      .catch(() => setSeries([]));
  }, []);

  const filtered = series.filter((s) => s.direction === direction);

  useEffect(() => {
    setSeriesId(filtered[0]?.id ?? '');
  }, [direction]); // eslint-disable-line react-hooks/exhaustive-deps

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!subject.trim() || !seriesId) return;
    setBusy(true);
    try {
      await api.post('/secretariat/register', {
        series_id: seriesId,
        subject,
        direction,
        external_party: externalParty || null,
        original_number: direction === 'inbound' ? originalNumber || null : null,
        registered_at: registeredAt || null,
      });
      onRegistered();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>ثبت نامه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div style={{ display: 'flex', gap: 8, padding: 14 }}>
            <button type="button" className={direction === 'inbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('inbound')}>وارده</button>
            <button type="button" className={direction === 'outbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('outbound')}>صادره</button>
          </div>
          <div className="m-field"><label>سری</label>
            <select value={seriesId} onChange={(e) => setSeriesId(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب —</option>
              {filtered.map((s) => <option key={s.id} value={s.id}>{s.title} ({s.prefix})</option>)}
            </select>
          </div>
          <div className="m-field"><label>موضوع</label>
            <input value={subject} onChange={(e) => setSubject(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>طرفِ خارجی</label>
            <input value={externalParty} onChange={(e) => setExternalParty(e.target.value)} placeholder="نام شخص یا سازمان" /></div>
          {direction === 'inbound' ? (
            <div className="m-field"><label>شمارهٔ نامهٔ مبدأ</label>
              <input value={originalNumber} onChange={(e) => setOriginalNumber(e.target.value)} /></div>
          ) : null}
          <div className="m-field"><label>تاریخ ثبت</label>
            <JalaliDatePicker value={registeredAt} onChange={(v) => setRegisteredAt(v ?? '')} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !subject.trim() || !seriesId}>
              {busy ? '…' : 'ثبت'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

function MSeriesSheet({ onClose, flash }: { onClose: () => void; flash: (t: string) => void }) {
  const [series, setSeries] = useState<Series[] | null>(null);
  const [title, setTitle] = useState('');
  const [prefix, setPrefix] = useState('');
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('inbound');
  const [busy, setBusy] = useState(false);

  const load = useCallback(() => {
    api.get<Envelope<Series[]>>('/secretariat/series')
      .then((r) => setSeries(r.data.data ?? []))
      .catch(() => setSeries([]));
  }, []);

  useEffect(load, [load]);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || !prefix.trim()) return;
    setBusy(true);
    try {
      await api.post('/secretariat/series', { title, prefix, direction });
      setTitle(''); setPrefix('');
      load();
      flash('سری ساخته شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '88dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>سری‌های شماره‌گذاری</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <div className="m-dbody">
          {series === null ? <SkeletonRows count={3} height={48} /> : (
            <div className="m-list">
              {series.map((s) => (
                <div className="m-row" key={s.id}>
                  <span className="mr-ic" style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{s.prefix}</span>
                  <div className="mr-x">
                    <div className="mr-t">{s.title}</div>
                    <div className="mr-s">{s.direction === 'inbound' ? 'وارده' : 'صادره'} · شمارهٔ بعدی: {faNum(s.next_number)}</div>
                  </div>
                </div>
              ))}
            </div>
          )}

          <form onSubmit={add}>
            <div className="m-section-h">سریِ تازه</div>
            <div className="m-field"><label>عنوان</label>
              <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="مثلاً: نامه‌های اداری" /></div>
            <div className="m-field"><label>پیشوند</label>
              <input value={prefix} onChange={(e) => setPrefix(e.target.value)} placeholder="مثلاً: A-" /></div>
            <div style={{ display: 'flex', gap: 8, padding: 14 }}>
              <button type="button" className={direction === 'inbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('inbound')}>وارده</button>
              <button type="button" className={direction === 'outbound' ? 'm-chip on' : 'm-chip'} onClick={() => setDirection('outbound')}>صادره</button>
            </div>
            <div style={{ padding: 14 }}>
              <button type="submit" className="m-btn primary block" disabled={busy || !title.trim() || !prefix.trim()}>
                {busy ? '…' : 'ساختِ سری'}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}
