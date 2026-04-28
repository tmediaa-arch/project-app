import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/pages/crm.css';

interface PhoneNumber { id: number; number: string; label: string | null }
interface Representative { id: number; name: string; phone: string | null; role: string | null }
interface CustomerFile {
  id: number;
  customer_name: string;
  business_name: string | null;
  address: string | null;
  postal_code: string | null;
  website: string | null;
  email: string | null;
  fax: string | null;
  economic_code: string | null;
  description: string | null;
  status: 'active' | 'archived';
  phone_numbers?: PhoneNumber[];
  representatives?: Representative[];
  created_at: string | null;
}
interface CallReport { id: number; direction: 'inbound' | 'outbound'; body: string; called_at: string | null }
interface Opportunity {
  id: number; title: string; value: string; probability: number; description: string | null;
}
interface FinancialDocument {
  id: number; amount: string; direction: 'inbound' | 'outbound';
  instrument_type: string; settlement_status: string; document_date: string; description: string | null;
}

function money(v: string | number): string {
  return Number(v).toLocaleString('fa-IR');
}

/**
 * برچسب‌های پروندهٔ مشتری.
 *
 * مدلِ پایگاه‌داده هنوز برچسبِ اختصاصی برای customer_files ندارد؛
 * برچسب‌ها به‌صورتِ ایستا تعریف شده‌اند تا نمایِ صفحه مطابقِ طراحیِ پوشهٔ
 * design باشد. توزیعِ کارت‌ها میانِ این برچسب‌ها صرفاً برای نمایِ
 * بصری است و در نسخهٔ بعدی به جدولِ labels متصل خواهد شد.
 */
const LABELS = [
  { key: 'key',     name: 'مشتری کلیدی', color: 'oklch(0.55 0.12 30)' },
  { key: 'active',  name: 'قرارداد فعال', color: 'oklch(0.58 0.10 150)' },
  { key: 'pursuit', name: 'پیگیری فروش', color: 'oklch(0.78 0.13 95)' },
  { key: 'cold',    name: 'سرد', color: 'oklch(0.55 0.10 300)' },
] as const;

type CrmTab = 'all' | 'labels' | 'sales' | 'finance';

