import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, initials } from '@/lib/format';
import '@css/pages/secretariat.css';

interface Party { id: number | null; name: string; role?: string | null }
interface RegistryItem {
  id: number | null;
  number: string | null;
  raw_number: string | null;
  type: 'inbound' | 'outbound' | 'internal' | null;
  status: 'registered' | 'pending';
  registered_at: string | null;
  letter: { id: number; subject: string; is_archived: boolean; kind: string } | null;
  from: Party | null;
  to: Party[];
  to_count: number;
  series: { id: number; title: string } | null;
  registered_by: Party | null;
}
interface SeriesItem {
  id: number;
  title: string;
  type: 'inbound' | 'outbound' | 'internal';
  prefix: string | null;
  suffix: string | null;
  next_number: number;
  registries_count?: number;
}
interface Stats {
  next_number: string;
  this_month: number;
  inbound: number;
  outbound: number;
  pending: number;
}

type Tab = 'all' | 'inbound' | 'outbound' | 'pending' | 'archive';
const TYPE_LABEL: Record<string, string> = { inbound: 'وارده', outbound: 'صادره', internal: 'داخلی' };

export function SecretariatPage() {
  const [items, setItems] = useState<RegistryItem[] | null>(null);
  const [stats, setStats] = useState<Stats | null>(null);
  const [seriesList, setSeriesList] = useState<SeriesItem[]>([]);
  const [tab, setTab] = useState<Tab>('all');
  const [search, setSearch] = useState('');
  const [denied, setDenied] = useState(false);
  const [toast, setToast] = useState('');
  const [seriesOpen, setSeriesOpen] = useState(false);
  const [registerFor, setRegisterFor] = useState<RegistryItem | null>(null);

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const load = useCallback(() => {
    setItems(null);
    const params: Record<string, string> = {};
    if (tab === 'inbound' || tab === 'outbound') params.type = tab;
    if (tab === 'pending') params.status = 'pending';
    if (search) params.search = search;
    api
      .get<Envelope<RegistryItem[]>>('/secretariat', { params })
      .then((r) => { setItems(r.data.data ?? []); setDenied(false); })
      .catch((err) => {
        if (err?.response?.status === 403) setDenied(true);
        setItems([]);
      });
  }, [tab, search]);

  const loadStats = useCallback(() => {
    api.get<Envelope<Stats>>('/secretariat/stats')
      .then((r) => setStats(r.data.data ?? null))
      .catch(() => setStats(null));
  }, []);

  const loadSeries = useCallback(() => {
    api.get<Envelope<SeriesItem[]>>('/secretariat/series')
      .then((r) => setSeriesList(r.data.data ?? []))
      .catch(() => setSeriesList([]));
  }, []);

  useEffect(loadStats, [loadStats]);
  useEffect(loadSeries, [loadSeries]);
  useEffect(() => {
    const t = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(t);
  }, [load, search]);

  if (denied) {
    return (
      <div className="sec">
        <header className="page-h">
          <div className="crumb"><span>میزکار</span><span className="sep">/</span><span>نامه‌ها</span><span className="sep">/</span><span>دبیرخانه</span></div>
          <div className="title-row"><h1>دبیرخانه<span className="adv-flag">پلن پیشرفته</span></h1></div>
        </header>
        <div className="sec-empty">برای دسترسی به دبیرخانه مجوز ندارید.</div>
      </div>
    );
  }

  return (
    <div className="sec">
      <header className="page-h">
        <div className="crumb">
          <span>میزکار</span><span className="sep">/</span>
          <span>نامه‌ها</span><span className="sep">/</span>
          <span>دبیرخانه</span>
        </div>
        <div className="title-row">
          <div>
            <h1>دبیرخانه<span className="adv-flag">پلن پیشرفته</span></h1>
            <div className="sub">
              ثبت و شماره‌گذاری مکاتباتِ رسمی · سال جاری <b>{faNum(new Date().toLocaleDateString('fa-IR-u-ca-persian', { year: 'numeric' }))}</b>
            </div>
          </div>
          <div className="actions">
            <button className="btn" onClick={() => setSeriesOpen(true)}>
              <Icon name="settings" size={12} />سری‌ها
            </button>
            <button className="btn" disabled>
              <Icon name="import" size={12} />خروجی Excel
            </button>
          </div>
        </div>
      </header>

      <div className="stats">
        <div className="stat accent">
          <div className="k">شمارهٔ بعدی</div>
          <div className="v">{stats ? stats.next_number : '—'}</div>
          <div className="delta">آماده برای رزرو</div>
        </div>
        <div className="stat">
          <div className="k">ثبت ماه جاری</div>
          <div className="v">{faNum(stats?.this_month ?? 0)}<small>نامه</small></div>
          <div className="delta">از ابتدای ماه</div>
        </div>
        <div className="stat">
          <div className="k">وارده</div>
          <div className="v">{faNum(stats?.inbound ?? 0)}</div>
          <div className="delta">ثبت‌شده</div>
        </div>
        <div className="stat ok">
          <div className="k">صادره</div>
          <div className="v">{faNum(stats?.outbound ?? 0)}</div>
          <div className="delta">ارسال‌شده</div>
        </div>
        <div className="stat warn">
          <div className="k">منتظر ثبت</div>
          <div className="v">{faNum(stats?.pending ?? 0)}</div>
          <div className="delta">نیازمندِ ثبتِ رسمی</div>
        </div>
      </div>

      <div className="toolbar">
        <div className="tabs">
          <div className={tab === 'all' ? 'tab on' : 'tab'} onClick={() => setTab('all')}>
            همه<span className="cnt">{faNum((stats?.inbound ?? 0) + (stats?.outbound ?? 0))}</span>
          </div>
          <div className={tab === 'inbound' ? 'tab on' : 'tab'} onClick={() => setTab('inbound')}>
            وارده<span className="cnt">{faNum(stats?.inbound ?? 0)}</span>
          </div>
          <div className={tab === 'outbound' ? 'tab on' : 'tab'} onClick={() => setTab('outbound')}>
            صادره<span className="cnt">{faNum(stats?.outbound ?? 0)}</span>
          </div>
          <div className={tab === 'pending' ? 'tab on' : 'tab'} style={{ color: tab === 'pending' ? '' : 'var(--warn)' }} onClick={() => setTab('pending')}>
            منتظر ثبت<span className="cnt">{faNum(stats?.pending ?? 0)}</span>
          </div>
        </div>
        <div className="t-search">
          <Icon name="search" size={13} />
          <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="جستجو با شمارهٔ ثبت یا موضوع…" />
          <span className="kbd">/</span>
        </div>
        <button className="t-chip" title="بازهٔ تاریخ">
          <Icon name="clock" size={11} />
          بازه: <b>این ماه</b>
        </button>
        <button className="t-chip" title="نوعِ نامه">
          <Icon name="info" size={11} />
          نوع: <b>{tab === 'all' ? 'همه' : tab === 'inbound' ? 'وارده' : tab === 'outbound' ? 'صادره' : 'منتظر'}</b>
        </button>
        <button className="t-chip" title="مرتب‌سازی">
          <Icon name="forward" size={11} />
          مرتب: <b>شمارهٔ ثبت ↓</b>
        </button>
      </div>

      <div className="sec-body">
        <div className="sec-main"><div className="table-wrap">
        {items === null ? (
          <SkeletonRows count={6} height={42} />
        ) : items.length === 0 ? (
          <div className="sec-empty">ثبتی یافت نشد.</div>
        ) : (
          <table className="reg">
            <thead>
              <tr>
                <th className="num">شمارهٔ ثبت</th>
                <th>تاریخ ثبت</th>
                <th>نوع</th>
                <th>فرستنده</th>
                <th>گیرنده</th>
                <th>موضوع</th>
                <th>وضعیت</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              {items.map((it, idx) => (
                <tr key={`${it.status}-${it.id ?? it.letter?.id ?? idx}`} className={it.status === 'pending' ? 'pending' : ''}>
                  <td className="col-num">
                    {it.number ? (
                      it.number.includes('/') ? (
                        <>
                          <span className="pre">{it.number.split('/')[0]}/</span>
                          {it.number.split('/').slice(1).join('/')}
                        </>
                      ) : it.number
                    ) : (
                      <span className="pre">پیش‌نویس</span>
                    )}
                  </td>
                  <td className="col-date">
                    {it.registered_at ? new Date(it.registered_at).toLocaleDateString('fa-IR', { month: 'short', day: 'numeric' }) : '—'}
                  </td>
                  <td>
                    {it.type ? (
                      <span className={`kind-pill ${it.type}`}>
                        <span className="d" />{TYPE_LABEL[it.type]}
                      </span>
                    ) : <span style={{ color: 'var(--ink-4)' }}>—</span>}
                  </td>
                  <td>
                    {it.from ? (
                      <div className="party">
                        <div className="av">{initials(it.from.name)}</div>
                        <div className="who">
                          <div className="nm">{it.from.name}</div>
                          {it.from.role ? <div className="role">{it.from.role}</div> : null}
                        </div>
                      </div>
                    ) : '—'}
                  </td>
                  <td>
                    {it.to.length > 0 ? (
                      <div className="party">
                        <div className="av">{initials(it.to[0].name)}</div>
                        <div className="who">
                          <div className="nm">
                            {it.to[0].name}
                            {it.to_count > 1 ? <span style={{ color: 'var(--ink-3)', fontSize: 10 }}> + {faNum(it.to_count - 1)}</span> : null}
                          </div>
                          <div className="role">گیرنده</div>
                        </div>
                      </div>
                    ) : '—'}
                  </td>
                  <td>
                    <div className="col-sub">
                      <span className="text">{it.letter?.subject ?? '—'}</span>
                    </div>
                  </td>
                  <td>
                    <span className={
                      it.status === 'pending' ? 'status-pill s-pending' :
                        it.type === 'outbound' ? 'status-pill s-sent' : 'status-pill s-registered'
                    }>
                      <span className="d" />
                      {it.status === 'pending' ? 'منتظر ثبت' : it.type === 'outbound' ? 'ارسال' : 'ثبت‌شده'}
                    </span>
                  </td>
                  <td>
                    <div className="row-actions">
                      {it.status === 'pending' && it.letter ? (
                        <button className="register" title="ثبتِ رسمی" onClick={() => setRegisterFor(it)}>
                          <Icon name="plus" size={12} />
                        </button>
                      ) : (
                        <button title="مشاهده"><Icon name="search" size={11} /></button>
                      )}
                      <button title="بیشتر"><Icon name="menu" size={11} /></button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
        </div></div>
        <aside className="sec-side">
          <div className="reserve-card">
            <div className="rk">شمارهٔ بعدی برای رزرو</div>
            <div className="rv">{stats?.next_number ?? '—'}</div>
            <div className="rm">برای ثبتِ نامهٔ بعدی این شماره اختصاص می‌یابد.</div>
          </div>

          <div className="side-card">
            <h3>سری‌های شماره‌گذاری <button className="btn-sm" onClick={() => setSeriesOpen(true)} title="مدیریت">+</button></h3>
            {seriesList.length === 0 ? (
              <div style={{ fontSize: 11.5, color: 'var(--ink-4)' }}>سری‌ای تعریف نشده است.</div>
            ) : (
              seriesList.slice(0, 5).map((s) => (
                <div key={s.id} className="ser-row">
                  <span className="ser-num">{s.prefix ?? ''}{faNum(s.next_number)}{s.suffix ?? ''}</span>
                  <span className="ser-type">{TYPE_LABEL[s.type] ?? s.type}</span>
                </div>
              ))
            )}
          </div>

          <div className="side-card">
            <h3>چک‌لیستِ تأیید پیش از ثبت</h3>
            <div className={'checkitem ' + (items && items.length > 0 ? 'on' : '')}>
              <span className="ck"><Icon name="check" size={9} /></span>
              <span className="ck-tx">بازخوانیِ موضوع و فرستنده</span>
            </div>
            <div className="checkitem on">
              <span className="ck"><Icon name="check" size={9} /></span>
              <span className="ck-tx">بررسیِ پیوست‌های ضروری</span>
            </div>
            <div className="checkitem on">
              <span className="ck"><Icon name="check" size={9} /></span>
              <span className="ck-tx">تطبیقِ سری و نوع ثبت (وارده/صادره)</span>
            </div>
            <div className="checkitem">
              <span className="ck"><Icon name="check" size={9} /></span>
              <span className="ck-tx">تأییدِ نهایی توسطِ دبیر و درجِ تاریخِ ثبت</span>
            </div>
          </div>

          <div className="side-card">
            <h3>سابقهٔ ثبت‌های اخیر <span className="meta">{faNum(items?.filter((i) => i.status === 'registered').length ?? 0)}</span></h3>
            {items === null ? (
              <SkeletonRows count={3} height={28} />
            ) : items.filter((i) => i.status === 'registered').length === 0 ? (
              <div style={{ fontSize: 11.5, color: 'var(--ink-4)' }}>ثبتی نیست.</div>
            ) : (
              items.filter((i) => i.status === 'registered').slice(0, 6).map((it, idx) => (
                <div key={idx} className="history-row">
                  <span className="h-num">{it.number}</span>
                  <span style={{ minWidth: 0, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
                    {it.letter?.subject ?? '—'}
                  </span>
                  <span className="h-date">
                    {it.registered_at ? new Date(it.registered_at).toLocaleDateString('fa-IR', { month: 'numeric', day: 'numeric' }) : '—'}
                  </span>
                </div>
              ))
            )}
          </div>
        </aside>
      </div>

      {seriesOpen ? (
        <SeriesManagerModal onClose={() => setSeriesOpen(false)} onSaved={() => { setSeriesOpen(false); loadStats(); loadSeries(); }} flash={flash} />
      ) : null}
      {registerFor && registerFor.letter ? (
        <RegisterLetterModal
          letterId={registerFor.letter.id}
          subject={registerFor.letter.subject}
          onClose={() => setRegisterFor(null)}
          onRegistered={() => { setRegisterFor(null); load(); loadStats(); flash('نامه ثبتِ رسمی شد.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function SeriesManagerModal({ onClose, onSaved, flash }: { onClose: () => void; onSaved: () => void; flash: (t: string) => void }) {
  const [series, setSeries] = useState<SeriesItem[]>([]);
  const [title, setTitle] = useState('');
  const [type, setType] = useState<'inbound' | 'outbound' | 'internal'>('outbound');
  const [prefix, setPrefix] = useState('1404/');
  const [nextNumber, setNextNumber] = useState('1');

  useEffect(() => {
    api.get<Envelope<SeriesItem[]>>('/secretariat/series')
      .then((r) => setSeries(r.data.data ?? []))
      .catch(() => setSeries([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    try {
      await api.post('/secretariat/series', {
        title: title.trim(), type, prefix: prefix || null, next_number: Number(nextNumber) || 1,
      });
      flash('سری ساخته شد.');
      onSaved();
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>سری‌های شماره‌گذاری</h3></div>
        <div className="mbox-b">
          {series.length === 0 ? (
            <div className="anotice">هیچ سری‌ای تعریف نشده است.</div>
          ) : (
            <div style={{ display: 'flex', flexDirection: 'column', gap: 6, marginBottom: 14 }}>
              {series.map((s) => (
                <div key={s.id} className="crm-line">
                  <span style={{ fontWeight: 600 }}>{s.title}</span>
                  <span className="cl-lbl">{TYPE_LABEL[s.type] ?? s.type}</span>
                  <span style={{ fontFamily: 'var(--mono)', color: 'var(--ink-3)' }}>
                    {s.prefix ?? ''}{faNum(s.next_number)}{s.suffix ?? ''}
                  </span>
                  <span style={{ marginInlineStart: 'auto', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-4)' }}>
                    {faNum(s.registries_count ?? 0)} ثبت
                  </span>
                </div>
              ))}
            </div>
          )}
          <div className="fld"><label>عنوانِ سری</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="مثلاً صادرهٔ ۱۴۰۴" /></div>
          <div className="fld fld2">
            <div><label>نوع</label>
              <select value={type} onChange={(e) => setType(e.target.value as 'inbound' | 'outbound' | 'internal')}>
                <option value="inbound">وارده</option>
                <option value="outbound">صادره</option>
                <option value="internal">داخلی</option>
              </select>
            </div>
            <div><label>پیشوند</label>
              <input value={prefix} onChange={(e) => setPrefix(e.target.value)} placeholder="مثلاً 1404/" /></div>
          </div>
          <div className="fld"><label>شمارهٔ شروع</label>
            <input type="number" value={nextNumber} onChange={(e) => setNextNumber(e.target.value)} /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>بستن</button>
          <button type="submit" className="btn primary" disabled={!title.trim()}>افزودن سری</button>
        </div>
      </form>
    </div>
  );
}

function RegisterLetterModal({ letterId, subject, onClose, onRegistered }: {
  letterId: number;
  subject: string;
  onClose: () => void;
  onRegistered: () => void;
}) {
  const [series, setSeries] = useState<SeriesItem[]>([]);
  const [seriesId, setSeriesId] = useState<number | ''>('');
  const [type, setType] = useState<'inbound' | 'outbound' | 'internal'>('outbound');
  const [rawNumber, setRawNumber] = useState('');
  const [registeredAt, setRegisteredAt] = useState<string | null>(new Date().toISOString());
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    api.get<Envelope<SeriesItem[]>>('/secretariat/series')
      .then((r) => {
        const list = r.data.data ?? [];
        setSeries(list);
        if (list.length === 1) setSeriesId(list[0].id);
      })
      .catch(() => setSeries([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!seriesId) return;
    setBusy(true);
    setError('');
    try {
      await api.post('/secretariat/register', {
        letter_id: letterId,
        registry_series_id: seriesId,
        type,
        raw_number: rawNumber || null,
        registered_at: registeredAt,
      });
      onRegistered();
    } catch (err) { setError(apiError(err)); }
    finally { setBusy(false); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ثبتِ رسمیِ نامه</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>موضوعِ نامه</label>
            <input value={subject} readOnly style={{ background: 'var(--paper-2)' }} /></div>
          <div className="fld fld2">
            <div><label>نوع ثبت</label>
              <select value={type} onChange={(e) => setType(e.target.value as 'inbound' | 'outbound' | 'internal')}>
                <option value="outbound">صادره</option>
                <option value="inbound">وارده</option>
                <option value="internal">داخلی</option>
              </select>
            </div>
            <div><label>سری شماره‌گذاری</label>
              <select value={seriesId} onChange={(e) => setSeriesId(e.target.value ? Number(e.target.value) : '')} required>
                <option value="">— انتخابِ سری —</option>
                {series.map((s) => <option key={s.id} value={s.id}>{s.title}</option>)}
              </select>
            </div>
          </div>
          {type === 'inbound' ? (
            <div className="fld"><label>شمارهٔ اصلیِ نامه (روی نامهٔ وارده)</label>
              <input value={rawNumber} onChange={(e) => setRawNumber(e.target.value)} placeholder="مثلاً ۱۲۳/الف" /></div>
          ) : null}
          <div className="fld"><label>تاریخِ ثبت</label>
            <JalaliDatePicker value={registeredAt} onChange={setRegisteredAt} placeholder="تاریخِ ثبت" /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !seriesId}>
            {busy ? 'در حال ثبت…' : 'ثبت رسمی'}
          </button>
        </div>
      </form>
    </div>
  );
}
