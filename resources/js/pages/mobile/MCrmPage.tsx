import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { faNum, faRelative, initials } from '@/lib/format';

interface CustomerFile {
  id: number;
  title: string;
  description?: string | null;
  status?: string;
  created_at: string | null;
}
interface CallReport { id: number; subject: string; body: string; reporter?: { full_name: string }; called_at: string | null }
interface Opportunity { id: number; title: string; probability: number; amount: number; stage: string; created_at: string | null }
interface FinancialDoc { id: number; title: string; amount: number; kind: string; created_at: string | null }
interface PhoneNumber { id: number; number: string; label: string | null }

export function MCrmPage() {
  const t = useT();
  const [list, setList] = useState<CustomerFile[] | null>(null);
  const [search, setSearch] = useState('');
  const [openFile, setOpenFile] = useState<CustomerFile | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');
  const [tab, setTab] = useState<'all' | 'sales' | 'finance'>('all');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<CustomerFile[]>>('/customer-files', { params: { search: search || undefined } })
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, [search]);

  useEffect(() => {
    const tid = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(tid);
  }, [load, search]);

  return (
    <>
      <div className="m-tabs anim-fade-up">
        <button className={tab === 'all' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('all')}>پرونده‌ها</button>
        <button className={tab === 'sales' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('sales')}>مانیتورینگِ فروش</button>
        <button className={tab === 'finance' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('finance')}>مانیتورینگِ مالی</button>
      </div>

      {tab === 'all' ? (
        <>
          <div className="m-field anim-fade-up">
            <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder={t('common.search')} />
          </div>

          {list === null ? (
            <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>
          ) : list.length === 0 ? (
            <div className="m-empty">
              <span className="ie"><Icon name="crm" size={22} /></span>
              {t('common.empty')}
            </div>
          ) : (
            <div className="m-list anim-stagger">
              {list.map((c) => (
                <div className="m-row" key={c.id} onClick={() => setOpenFile(c)}>
                  <span className="mr-ic" style={{ background: 'var(--accent-soft)', color: 'var(--accent-ink)', borderColor: 'transparent', borderRadius: '50%' }}>
                    {initials(c.title)}
                  </span>
                  <div className="mr-x">
                    <div className="mr-t">{c.title}</div>
                    <div className="mr-s">{c.description ?? '—'}</div>
                  </div>
                  <Icon name="caret" size={14} />
                </div>
              ))}
            </div>
          )}
        </>
      ) : tab === 'sales' ? (
        <MSalesMonitoring />
      ) : (
        <MFinanceMonitoring />
      )}

      <div style={{ height: 80 }} />

      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label={t('crm.new_file')}>
        <Icon name="plus" size={22} />
      </button>

      {createOpen ? (
        <MCustomerCreateSheet onClose={() => setCreateOpen(false)} onCreated={() => { setCreateOpen(false); load(); flash('پرونده ساخته شد.'); }} flash={flash} />
      ) : null}

      {openFile ? (
        <MCustomerDetailSheet file={openFile} onClose={() => setOpenFile(null)} flash={flash} onChanged={load} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

/* ───────── Customer Create ───────── */

function MCustomerCreateSheet({ onClose, onCreated, flash }: {
  onClose: () => void;
  onCreated: () => void;
  flash: (t: string) => void;
}) {
  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');
  const [phone, setPhone] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(): Promise<void> {
    if (!title.trim()) return;
    setBusy(true);
    try {
      const r = await api.post<Envelope<CustomerFile>>('/customer-files', { title, description: description || null });
      const id = r.data.data?.id;
      if (id && phone) {
        await api.post(`/customer-files/${id}/phone-numbers`, { number: phone, label: 'اصلی' });
      }
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '90dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>پروندهٔ مشتری تازه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-field"><label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus placeholder="مثلاً: شرکت ملت" />
          </div>
          <div className="m-field"><label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={2} />
          </div>
          <div className="m-field"><label>شمارهٔ تماس</label>
            <input value={phone} onChange={(e) => setPhone(e.target.value)} placeholder="۰۹..." inputMode="tel" />
          </div>
          <div style={{ padding: 14 }}>
            <button className="m-btn primary block" onClick={() => void submit()} disabled={busy || !title.trim()}>
              {busy ? '…' : 'ایجاد'}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

/* ───────── Customer Detail Sheet ───────── */

function MCustomerDetailSheet({ file, onClose, flash, onChanged }: {
  file: CustomerFile;
  onClose: () => void;
  flash: (t: string) => void;
  onChanged: () => void;
}) {
  const [tab, setTab] = useState<'overview' | 'calls' | 'opportunities' | 'finance' | 'phones'>('overview');
  const [calls, setCalls] = useState<CallReport[] | null>(null);
  const [opps, setOpps] = useState<Opportunity[] | null>(null);
  const [docs, setDocs] = useState<FinancialDoc[] | null>(null);
  const [phones, setPhones] = useState<PhoneNumber[] | null>(null);
  const [callOpen, setCallOpen] = useState(false);
  const [oppOpen, setOppOpen] = useState(false);
  const [docOpen, setDocOpen] = useState(false);

  useEffect(() => {
    if (tab === 'calls' && calls === null) {
      api.get<Envelope<CallReport[]>>(`/customer-files/${file.id}/call-reports`)
        .then((r) => setCalls(r.data.data ?? [])).catch(() => setCalls([]));
    }
    if (tab === 'opportunities' && opps === null) {
      api.get<Envelope<Opportunity[]>>(`/customer-files/${file.id}/opportunities`)
        .then((r) => setOpps(r.data.data ?? [])).catch(() => setOpps([]));
    }
    if (tab === 'finance' && docs === null) {
      api.get<Envelope<FinancialDoc[]>>(`/customer-files/${file.id}/financial-documents`)
        .then((r) => setDocs(r.data.data ?? [])).catch(() => setDocs([]));
    }
  }, [tab, file.id, calls, opps, docs]);

  useEffect(() => {
    api.get<Envelope<CustomerFile & { phone_numbers?: PhoneNumber[] }>>(`/customer-files/${file.id}`)
      .then((r) => setPhones(r.data.data?.phone_numbers ?? []))
      .catch(() => setPhones([]));
  }, [file.id]);

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '94dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead">
          <span className="dh-pre">پروندهٔ مشتری</span>
          <h3>{file.title}</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>

        <div className="m-tabs">
          <button className={tab === 'overview' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('overview')}>نمای کلی</button>
          <button className={tab === 'calls' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('calls')}>تماس‌ها</button>
          <button className={tab === 'opportunities' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('opportunities')}>فرصت‌ها</button>
          <button className={tab === 'finance' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('finance')}>مالی</button>
          <button className={tab === 'phones' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('phones')}>تماس‌ها</button>
        </div>

        <div className="m-dbody anim-tab" key={tab}>
          {tab === 'overview' ? (
            <div className="m-pad">
              <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textTransform: 'uppercase' }}>توضیحات</div>
              <div style={{ fontSize: 13.5, lineHeight: 1.75, marginTop: 6 }}>{file.description ?? '—'}</div>
              <div style={{ marginTop: 16, fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                ساخته‌شده: {faRelative(file.created_at)}
              </div>
            </div>
          ) : null}

          {tab === 'calls' ? (
            <>
              {calls === null ? <SkeletonRows count={3} height={56} /> : calls.length === 0 ? (
                <div className="m-empty" style={{ padding: 20 }}>گزارشِ تماسی ثبت نشده.</div>
              ) : (
                <div className="m-list anim-stagger">
                  {calls.map((c) => (
                    <div className="m-row" key={c.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
                      <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                        <span style={{ fontWeight: 600 }}>{c.subject}</span>
                        <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>{faRelative(c.called_at)}</span>
                      </div>
                      <div style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.7 }}>{c.body}</div>
                      {c.reporter ? <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>گزارشگر: {c.reporter.full_name}</div> : null}
                    </div>
                  ))}
                </div>
              )}
              <div className="m-pad"><button className="m-btn primary block" onClick={() => setCallOpen(true)}>+ گزارشِ تماس</button></div>
            </>
          ) : null}

          {tab === 'opportunities' ? (
            <>
              {opps === null ? <SkeletonRows count={3} height={56} /> : opps.length === 0 ? (
                <div className="m-empty" style={{ padding: 20 }}>فرصت فروشی ثبت نشده.</div>
              ) : (
                <div className="m-list anim-stagger">
                  {opps.map((o) => (
                    <div className="m-row" key={o.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 5 }}>
                      <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                        <span style={{ fontWeight: 600 }}>{o.title}</span>
                        <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{o.amount.toLocaleString('en-US')}</span>
                      </div>
                      <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                        مرحله: {o.stage} · احتمال: {o.probability}%
                      </div>
                    </div>
                  ))}
                </div>
              )}
              <div className="m-pad"><button className="m-btn primary block" onClick={() => setOppOpen(true)}>+ فرصتِ فروش</button></div>
            </>
          ) : null}

          {tab === 'finance' ? (
            <>
              {docs === null ? <SkeletonRows count={3} height={56} /> : docs.length === 0 ? (
                <div className="m-empty" style={{ padding: 20 }}>سندِ مالی ثبت نشده.</div>
              ) : (
                <div className="m-list anim-stagger">
                  {docs.map((d) => (
                    <div className="m-row" key={d.id}>
                      <span className="mr-ic"><Icon name="info" size={16} /></span>
                      <div className="mr-x">
                        <div className="mr-t">{d.title}</div>
                        <div className="mr-s">{d.kind} · {faRelative(d.created_at)}</div>
                      </div>
                      <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>{d.amount.toLocaleString('en-US')}</span>
                    </div>
                  ))}
                </div>
              )}
              <div className="m-pad"><button className="m-btn primary block" onClick={() => setDocOpen(true)}>+ سندِ مالی</button></div>
            </>
          ) : null}

          {tab === 'phones' ? (
            <>
              {phones === null ? <SkeletonRows count={2} height={48} /> : (
                <div className="m-list">
                  {phones.map((p) => (
                    <div className="m-row" key={p.id}>
                      <span className="mr-ic"><Icon name="phone" size={16} /></span>
                      <div className="mr-x">
                        <div className="mr-t">{p.number}</div>
                        <div className="mr-s">{p.label ?? '—'}</div>
                      </div>
                      <a href={`tel:${p.number}`} className="m-icon-btn" style={{ background: 'var(--ok)', color: '#fff', borderColor: 'var(--ok)' }}>
                        <Icon name="phone" size={14} />
                      </a>
                    </div>
                  ))}
                  {phones.length === 0 ? <div className="m-empty" style={{ padding: 20 }}>شماره‌ای ثبت نشده.</div> : null}
                </div>
              )}
            </>
          ) : null}
        </div>

        {callOpen ? <CallReportSheet fileId={file.id} onClose={() => setCallOpen(false)} onCreated={() => { setCallOpen(false); setCalls(null); onChanged(); }} flash={flash} /> : null}
        {oppOpen ? <OpportunitySheet fileId={file.id} onClose={() => setOppOpen(false)} onCreated={() => { setOppOpen(false); setOpps(null); onChanged(); }} flash={flash} /> : null}
        {docOpen ? <FinancialDocSheet fileId={file.id} onClose={() => setDocOpen(false)} onCreated={() => { setDocOpen(false); setDocs(null); onChanged(); }} flash={flash} /> : null}
      </div>
    </div>
  );
}

function CallReportSheet({ fileId, onClose, onCreated, flash }: { fileId: number; onClose: () => void; onCreated: () => void; flash: (t: string) => void }) {
  const [subject, setSubject] = useState('');
  const [body, setBody] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!subject.trim() || !body.trim()) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/call-reports`, { subject, body, called_at: new Date().toISOString() });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>گزارشِ تماس</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>موضوع</label>
            <input value={subject} onChange={(e) => setSubject(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>متن</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={5} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !subject.trim() || !body.trim()}>
              {busy ? '…' : 'ثبت'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

function OpportunitySheet({ fileId, onClose, onCreated, flash }: { fileId: number; onClose: () => void; onCreated: () => void; flash: (t: string) => void }) {
  const [title, setTitle] = useState('');
  const [amount, setAmount] = useState('');
  const [probability, setProbability] = useState('50');
  const [stage, setStage] = useState('lead');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/opportunities`, {
        title, amount: amount ? Number(amount) : 0,
        probability: Number(probability), stage,
      });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>فرصتِ فروش</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>مبلغ</label>
            <input type="number" value={amount} onChange={(e) => setAmount(e.target.value)} inputMode="numeric" /></div>
          <div className="m-field"><label>احتمال (%)</label>
            <input type="number" min={0} max={100} value={probability} onChange={(e) => setProbability(e.target.value)} /></div>
          <div className="m-field"><label>مرحله</label>
            <select value={stage} onChange={(e) => setStage(e.target.value)}>
              <option value="lead">lead</option>
              <option value="qualified">qualified</option>
              <option value="proposal">proposal</option>
              <option value="won">won</option>
              <option value="lost">lost</option>
            </select>
          </div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim()}>
              {busy ? '…' : 'ثبت'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

function FinancialDocSheet({ fileId, onClose, onCreated, flash }: { fileId: number; onClose: () => void; onCreated: () => void; flash: (t: string) => void }) {
  const [title, setTitle] = useState('');
  const [amount, setAmount] = useState('');
  const [kind, setKind] = useState('invoice');
  const [issued, setIssued] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || !amount) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/financial-documents`, {
        title, amount: Number(amount), kind, issued_at: issued || null,
      });
      onCreated();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>سندِ مالی</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div className="m-field"><label>عنوان</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>مبلغ</label>
            <input type="number" value={amount} onChange={(e) => setAmount(e.target.value)} inputMode="numeric" /></div>
          <div className="m-field"><label>نوع</label>
            <select value={kind} onChange={(e) => setKind(e.target.value)}>
              <option value="invoice">فاکتور</option>
              <option value="receipt">رسید</option>
              <option value="quote">پیش‌فاکتور</option>
              <option value="contract">قرارداد</option>
            </select>
          </div>
          <div className="m-field"><label>تاریخ صدور</label>
            <JalaliDatePicker value={issued} onChange={(v) => setIssued(v ?? '')} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !title.trim() || !amount}>
              {busy ? '…' : 'ثبت'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

/* ───────── Sales Monitoring (mobile) ───────── */

function MSalesMonitoring() {
  return (
    <div className="m-pad anim-stagger">
      <div className="anim-fade-up" style={{
        background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14, marginBottom: 11,
      }}>
        <div style={{ fontSize: 11, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>مجموع درآمد احتمالی ماه‌های آینده</div>
        <div style={{ fontSize: 22, fontWeight: 700, marginTop: 6 }}>
          {faNum(0)} <small style={{ fontSize: 11, color: 'var(--ink-3)', fontWeight: 400 }}>تومان</small>
        </div>
      </div>
      <div className="m-empty">
        برای مشاهدهٔ مانیتورینگِ فروش، فرصت‌های فروش را داخلِ هر پروندهٔ مشتری ثبت کنید.
      </div>
    </div>
  );
}

/* ───────── Finance Monitoring (mobile) ───────── */

function MFinanceMonitoring() {
  return (
    <div className="m-pad anim-stagger">
      <div className="anim-fade-up" style={{
        background: 'var(--paper)', border: '1px solid var(--rule)', padding: 14, marginBottom: 11,
      }}>
        <div style={{ fontSize: 11, color: 'var(--ink-3)', fontFamily: 'var(--mono)' }}>مبلغ کلِ اسنادِ ثبت‌شده</div>
        <div style={{ fontSize: 22, fontWeight: 700, marginTop: 6 }}>
          {faNum(0)} <small style={{ fontSize: 11, color: 'var(--ink-3)', fontWeight: 400 }}>تومان</small>
        </div>
      </div>
      <div className="anim-fade-up" style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 9, marginBottom: 11 }}>
        <div style={{ background: 'var(--paper)', border: '1px solid var(--ok)', padding: 10 }}>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>دریافتیِ قطعی</div>
          <div style={{ fontSize: 15, fontWeight: 600, color: 'var(--ok)' }}>{faNum(0)}</div>
        </div>
        <div style={{ background: 'var(--paper)', border: '1px solid var(--warn)', padding: 10 }}>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>پرداختیِ قطعی</div>
          <div style={{ fontSize: 15, fontWeight: 600, color: 'var(--warn)' }}>{faNum(0)}</div>
        </div>
        <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 10 }}>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>دریافتیِ احتمالی</div>
          <div style={{ fontSize: 15, fontWeight: 600 }}>{faNum(0)}</div>
        </div>
        <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 10 }}>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>پرداختیِ احتمالی</div>
          <div style={{ fontSize: 15, fontWeight: 600 }}>{faNum(0)}</div>
        </div>
      </div>
      <div className="m-empty">
        برای مشاهدهٔ مانیتورینگِ مالی، اسنادِ مالی را داخلِ هر پروندهٔ مشتری ثبت کنید.
      </div>
    </div>
  );
}