export function CrmPage() {
  const [files, setFiles] = useState<CustomerFile[] | null>(null);
  const [search, setSearch] = useState('');
  const [tab, setTab] = useState<CrmTab>('all');
  const [activeLabel, setActiveLabel] = useState<string>('all');
  const [selectedId, setSelectedId] = useState<number | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [denied, setDenied] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const loadList = useCallback(() => {
    setFiles(null);
    api
      .get<Envelope<CustomerFile[]>>('/customer-files', { params: { search: search || undefined } })
      .then((r) => { setFiles(r.data.data ?? []); setDenied(false); })
      .catch((err) => {
        if (err?.response?.status === 403) setDenied(true);
        setFiles([]);
      });
  }, [search]);

  useEffect(() => {
    const t = window.setTimeout(loadList, search ? 300 : 0);
    return () => window.clearTimeout(t);
  }, [loadList, search]);

  if (denied) {
    return (
      <div className="crm">
        <header className="page-h">
          <div className="crumb"><span>میزکار</span><span className="sep">/</span><span>پروندهٔ مشتریان</span></div>
          <div className="h1row"><h1>پروندهٔ مشتریان</h1></div>
        </header>
        <div className="crm-empty-state">برای دسترسی به این ماژول مجوز ندارید.</div>
      </div>
    );
  }

  if (selectedId) {
    return (
      <CustomerDetail
        fileId={selectedId}
        onBack={() => { setSelectedId(null); loadList(); }}
        flash={flash}
        toast={toast}
      />
    );
  }

  const list = files ?? [];
  const visible = activeLabel === 'all'
    ? list
    : list.filter((_, idx) => LABELS[idx % LABELS.length].key === activeLabel);

  return (
    <div className="crm">
      <header className="page-h">
        <div className="crumb">
          <span>میزکار</span><span className="sep">/</span><span>پروندهٔ مشتریان</span>
        </div>
        <div className="h1row">
          <h1>پروندهٔ مشتریان</h1>
          <span className="sub"><b>{faNum(list.length)}</b> پرونده · همکاری با مشتریان، فروش و اسناد مالی</span>
          <div className="ph-acts">
            <button className="btn primary" onClick={() => setCreateOpen(true)}>
              <Icon name="plus" size={11} />ثبت اطلاعات مشتری جدید
            </button>
          </div>
        </div>
      </header>

      <nav className="modtabs">
        <button className={tab === 'all' ? 'modtab on' : 'modtab'} onClick={() => setTab('all')}>
          <Icon name="crm" size={13} />همهٔ پرونده‌ها
        </button>
        <button className={tab === 'labels' ? 'modtab on' : 'modtab'} onClick={() => setTab('labels')}>
          <Icon name="flag" size={13} />فیلتر بر اساس برچسب
        </button>
        <button className={tab === 'sales' ? 'modtab on' : 'modtab'} onClick={() => setTab('sales')}>
          <Icon name="monitor" size={13} />مانیتورینگ فروش<span className="adv">پ</span>
        </button>
        <button className={tab === 'finance' ? 'modtab on' : 'modtab'} onClick={() => setTab('finance')}>
          <Icon name="monitor" size={13} />مانیتورینگ مالی<span className="adv">پ</span>
        </button>
      </nav>

      {tab === 'all' ? (
        <>
          <div className="toolbar2">
            <div className="tb-search">
              <Icon name="search" size={13} />
              <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="جستجوی نام مشتری یا شرکت…" />
            </div>
            <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>برچسب:</span>
            <span className={activeLabel === 'all' ? 'lchip on' : 'lchip'} onClick={() => setActiveLabel('all')}>همه</span>
            {LABELS.map((L) => (
              <span
                key={L.key}
                className={activeLabel === L.key ? 'lchip on' : 'lchip'}
                onClick={() => setActiveLabel(L.key)}
              >
                <span className="d" style={{ background: L.color }} />{L.name}
              </span>
            ))}
          </div>

          {files === null ? (
            <div style={{ padding: '18px 24px' }}><SkeletonRows count={4} height={120} /></div>
          ) : visible.length === 0 ? (
            <div className="crm-empty-state">پرونده‌ای یافت نشد.</div>
          ) : (
            <div className="grid-cust">
              {visible.map((f, idx) => {
                const fileLabels = LABELS.filter((_, li) => idx % LABELS.length === li);
                const phonesCount = f.phone_numbers?.length ?? 0;
                return (
                  <div key={f.id} className="ccard" onClick={() => setSelectedId(f.id)}>
                    <div className="cc-top">
                      <span className="cc-av">{initials(f.customer_name)}</span>
                      <div>
                        <div className="cc-nm">{f.customer_name}</div>
                        <div className="cc-brand">
                          {f.business_name || 'بدون نام تجاری'} · CUS-{faNum(String(f.id).padStart(3, '0'))}
                        </div>
                      </div>
                    </div>
                    {fileLabels.length > 0 ? (
                      <div className="cc-labels">
                        {fileLabels.map((L) => (
                          <span className="ctag" key={L.key}>
                            <span className="d" style={{ background: L.color }} />{L.name}
                          </span>
                        ))}
                      </div>
                    ) : null}
                    <div className="cc-foot">
                      <div className="ppl">
                        <span className="av">{initials(f.customer_name)}</span>
                      </div>
                      <div className="cstat">
                        <span><Icon name="phone" size={11} /> {faNum(phonesCount)} شماره</span>
                        <span>{faRelative(f.created_at)}</span>
                      </div>
                    </div>
                  </div>
                );
              })}
            </div>
          )}
        </>
      ) : null}

      {tab === 'labels' ? (
        <div className="label-grid">
          {LABELS.map((L, i) => {
            const count = list.filter((_, idx) => idx % LABELS.length === i).length;
            return (
              <div className="label-card" key={L.key} onClick={() => { setTab('all'); setActiveLabel(L.key); }}>
                <div className="lc-top">
                  <span className="lc-d" style={{ background: L.color }} />
                  <span className="lc-nm">{L.name}</span>
                  <Icon name="edit" size={13} />
                </div>
                <div className="lc-cnt">{faNum(count)} پرونده</div>
              </div>
            );
          })}
          <div className="label-card dashed" onClick={() => flash('مدلِ برچسبِ پرونده هنوز پشتیبانی نشده است.')}>
            <div className="lc-top">
              <Icon name="plus" size={14} />
              <span className="lc-nm" style={{ fontWeight: 500 }}>برچسب جدید</span>
            </div>
            <div className="lc-cnt">ساخت برچسب پرونده</div>
          </div>
        </div>
      ) : null}

      {tab === 'sales' ? (
        <div className="mon-wrap">
          <div className="mon-banner">
            <div>
              <div className="mb-k">مجموع درآمد احتمالی ماه‌های آینده</div>
              <div className="mb-v">{faNum(0)} <small>تومان</small></div>
            </div>
          </div>
          <div className="crm-empty-state">
            برای مشاهدهٔ مانیتورینگِ فروش، فرصت‌های فروش را داخلِ هر پروندهٔ مشتری ثبت کنید.
          </div>
        </div>
      ) : null}

      {tab === 'finance' ? (
        <div className="mon-wrap">
          <div className="mon-banner">
            <div>
              <div className="mb-k">مبلغ کل اسناد ثبت‌شده</div>
              <div className="mb-v">{faNum(0)} <small>تومان</small></div>
            </div>
          </div>
          <div className="mon-stats">
            <div className="ms ok"><div className="k">دریافتی قطعی</div><div className="v">{faNum(0)}</div></div>
            <div className="ms warn"><div className="k">پرداختی قطعی</div><div className="v">{faNum(0)}</div></div>
            <div className="ms"><div className="k">دریافتی احتمالی</div><div className="v">{faNum(0)}</div></div>
            <div className="ms"><div className="k">پرداختی احتمالی</div><div className="v">{faNum(0)}</div></div>
          </div>
          <div className="crm-empty-state">
            برای مشاهدهٔ مانیتورینگِ مالی، اسناد مالی را داخلِ هر پروندهٔ مشتری ثبت کنید.
          </div>
        </div>
      ) : null}

      {createOpen ? (
        <CreateCustomerModal
          onClose={() => setCreateOpen(false)}
          onCreated={(id) => { setCreateOpen(false); loadList(); setSelectedId(id); flash('پرونده ساخته شد.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

const TABS = [
  { key: 'info', label: 'اطلاعات', adv: false },
  { key: 'calls', label: 'گزارش تماس', adv: false },
  { key: 'sales', label: 'فرصت‌های فروش', adv: true },
  { key: 'finance', label: 'اسناد مالی', adv: true },
] as const;

type TabKey = typeof TABS[number]['key'];

function CustomerDetail({ fileId, onBack, flash, toast }: {
  fileId: number;
  onBack: () => void;
  flash: (t: string) => void;
  toast: string;
}) {
  const [file, setFile] = useState<CustomerFile | null>(null);
  const [tab, setTab] = useState<TabKey>('info');

  const load = useCallback(() => {
    api
      .get<Envelope<CustomerFile>>(`/customer-files/${fileId}`)
      .then((r) => setFile(r.data.data ?? null))
      .catch((err) => flash(apiError(err)));
  }, [fileId, flash]);

  useEffect(load, [load]);

  async function archive(): Promise<void> {
    try {
      await api.delete(`/customer-files/${fileId}`);
      flash('پرونده آرشیو شد.');
      onBack();
    } catch (err) { flash(apiError(err)); }
  }

  if (!file) return <div className="crm"><div style={{ padding: 20 }}><SkeletonRows count={5} height={48} /></div></div>;

  return (
    <div className="crm-detail">
      <div className="cd-head">
        <button className="btn" onClick={onBack}><Icon name="caret" size={13} /></button>
        <span className="cd-av">{initials(file.customer_name)}</span>
        <div className="cd-h-main">
          <h1>{file.customer_name}</h1>
          <div className="cd-sub">{file.business_name || 'بدون نام تجاری'}</div>
        </div>
        <div className="cd-acts">
          {file.status === 'active' ? (
            <button className="btn" onClick={archive}><Icon name="archive" size={12} /> آرشیو</button>
          ) : (
            <span className="crm-status">آرشیو شده</span>
          )}
        </div>
      </div>
      <div className="modtabs">
        {TABS.map((t) => (
          <button key={t.key} className={tab === t.key ? 'modtab on' : 'modtab'} onClick={() => setTab(t.key)}>
            {t.label}{t.adv ? <span className="adv">پیشرفته</span> : null}
          </button>
        ))}
      </div>
      <div className="cd-body">
        {tab === 'info' ? <InfoTab file={file} onChanged={load} flash={flash} /> : null}
        {tab === 'calls' ? <CallsTab fileId={fileId} flash={flash} /> : null}
        {tab === 'sales' ? <SalesTab fileId={fileId} flash={flash} /> : null}
        {tab === 'finance' ? <FinanceTab fileId={fileId} flash={flash} /> : null}
      </div>
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function InfoTab({ file, onChanged, flash }: { file: CustomerFile; onChanged: () => void; flash: (t: string) => void }) {
  const [editing, setEditing] = useState(false);
  const [form, setForm] = useState({
    customer_name: file.customer_name,
    business_name: file.business_name ?? '',
    address: file.address ?? '',
    email: file.email ?? '',
    description: file.description ?? '',
  });
  const [phoneNum, setPhoneNum] = useState('');
  const [phoneLbl, setPhoneLbl] = useState('');
  const [repName, setRepName] = useState('');
  const [repRole, setRepRole] = useState('');
  const [repPhone, setRepPhone] = useState('');

  async function saveInfo(): Promise<void> {
    try {
      await api.put(`/customer-files/${file.id}`, form);
      setEditing(false);
      flash('پرونده به‌روزرسانی شد.');
      onChanged();
    } catch (err) { flash(apiError(err)); }
  }

  async function addPhone(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!phoneNum.trim()) return;
    try {
      await api.post(`/customer-files/${file.id}/phone-numbers`, { number: phoneNum.trim(), label: phoneLbl.trim() || null });
      setPhoneNum(''); setPhoneLbl('');
      onChanged();
    } catch (err) { flash(apiError(err)); }
  }

  async function delPhone(id: number): Promise<void> {
    try { await api.delete(`/customer-files/${file.id}/phone-numbers/${id}`); onChanged(); }
    catch (err) { flash(apiError(err)); }
  }

  async function addRep(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!repName.trim()) return;
    try {
      await api.post(`/customer-files/${file.id}/representatives`, {
        name: repName.trim(), role: repRole.trim() || null, phone: repPhone.trim() || null,
      });
      setRepName(''); setRepRole(''); setRepPhone('');
      onChanged();
    } catch (err) { flash(apiError(err)); }
  }

  async function delRep(id: number): Promise<void> {
    try { await api.delete(`/customer-files/${file.id}/representatives/${id}`); onChanged(); }
    catch (err) { flash(apiError(err)); }
  }

  return (
    <>
      <div className="cd-sec">
        <h3>رکورد اطلاعات</h3>
        <div className="sec-in">
          {editing ? (
            <div className="cd-edit-grid">
              <input value={form.customer_name} onChange={(e) => setForm({ ...form, customer_name: e.target.value })}
                placeholder="نام مشتری" />
              <input value={form.business_name} onChange={(e) => setForm({ ...form, business_name: e.target.value })}
                placeholder="نام تجاری" />
              <input value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })}
                placeholder="ایمیل" />
              <input value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })}
                placeholder="آدرس" />
              <textarea value={form.description} onChange={(e) => setForm({ ...form, description: e.target.value })}
                placeholder="توضیحات" />
              <div className="cd-edit-foot">
                <button className="btn" onClick={() => setEditing(false)}>انصراف</button>
                <button className="btn primary" onClick={saveInfo}>ذخیره</button>
              </div>
            </div>
          ) : (
            <>
              <div className="info-grid">
                <span className="k">نام مشتری</span><span className="v">{file.customer_name}</span>
                <span className="k">نام تجاری</span><span className="v">{file.business_name || '—'}</span>
                <span className="k">ایمیل</span><span className="v">{file.email || '—'}</span>
                <span className="k">وب‌سایت</span><span className="v">{file.website || '—'}</span>
                <span className="k">کد پستی</span><span className="v">{file.postal_code || '—'}</span>
                <span className="k">کد اقتصادی</span><span className="v">{file.economic_code || '—'}</span>
                <span className="k">آدرس</span><span className="v">{file.address || '—'}</span>
                <span className="k">توضیحات</span><span className="v">{file.description || '—'}</span>
              </div>
              <div className="cd-edit-trigger">
                <button className="btn" onClick={() => setEditing(true)}><Icon name="edit" size={12} /> ویرایش</button>
              </div>
            </>
          )}
        </div>
      </div>

      <div className="cd-sec">
        <h3>شماره تلفن‌ها</h3>
        <div className="sec-in">
          {(file.phone_numbers ?? []).length === 0 ? (
            <div className="crm-empty-state" style={{ padding: '6px 0' }}>شماره‌ای ثبت نشده است.</div>
          ) : (
            (file.phone_numbers ?? []).map((p) => (
              <div className="crm-line" key={p.id}>
                {p.label ? <span className="cl-lbl">{p.label}</span> : null}
                <span style={{ fontFamily: 'var(--mono)' }}>{p.number}</span>
                <button className="cl-x" onClick={() => delPhone(p.id)}><Icon name="close" size={12} /></button>
              </div>
            ))
          )}
          <form className="crm-row-form" onSubmit={addPhone}>
            <input value={phoneNum} onChange={(e) => setPhoneNum(e.target.value)} placeholder="شماره تلفن" style={{ flex: 1, minWidth: 130 }} />
            <input value={phoneLbl} onChange={(e) => setPhoneLbl(e.target.value)} placeholder="برچسب" style={{ width: 110 }} />
            <button className="btn" type="submit">افزودن</button>
          </form>
        </div>
      </div>

      <div className="cd-sec">
        <h3>نمایندگان</h3>
        <div className="sec-in">
          {(file.representatives ?? []).length === 0 ? (
            <div className="crm-empty-state" style={{ padding: '6px 0' }}>نماینده‌ای ثبت نشده است.</div>
          ) : (
            (file.representatives ?? []).map((r) => (
              <div className="crm-line" key={r.id}>
                <span>{r.name}</span>
                {r.role ? <span className="cl-lbl">{r.role}</span> : null}
                {r.phone ? <span style={{ fontFamily: 'var(--mono)', color: 'var(--ink-3)' }}>{r.phone}</span> : null}
                <button className="cl-x" onClick={() => delRep(r.id)}><Icon name="close" size={12} /></button>
              </div>
            ))
          )}
          <form className="crm-row-form" onSubmit={addRep}>
            <input value={repName} onChange={(e) => setRepName(e.target.value)} placeholder="نام نماینده" style={{ flex: 1, minWidth: 120 }} />
            <input value={repRole} onChange={(e) => setRepRole(e.target.value)} placeholder="سمت" style={{ width: 110 }} />
            <input value={repPhone} onChange={(e) => setRepPhone(e.target.value)} placeholder="تلفن" style={{ width: 120 }} />
            <button className="btn" type="submit">افزودن</button>
          </form>
        </div>
      </div>
    </>
  );
}

function CallsTab({ fileId, flash }: { fileId: number; flash: (t: string) => void }) {
  const [reports, setReports] = useState<CallReport[] | null>(null);
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('outbound');
  const [body, setBody] = useState('');

  const load = useCallback(() => {
    api.get<Envelope<CallReport[]>>(`/customer-files/${fileId}/call-reports`)
      .then((r) => setReports(r.data.data ?? []))
      .catch(() => setReports([]));
  }, [fileId]);

  useEffect(load, [load]);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!body.trim()) return;
    try {
      await api.post(`/customer-files/${fileId}/call-reports`, { direction, body: body.trim() });
      setBody('');
      load();
      flash('گزارش تماس ثبت شد.');
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="cd-sec">
      <h3>گزارش‌های تماس</h3>
      <div className="sec-in">
        {reports === null ? (
          <SkeletonRows count={3} height={36} />
        ) : reports.length === 0 ? (
          <div className="crm-empty-state" style={{ padding: '4px 0' }}>گزارشی ثبت نشده است.</div>
        ) : (
          reports.map((c) => (
            <div className="crm-line" key={c.id} style={{ alignItems: 'flex-start' }}>
              <span className="cl-lbl">{c.direction === 'inbound' ? 'ورودی' : 'خروجی'}</span>
              <span style={{ flex: 1 }}>{c.body}</span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)' }}>{faRelative(c.called_at)}</span>
            </div>
          ))
        )}
        <form className="crm-row-form" onSubmit={add}>
          <select value={direction} onChange={(e) => setDirection(e.target.value as 'inbound' | 'outbound')}>
            <option value="outbound">خروجی</option>
            <option value="inbound">ورودی</option>
          </select>
          <input value={body} onChange={(e) => setBody(e.target.value)} placeholder="شرح تماس…" style={{ flex: 1, minWidth: 160 }} />
          <button className="btn primary" type="submit">ثبت تماس</button>
        </form>
      </div>
    </div>
  );
}

function SalesTab({ fileId, flash }: { fileId: number; flash: (t: string) => void }) {
  const [opps, setOpps] = useState<Opportunity[] | null>(null);
  const [title, setTitle] = useState('');
  const [value, setValue] = useState('');
  const [probability, setProbability] = useState('');

  const load = useCallback(() => {
    api.get<Envelope<Opportunity[]>>(`/customer-files/${fileId}/opportunities`)
      .then((r) => setOpps(r.data.data ?? []))
      .catch(() => setOpps([]));
  }, [fileId]);

  useEffect(load, [load]);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || !value) return;
    try {
      await api.post(`/customer-files/${fileId}/opportunities`, {
        title: title.trim(), value: Number(value), probability: probability ? Number(probability) : 0,
      });
      setTitle(''); setValue(''); setProbability('');
      load();
      flash('فرصت فروش ثبت شد.');
    } catch (err) { flash(apiError(err)); }
  }

  const list = opps ?? [];
  const nominal = list.reduce((s, o) => s + Number(o.value), 0);
  const weighted = list.reduce((s, o) => s + Number(o.value) * (o.probability / 100), 0);

  return (
    <>
      <div className="crm-stats">
        <div className="crm-stat"><div className="cs-k">ارزش اسمی کل</div><div className="cs-v">{money(nominal)}</div></div>
        <div className="crm-stat"><div className="cs-k">درآمد محتمل (وزنی)</div><div className="cs-v">{money(Math.round(weighted))}</div></div>
        <div className="crm-stat"><div className="cs-k">تعداد فرصت‌ها</div><div className="cs-v">{faNum(list.length)}</div></div>
      </div>
      <div className="cd-sec">
        <h3>فرصت‌های فروش</h3>
        <div className="sec-in">
          {opps === null ? (
            <SkeletonRows count={3} height={36} />
          ) : list.length === 0 ? (
            <div className="crm-empty-state" style={{ padding: '4px 0' }}>فرصتی ثبت نشده است.</div>
          ) : (
            <div className="dtable">
              <div className="dth opp-cols">
                <span>عنوان</span><span>ارزش</span><span>احتمال</span><span>ارزش وزنی</span><span></span>
              </div>
              {list.map((o) => (
                <div className="dtr opp-cols" key={o.id}>
                  <span>{o.title}</span>
                  <span className="amt">{money(o.value)}</span>
                  <span><span className="prob"><span className="pbar"><i style={{ width: `${o.probability}%` }} /></span>{faNum(o.probability)}٪</span></span>
                  <span className="amt in">{money(Math.round(Number(o.value) * o.probability / 100))}</span>
                  <span></span>
                </div>
              ))}
            </div>
          )}
          <form className="crm-row-form" onSubmit={add}>
            <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="عنوان فرصت" style={{ flex: 1, minWidth: 140 }} />
            <input value={value} onChange={(e) => setValue(e.target.value)} placeholder="ارزش (تومان)" type="number" style={{ width: 130 }} />
            <input value={probability} onChange={(e) => setProbability(e.target.value)} placeholder="احتمال ٪" type="number" min={0} max={100} style={{ width: 90 }} />
            <button className="btn primary" type="submit">ثبت فرصت</button>
          </form>
        </div>
      </div>
    </>
  );
}

const INSTRUMENT_LABEL: Record<string, string> = {
  cash: 'نقد', cheque: 'چک', probable: 'احتمالی', cancellation: 'ابطال',
};
const SETTLEMENT_LABEL: Record<string, string> = {
  definite: 'قطعی', probable: 'محتمل', overdue: 'معوق',
};

function FinanceTab({ fileId, flash }: { fileId: number; flash: (t: string) => void }) {
  const [docs, setDocs] = useState<FinancialDocument[] | null>(null);
  const [amount, setAmount] = useState('');
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('inbound');
  const [instrument, setInstrument] = useState('cash');
  const [date, setDate] = useState<string | null>(null);

  const load = useCallback(() => {
    api.get<Envelope<FinancialDocument[]>>(`/customer-files/${fileId}/financial-documents`)
      .then((r) => setDocs(r.data.data ?? []))
      .catch(() => setDocs([]));
  }, [fileId]);

  useEffect(load, [load]);

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!amount || !date) return;
    try {
      await api.post(`/customer-files/${fileId}/financial-documents`, {
        amount: Number(amount), direction, instrument_type: instrument, document_date: date,
      });
      setAmount(''); setDate(null);
      load();
      flash('سند مالی ثبت شد.');
    } catch (err) { flash(apiError(err)); }
  }

  const list = docs ?? [];
  const inbound = list.filter((d) => d.direction === 'inbound').reduce((s, d) => s + Number(d.amount), 0);
  const outbound = list.filter((d) => d.direction === 'outbound').reduce((s, d) => s + Number(d.amount), 0);

  return (
    <>
      <div className="crm-stats">
        <div className="crm-stat"><div className="cs-k">جمع دریافتی</div><div className="cs-v amt in">{money(inbound)}</div></div>
        <div className="crm-stat"><div className="cs-k">جمع پرداختی</div><div className="cs-v amt out">{money(outbound)}</div></div>
        <div className="crm-stat"><div className="cs-k">مانده</div><div className="cs-v">{money(inbound - outbound)}</div></div>
      </div>
      <div className="cd-sec">
        <h3>اسناد مالی</h3>
        <div className="sec-in">
          {docs === null ? (
            <SkeletonRows count={3} height={36} />
          ) : list.length === 0 ? (
            <div className="crm-empty-state" style={{ padding: '4px 0' }}>سندی ثبت نشده است.</div>
          ) : (
            <div className="dtable">
              <div className="dth fin-cols">
                <span>مبلغ</span><span>جهت</span><span>ابزار</span><span>وضعیت</span><span>تاریخ</span>
              </div>
              {list.map((d) => (
                <div className="dtr fin-cols" key={d.id}>
                  <span className={`amt ${d.direction === 'inbound' ? 'in' : 'out'}`}>{money(d.amount)}</span>
                  <span>{d.direction === 'inbound' ? 'دریافتی' : 'پرداختی'}</span>
                  <span>{INSTRUMENT_LABEL[d.instrument_type] ?? d.instrument_type}</span>
                  <span>{SETTLEMENT_LABEL[d.settlement_status] ?? d.settlement_status}</span>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>{d.document_date}</span>
                </div>
              ))}
            </div>
          )}
          <form className="crm-row-form" onSubmit={add}>
            <input value={amount} onChange={(e) => setAmount(e.target.value)} placeholder="مبلغ" type="number" style={{ width: 130 }} />
            <select value={direction} onChange={(e) => setDirection(e.target.value as 'inbound' | 'outbound')}>
              <option value="inbound">دریافتی</option>
              <option value="outbound">پرداختی</option>
            </select>
            <select value={instrument} onChange={(e) => setInstrument(e.target.value)}>
              <option value="cash">نقد</option>
              <option value="cheque">چک</option>
              <option value="probable">احتمالی</option>
              <option value="cancellation">ابطال</option>
            </select>
            <JalaliDatePicker value={date} onChange={setDate} placeholder="تاریخِ سند" />
            <button className="btn primary" type="submit">ثبت سند</button>
          </form>
        </div>
      </div>
    </>
  );
}

function CreateCustomerModal({ onClose, onCreated }: { onClose: () => void; onCreated: (id: number) => void }) {
  const [customerName, setCustomerName] = useState('');
  const [businessName, setBusinessName] = useState('');
  const [email, setEmail] = useState('');
  const [address, setAddress] = useState('');
  const [postalCode, setPostalCode] = useState('');
  const [website, setWebsite] = useState('');
  const [fax, setFax] = useState('');
  const [economicCode, setEconomicCode] = useState('');
  const [description, setDescription] = useState('');
  const [phones, setPhones] = useState<{ number: string; label: string }[]>([]);
  const [phoneNum, setPhoneNum] = useState('');
  const [phoneLbl, setPhoneLbl] = useState('');
  const [moreOpen, setMoreOpen] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  function addPhone(): void {
    if (!phoneNum.trim()) return;
    setPhones((p) => [...p, { number: phoneNum.trim(), label: phoneLbl.trim() }]);
    setPhoneNum(''); setPhoneLbl('');
  }

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const r = await api.post<Envelope<CustomerFile>>('/customer-files', {
        customer_name: customerName,
        business_name: businessName || null,
        email: email || null,
        address: address || null,
        postal_code: postalCode || null,
        website: website || null,
        fax: fax || null,
        economic_code: economicCode || null,
        description: description || null,
        phone_numbers: phones.map((p) => ({ number: p.number, label: p.label || null })),
      });
      if (r.data.data) onCreated(r.data.data.id);
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox mbox-wide" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ثبت اطلاعات مشتری جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld fld2">
            <div><label>نام مشتری</label>
              <input type="text" value={customerName} onChange={(e) => setCustomerName(e.target.value)} required /></div>
            <div><label>نام تجاری</label>
              <input type="text" value={businessName} onChange={(e) => setBusinessName(e.target.value)} placeholder="نام شرکت یا برند…" /></div>
          </div>
          <div className="fld"><label>ایمیل</label>
            <input type="text" value={email} onChange={(e) => setEmail(e.target.value)} /></div>
          <div className="fld"><label>آدرس</label>
            <input type="text" value={address} onChange={(e) => setAddress(e.target.value)} /></div>
          <div className="fld"><label>شماره تلفن‌ها</label>
            {phones.map((p, i) => (
              <div className="crm-line" key={i}>
                {p.label ? <span className="cl-lbl">{p.label}</span> : null}
                <span style={{ fontFamily: 'var(--mono)' }}>{p.number}</span>
                <button type="button" className="cl-x" onClick={() => setPhones((x) => x.filter((_, j) => j !== i))}>
                  <Icon name="close" size={12} />
                </button>
              </div>
            ))}
            <div className="crm-row-form">
              <input value={phoneNum} onChange={(e) => setPhoneNum(e.target.value)} placeholder="شماره" style={{ flex: 1, minWidth: 120 }} />
              <input value={phoneLbl} onChange={(e) => setPhoneLbl(e.target.value)} placeholder="برچسب" style={{ width: 100 }} />
              <button type="button" className="btn" onClick={addPhone}>افزودن</button>
            </div>
          </div>
          <div className="collapse-h" onClick={() => setMoreOpen((v) => !v)}>
            <Icon name="caret" size={13} />
            اطلاعات بیشتر (وب‌سایت، کد پستی، فکس، کد اقتصادی)
          </div>
          {moreOpen ? (
            <>
              <div className="fld fld3">
                <div><label>وب‌سایت</label><input value={website} onChange={(e) => setWebsite(e.target.value)} /></div>
                <div><label>کد پستی</label><input value={postalCode} onChange={(e) => setPostalCode(e.target.value)} /></div>
                <div><label>فکس</label><input value={fax} onChange={(e) => setFax(e.target.value)} /></div>
              </div>
              <div className="fld"><label>کد اقتصادی</label>
                <input value={economicCode} onChange={(e) => setEconomicCode(e.target.value)} /></div>
            </>
          ) : null}
          <div className="fld" style={{ marginBottom: 0 }}><label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} placeholder="سوابق یا اطلاعات تکمیلی…" /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !customerName.trim()}>
            {busy ? 'در حال ساخت…' : 'ایجاد پرونده'}
          </button>
        </div>
      </form>
    </div>
  );
}
