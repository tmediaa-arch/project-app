import { useCallback, useEffect, useMemo, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { RichEditor } from '@/components/RichEditor';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative, initials } from '@/lib/format';
import '@css/pages/crm.css';

interface PhoneNumber { id: number; number: string; label: string | null }
interface Representative { id: number; name: string; phone: string | null; role: string | null }
interface CrmLabel { id: number; name: string; color: string }
interface MemberRef { id: number; full_name: string; role: string | null }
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
  labels?: CrmLabel[];
  members?: MemberRef[];
  creator?: { id: number; full_name: string } | null;
  conversation_id?: number | null;
  phone_numbers_count?: number;
  call_reports_count?: number;
  sales_opportunities_count?: number;
  financial_documents_count?: number;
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

type CrmTab = 'all' | 'labels' | 'sales' | 'finance';

export function CrmPage() {
  const [files, setFiles] = useState<CustomerFile[] | null>(null);
  const [labels, setLabels] = useState<CrmLabel[]>([]);
  const [search, setSearch] = useState('');
  const [tab, setTab] = useState<CrmTab>('all');
  const [activeLabel, setActiveLabel] = useState<number | 'all'>('all');
  const [selectedId, setSelectedId] = useState<number | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [denied, setDenied] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const loadLabels = useCallback(() => {
    api
      .get<Envelope<CrmLabel[]>>('/customer-files-labels')
      .then((r) => setLabels(r.data.data ?? []))
      .catch(() => setLabels([]));
  }, []);

  const loadList = useCallback(() => {
    setFiles(null);
    const params: Record<string, string | number> = {};
    if (search) params.search = search;
    if (activeLabel !== 'all') params.label_id = activeLabel;
    api
      .get<Envelope<CustomerFile[]>>('/customer-files', { params })
      .then((r) => { setFiles(r.data.data ?? []); setDenied(false); })
      .catch((err) => {
        if (err?.response?.status === 403) setDenied(true);
        setFiles([]);
      });
  }, [search, activeLabel]);

  useEffect(loadLabels, [loadLabels]);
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
        labels={labels}
        onLabelsChanged={loadLabels}
        onBack={() => { setSelectedId(null); loadList(); }}
        flash={flash}
      />
    );
  }

  const list = files ?? [];

  return (
    <div className="crm">
      <header className="page-h">
        <div className="crumb">
          <span>میزکار</span><span className="sep">/</span><span>پروندهٔ مشتریان</span>
        </div>
        <div className="h1row">
          <h1>پروندهٔ مشتریان</h1>
          <span className="sub">
            <b>{faNum(list.length)}</b> پرونده · همکاری با مشتریان، فروش و اسناد مالی
          </span>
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
        <AllFilesPanel
          files={files}
          search={search}
          onSearch={setSearch}
          labels={labels}
          activeLabel={activeLabel}
          onLabelChange={setActiveLabel}
          onOpenFile={setSelectedId}
        />
      ) : null}

      {tab === 'labels' ? (
        <LabelsPanel
          labels={labels}
          onChanged={loadLabels}
          onSelectLabel={(id) => { setTab('all'); setActiveLabel(id); }}
          flash={flash}
        />
      ) : null}

      {tab === 'sales' ? <SalesMonitoringPanel /> : null}
      {tab === 'finance' ? <FinanceMonitoringPanel /> : null}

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

function AllFilesPanel({ files, search, onSearch, labels, activeLabel, onLabelChange, onOpenFile }: {
  files: CustomerFile[] | null;
  search: string;
  onSearch: (v: string) => void;
  labels: CrmLabel[];
  activeLabel: number | 'all';
  onLabelChange: (v: number | 'all') => void;
  onOpenFile: (id: number) => void;
}) {
  return (
    <>
      <div className="toolbar2">
        <div className="tb-search">
          <Icon name="search" size={13} />
          <input value={search} onChange={(e) => onSearch(e.target.value)} placeholder="جستجوی نام مشتری یا شرکت…" />
        </div>
        <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>برچسب:</span>
        <span className={activeLabel === 'all' ? 'lchip on' : 'lchip'} onClick={() => onLabelChange('all')}>همه</span>
        {labels.map((L) => (
          <span
            key={L.id}
            className={activeLabel === L.id ? 'lchip on' : 'lchip'}
            onClick={() => onLabelChange(L.id)}
          >
            <span className="d" style={{ background: L.color }} />{L.name}
          </span>
        ))}
      </div>

      {files === null ? (
        <div style={{ padding: '18px 24px' }}><SkeletonRows count={4} height={120} /></div>
      ) : files.length === 0 ? (
        <div className="crm-empty-state">پرونده‌ای یافت نشد.</div>
      ) : (
        <div className="grid-cust">
          {files.map((f) => {
            const phonesCount = f.phone_numbers_count ?? f.phone_numbers?.length ?? 0;
            const docsCount = f.financial_documents_count ?? 0;
            const oppsCount = f.sales_opportunities_count ?? 0;
            return (
              <div key={f.id} className="ccard" onClick={() => onOpenFile(f.id)}>
                <div className="cc-top">
                  <span className="cc-av">{initials(f.customer_name)}</span>
                  <div>
                    <div className="cc-nm">{f.customer_name}</div>
                    <div className="cc-brand">
                      {f.business_name || 'بدون نام تجاری'} · CUS-{faNum(String(f.id).padStart(3, '0'))}
                    </div>
                  </div>
                </div>
                {(f.labels ?? []).length > 0 ? (
                  <div className="cc-labels">
                    {(f.labels ?? []).map((L) => (
                      <span className="ctag" key={L.id}>
                        <span className="d" style={{ background: L.color }} />{L.name}
                      </span>
                    ))}
                  </div>
                ) : null}
                <div className="cc-foot">
                  <div className="ppl">
                    {(f.members ?? []).slice(0, 3).map((m) => (
                      <span className="av" key={m.id}>{initials(m.full_name)}</span>
                    ))}
                    {(f.members ?? []).length === 0 && f.creator ? (
                      <span className="av">{initials(f.creator.full_name)}</span>
                    ) : null}
                  </div>
                  <div className="cstat">
                    <span><Icon name="letters" size={11} /> {faNum(docsCount)} سند</span>
                    <span><Icon name="monitor" size={11} /> {faNum(oppsCount)} فرصت</span>
                    <span><Icon name="phone" size={11} /> {faNum(phonesCount)}</span>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      )}
    </>
  );
}

function LabelsPanel({ labels, onChanged, onSelectLabel, flash }: {
  labels: CrmLabel[];
  onChanged: () => void;
  onSelectLabel: (id: number) => void;
  flash: (t: string) => void;
}) {
  const [editingId, setEditingId] = useState<number | null>(null);
  const [draftName, setDraftName] = useState('');
  const [draftColor, setDraftColor] = useState('#e74c3c');
  const [createOpen, setCreateOpen] = useState(false);
  const [newName, setNewName] = useState('');
  const [newColor, setNewColor] = useState('#3b82f6');
  const [creating, setCreating] = useState(false);

  const LABEL_COLORS = ['#3b82f6', '#22c55e', '#ef4444', '#f59e0b', '#a855f7', '#06b6d4', '#ec4899', '#64748b'];

  async function submitNewLabel(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!newName.trim() || creating) return;
    setCreating(true);
    try {
      await api.post('/customer-files-labels', { name: newName.trim(), color: newColor });
      onChanged();
      flash('برچسب ساخته شد.');
      setCreateOpen(false);
      setNewName('');
      setNewColor('#3b82f6');
    } catch (err) { flash(apiError(err)); }
    finally { setCreating(false); }
  }

  async function saveEdit(id: number): Promise<void> {
    try {
      await api.put(`/customer-files-labels/${id}`, { name: draftName, color: draftColor });
      setEditingId(null);
      onChanged();
      flash('برچسب به‌روزرسانی شد.');
    } catch (err) { flash(apiError(err)); }
  }

  async function deleteLabel(id: number): Promise<void> {
    if (!window.confirm('این برچسب حذف شود؟')) return;
    try {
      await api.delete(`/customer-files-labels/${id}`);
      onChanged();
      flash('برچسب حذف شد.');
    } catch (err) { flash(apiError(err)); }
  }

  return (
    <div className="label-grid">
      {labels.map((L) => editingId === L.id ? (
        <div className="label-card" key={L.id}>
          <input value={draftName} onChange={(e) => setDraftName(e.target.value)}
            style={{ width: '100%', border: '1px solid var(--rule)', padding: '6px 8px', fontFamily: 'var(--sans)', fontSize: 13 }} />
          <input type="color" value={/^#/.test(draftColor) ? draftColor : '#888888'}
            onChange={(e) => setDraftColor(e.target.value)}
            style={{ width: 60, height: 26, border: '1px solid var(--rule)' }} />
          <div style={{ display: 'flex', gap: 6 }}>
            <button className="btn" onClick={() => setEditingId(null)}>انصراف</button>
            <button className="btn primary" onClick={() => saveEdit(L.id)}>ذخیره</button>
          </div>
        </div>
      ) : (
        <div className="label-card" key={L.id} onClick={() => onSelectLabel(L.id)}>
          <div className="lc-top">
            <span className="lc-d" style={{ background: L.color }} />
            <span className="lc-nm">{L.name}</span>
            <div className="lc-acts" onClick={(e) => e.stopPropagation()}>
              <button onClick={() => { setEditingId(L.id); setDraftName(L.name); setDraftColor(L.color); }}>
                <Icon name="edit" size={12} />
              </button>
              <button onClick={() => deleteLabel(L.id)}><Icon name="trash" size={12} /></button>
            </div>
          </div>
          <div className="lc-cnt">برای فیلتر کلیک کنید</div>
        </div>
      ))}
      <div className="label-card dashed" onClick={() => setCreateOpen(true)} style={{ cursor: 'pointer' }}>
        <div className="lc-top">
          <Icon name="plus" size={14} />
          <span className="lc-nm" style={{ fontWeight: 500 }}>برچسب جدید</span>
        </div>
        <div className="lc-cnt">ساختِ برچسبِ پروندهٔ مشتری</div>
      </div>

      {createOpen ? (
        <div className="mov" onClick={() => !creating && setCreateOpen(false)}>
          <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submitNewLabel}>
            <div className="mbox-h"><h3>برچسبِ تازه</h3></div>
            <div className="mbox-b">
              <div className="fld">
                <label>نامِ برچسب</label>
                <input
                  autoFocus
                  value={newName}
                  onChange={(e) => setNewName(e.target.value)}
                  placeholder="مثلاً: مشتری ویژه"
                  maxLength={32}
                  required
                />
              </div>
              <div className="fld">
                <label>رنگ</label>
                <div style={{ display: 'flex', gap: 8, flexWrap: 'wrap' }}>
                  {LABEL_COLORS.map((c) => (
                    <button
                      key={c}
                      type="button"
                      onClick={() => setNewColor(c)}
                      style={{
                        width: 32, height: 32, background: c, border: 'none', cursor: 'pointer',
                        outline: newColor === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2,
                        borderRadius: 4,
                      }}
                      aria-label={c}
                    />
                  ))}
                </div>
              </div>
            </div>
            <div className="mbox-f">
              <button type="button" className="btn" onClick={() => setCreateOpen(false)} disabled={creating}>انصراف</button>
              <button type="submit" className="btn primary anim-press" disabled={creating || !newName.trim()}>
                {creating ? 'در حالِ ساخت…' : 'ساختِ برچسب'}
              </button>
            </div>
          </form>
        </div>
      ) : null}
    </div>
  );
}

function SalesMonitoringPanel() {
  return (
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
  );
}

function FinanceMonitoringPanel() {
  return (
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
  );
}

interface FeedItem {
  key: string;
  type: 'call' | 'opp' | 'fin' | 'task' | 'meet';
  title: string;
  meta: string;
  at: number;
  dir?: string;
}

function CustomerDetail({ fileId, labels, onLabelsChanged, onBack, flash }: {
  fileId: number;
  labels: CrmLabel[];
  onLabelsChanged: () => void;
  onBack: () => void;
  flash: (t: string) => void;
}) {
  const [file, setFile] = useState<CustomerFile | null>(null);
  const [calls, setCalls] = useState<CallReport[]>([]);
  const [opps, setOpps] = useState<Opportunity[]>([]);
  const [docs, setDocs] = useState<FinancialDocument[]>([]);
  const [moreInfoOpen, setMoreInfoOpen] = useState(false);
  const [editOpen, setEditOpen] = useState(false);
  const [labelPopOpen, setLabelPopOpen] = useState(false);
  const [openModal, setOpenModal] = useState<'call' | 'opportunity' | 'findoc' | null>(null);

  const load = useCallback(() => {
    api.get<Envelope<CustomerFile>>(`/customer-files/${fileId}`)
      .then((r) => setFile(r.data.data ?? null))
      .catch((err) => flash(apiError(err)));

    api.get<Envelope<CallReport[]>>(`/customer-files/${fileId}/call-reports`)
      .then((r) => setCalls(r.data.data ?? []))
      .catch(() => setCalls([]));

    api.get<Envelope<Opportunity[]>>(`/customer-files/${fileId}/opportunities`)
      .then((r) => setOpps(r.data.data ?? []))
      .catch(() => setOpps([]));

    api.get<Envelope<FinancialDocument[]>>(`/customer-files/${fileId}/financial-documents`)
      .then((r) => setDocs(r.data.data ?? []))
      .catch(() => setDocs([]));
  }, [fileId, flash]);

  useEffect(load, [load]);

  async function attachLabel(labelId: number): Promise<void> {
    try {
      await api.post(`/customer-files/${fileId}/labels`, { label_id: labelId });
      load();
      setLabelPopOpen(false);
    } catch (err) { flash(apiError(err)); }
  }

  async function detachLabel(labelId: number): Promise<void> {
    try {
      await api.delete(`/customer-files/${fileId}/labels/${labelId}`);
      load();
    } catch (err) { flash(apiError(err)); }
  }

  async function archive(): Promise<void> {
    if (!window.confirm('این پرونده آرشیو شود؟')) return;
    try {
      await api.delete(`/customer-files/${fileId}`);
      flash('پرونده آرشیو شد.');
      onBack();
    } catch (err) { flash(apiError(err)); }
  }

  const feed = useMemo<FeedItem[]>(() => {
    const items: FeedItem[] = [];
    for (const c of calls) {
      items.push({
        key: 'call-' + c.id,
        type: 'call',
        title: c.body,
        meta: c.called_at ? faRelative(c.called_at) : '',
        at: c.called_at ? new Date(c.called_at).getTime() : 0,
        dir: c.direction === 'inbound' ? 'ورودی' : 'خروجی',
      });
    }
    for (const o of opps) {
      items.push({
        key: 'opp-' + o.id,
        type: 'opp',
        title: o.title,
        meta: `ارزش ${money(o.value)} · احتمال ${faNum(o.probability)}٪`,
        at: 0,
      });
    }
    for (const d of docs) {
      items.push({
        key: 'fin-' + d.id,
        type: 'fin',
        title: (d.direction === 'inbound' ? '+' : '-') + money(d.amount) + ' تومان',
        meta: `${d.direction === 'inbound' ? 'دریافتی' : 'پرداختی'} · ${d.document_date ?? ''}`,
        at: d.document_date ? new Date(d.document_date).getTime() : 0,
      });
    }
    return items.sort((a, b) => b.at - a.at);
  }, [calls, opps, docs]);

  if (!file) {
    return (
      <div className="cd-layout">
        <aside className="cinfo"><div style={{ padding: 16 }}><SkeletonRows count={6} height={42} /></div></aside>
        <main className="cgroup"><div style={{ padding: 22 }}><SkeletonRows count={5} height={48} /></div></main>
      </div>
    );
  }

  const memberCount = (file.members ?? []).length;

  return (
    <div className="cd-layout">
      <aside className="cinfo">
        <div className="ci-head">
          <button className="ci-back" title="بازگشت" onClick={onBack}><Icon name="caret" size={12} /></button>
          <button className="edit" title="ویرایش" onClick={() => setEditOpen(true)}><Icon name="edit" size={12} /></button>
          <div className="ci-crumb" onClick={onBack}>پروندهٔ مشتریان / جزئیات</div>
          <div className="ci-av">{initials(file.customer_name)}</div>
          <div className="ci-nm">{file.customer_name}</div>
          <div className="ci-brand">
            {file.business_name || 'بدون نام تجاری'} · CUS-{faNum(String(file.id).padStart(3, '0'))}
          </div>
        </div>

        <div className="ci-sec">
          <h4>
            برچسبِ پرونده
            <span className="add" onClick={() => setLabelPopOpen((v) => !v)}>+ افزودن</span>
          </h4>
          <div className="ci-labels">
            {(file.labels ?? []).length === 0 ? (
              <span style={{ fontSize: 11.5, color: 'var(--ink-4)' }}>برچسبی متصل نشده است.</span>
            ) : (file.labels ?? []).map((L) => (
              <span className="ctag" key={L.id}>
                <span className="d" style={{ background: L.color }} />{L.name}
                <span className="x" onClick={() => detachLabel(L.id)}>×</span>
              </span>
            ))}
          </div>
          {labelPopOpen ? (
            <div className="lpop" style={{ marginTop: 8, position: 'static' }}>
              {labels.length === 0 ? (
                <div style={{ padding: 8, color: 'var(--ink-3)', fontSize: 12 }}>برچسبی تعریف نشده است.</div>
              ) : labels.map((L) => {
                const attached = (file.labels ?? []).some((x) => x.id === L.id);
                return (
                  <div key={L.id} className={attached ? 'lpop-row on' : 'lpop-row'}
                    onClick={() => attached ? detachLabel(L.id) : attachLabel(L.id)}>
                    <span className="d" style={{ background: L.color }} />
                    {L.name}
                    {attached ? <span style={{ marginInlineStart: 'auto' }}>✓</span> : null}
                  </div>
                );
              })}
            </div>
          ) : null}
        </div>

        <div className="ci-sec">
          <h4>
            اعضای پرونده
            <span className="meta">{faNum(memberCount || (file.creator ? 1 : 0))} نفر</span>
          </h4>
          {file.creator ? (
            <div className="ci-mbr">
              <span className="av">{initials(file.creator.full_name)}</span>
              {file.creator.full_name}
              <span className="rl">ایجادکننده</span>
            </div>
          ) : null}
          {(file.members ?? []).map((m) => (
            <div className="ci-mbr" key={m.id}>
              <span className="av">{initials(m.full_name)}</span>
              {m.full_name}
              {m.role ? <span className="rl">{m.role}</span> : null}
            </div>
          ))}
        </div>

        <div className="ci-sec">
          <h4>
            فرصت‌های فروش
            <span className="meta">{faNum(opps.length)} مورد · پ</span>
          </h4>
          <div className="ci-btns">
            <button className="btn" onClick={() => setOpenModal('opportunity')}>
              <Icon name="monitor" size={12} />فرصت فروش
            </button>
            <button className="btn" onClick={() => setOpenModal('findoc')}>
              <Icon name="letters" size={12} />سند مالی
            </button>
          </div>
          {opps.slice(0, 3).map((o) => (
            <div className="rec-card" key={o.id}>
              <div className="rc-t"><span>{o.title}</span><span className="rc-amt">{money(o.value)}</span></div>
              <div className="rc-m">
                <span className="rc-prob"><i style={{ width: `${o.probability}%` }} /></span>
                <span>{faNum(o.probability)}٪</span>
                <span>·</span>
                <span>وزنی {money(Math.round(Number(o.value) * o.probability / 100))}</span>
              </div>
            </div>
          ))}
        </div>

        <div className="ci-sec">
          <h4>
            اسناد مالی
            <span className="meta">{faNum(docs.length)} مورد · پ</span>
          </h4>
          {docs.slice(0, 3).map((d) => (
            <div className="rec-card" key={d.id}>
              <div className="rc-t">
                <span>{d.description || (d.direction === 'inbound' ? 'دریافتی' : 'پرداختی')}</span>
                <span className={d.direction === 'inbound' ? 'rc-amt in' : 'rc-amt out'}>
                  {d.direction === 'inbound' ? '+' : '-'}{money(d.amount)}
                </span>
              </div>
              <div className="rc-m">
                <span>{d.direction === 'inbound' ? 'دریافتی' : 'پرداختی'} · {INSTRUMENT_LABEL[d.instrument_type] ?? d.instrument_type}</span>
                <span>·</span>
                <span>{d.document_date ?? '—'}</span>
              </div>
            </div>
          ))}
        </div>

        <div className="ci-sec">
          <h4>اطلاعات تماس</h4>
          {(file.phone_numbers ?? []).map((p) => (
            <div className="ci-frow" key={p.id}>
              <span className="fk">{p.label || 'تلفن'}</span>
              <span style={{ fontFamily: 'var(--mono)' }}>{p.number}</span>
            </div>
          ))}
          {file.address ? (
            <div className="ci-frow"><span className="fk">آدرس</span><span>{file.address}</span></div>
          ) : null}
        </div>

        <div className="ci-sec">
          <div className={moreInfoOpen ? 'collapse-h open' : 'collapse-h'} onClick={() => setMoreInfoOpen((v) => !v)}>
            <Icon name="caret" size={12} />
            <span>اطلاعاتِ بیشتر</span>
          </div>
          {moreInfoOpen ? (
            <>
              <div className="ci-frow"><span className="fk">وب‌سایت</span><span>{file.website || '—'}</span></div>
              <div className="ci-frow"><span className="fk">ایمیل</span><span>{file.email || '—'}</span></div>
              <div className="ci-frow"><span className="fk">کد پستی</span><span>{file.postal_code || '—'}</span></div>
              <div className="ci-frow"><span className="fk">کد اقتصادی</span><span>{file.economic_code || '—'}</span></div>
              <div className="ci-frow"><span className="fk">فکس</span><span>{file.fax || '—'}</span></div>
            </>
          ) : null}
        </div>

        <div className="ci-sec">
          {file.status === 'active' ? (
            <button className="btn" onClick={archive}
              style={{ width: '100%', justifyContent: 'center', color: 'var(--warn)', borderColor: 'color-mix(in oklch,var(--warn),transparent 60%)' }}>
              <Icon name="archive" size={12} />آرشیوِ پرونده
            </button>
          ) : (
            <div className="crm-status" style={{ textAlign: 'center', padding: 8 }}>آرشیو شده</div>
          )}
        </div>
      </aside>

      <main className="cgroup">
        <header className="cg-h">
          <div className="av">{initials(file.customer_name)}</div>
          <div>
            <div className="nm">گروه پروندهٔ {file.customer_name}</div>
            <div className="sub">{faNum(memberCount + (file.creator ? 1 : 0))} عضو · فعالیت‌های پرونده</div>
          </div>
          <div className="acts">
            <button title="گزارش تماس" onClick={() => setOpenModal('call')}>
              <Icon name="phone" size={15} />
            </button>
            <button title="فرصت فروش" onClick={() => setOpenModal('opportunity')}>
              <Icon name="monitor" size={15} />
            </button>
            <button title="سند مالی" onClick={() => setOpenModal('findoc')}>
              <Icon name="letters" size={15} />
            </button>
          </div>
        </header>

        <div className="cg-body">
          {feed.length === 0 ? (
            <div className="crm-empty-state">هنوز فعالیتی در این پرونده ثبت نشده است.</div>
          ) : (
            feed.map((item) => (
              <div key={item.key} className={`evt-card ${item.type}`}>
                <div className="ev-h">
                  <Icon name={ICON_FOR_TYPE[item.type]} size={12} />
                  {LABEL_FOR_TYPE[item.type]}
                  {item.dir ? <span className="ev-dir">{item.dir}</span> : null}
                </div>
                <div className="ev-b">
                  <div className="ev-t">{item.title}</div>
                  <div className="ev-m">
                    <Icon name="clock" size={11} />
                    <span>{item.meta}</span>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        <footer className="composer">
          <div className="comp-tools">
            <button title="گزارش تماس" onClick={() => setOpenModal('call')}>
              <Icon name="phone" size={15} />
            </button>
            <button title="فرصت فروش" onClick={() => setOpenModal('opportunity')}>
              <Icon name="monitor" size={15} />
            </button>
            <button title="سند مالی" onClick={() => setOpenModal('findoc')}>
              <Icon name="letters" size={15} />
            </button>
          </div>
          <div className="comp-row">
            <textarea rows={1} placeholder="یادداشتی برای این پرونده بنویسید… (در نسخهٔ بعد به چتِ گروه متصل می‌شود)" disabled />
            <button className="comp-send" disabled><Icon name="caret" size={14} /></button>
          </div>
        </footer>
      </main>

      {openModal === 'call' ? (
        <CallReportModal fileId={fileId} onClose={() => setOpenModal(null)} onCreated={() => { setOpenModal(null); load(); flash('گزارش تماس ثبت شد.'); }} />
      ) : null}
      {openModal === 'opportunity' ? (
        <OpportunityModal fileId={fileId} onClose={() => setOpenModal(null)} onCreated={() => { setOpenModal(null); load(); flash('فرصت فروش ثبت شد.'); }} />
      ) : null}
      {openModal === 'findoc' ? (
        <FinDocModal fileId={fileId} onClose={() => setOpenModal(null)} onCreated={() => { setOpenModal(null); load(); flash('سند مالی ثبت شد.'); }} />
      ) : null}
      {editOpen ? (
        <EditCustomerModal file={file} onClose={() => setEditOpen(false)} onSaved={() => { setEditOpen(false); load(); flash('پرونده به‌روزرسانی شد.'); onLabelsChanged(); }} />
      ) : null}
    </div>
  );
}

const ICON_FOR_TYPE: Record<FeedItem['type'], string> = {
  call: 'phone', opp: 'monitor', fin: 'letters', task: 'tasks', meet: 'meetings',
};
const LABEL_FOR_TYPE: Record<FeedItem['type'], string> = {
  call: 'گزارش تماس', opp: 'فرصت فروش', fin: 'سند مالی', task: 'وظیفهٔ پیگیری', meet: 'صورتجلسه',
};

const INSTRUMENT_LABEL: Record<string, string> = {
  cash: 'نقد', cheque: 'چک', probable: 'احتمالی', cancellation: 'ابطال',
};

function CreateCustomerModal({ onClose, onCreated }: { onClose: () => void; onCreated: (id: number) => void }) {
  const [customerName, setCustomerName] = useState('');
  const [businessName, setBusinessName] = useState('');
  const [phoneNumber, setPhoneNumber] = useState('');
  const [phoneLabel, setPhoneLabel] = useState('');
  const [address, setAddress] = useState('');
  const [postalCode, setPostalCode] = useState('');
  const [website, setWebsite] = useState('');
  const [fax, setFax] = useState('');
  const [economicCode, setEconomicCode] = useState('');
  const [description, setDescription] = useState('');
  const [moreOpen, setMoreOpen] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      const r = await api.post<Envelope<CustomerFile>>('/customer-files', {
        customer_name: customerName,
        business_name: businessName || null,
        address: address || null,
        postal_code: postalCode || null,
        website: website || null,
        fax: fax || null,
        economic_code: economicCode || null,
        description: description || null,
        phone_numbers: phoneNumber.trim()
          ? [{ number: phoneNumber.trim(), label: phoneLabel.trim() || null }]
          : [],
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
              <input type="text" value={customerName} onChange={(e) => setCustomerName(e.target.value)} required
                placeholder="نام و نام خانوادگی یا شهرت…" /></div>
            <div><label>نام تجاری</label>
              <input type="text" value={businessName} onChange={(e) => setBusinessName(e.target.value)} placeholder="نام شرکت یا برند…" /></div>
          </div>
          <div className="fld fld2">
            <div><label>شماره تماس</label>
              <input type="text" value={phoneNumber} onChange={(e) => setPhoneNumber(e.target.value)} placeholder="۰۲۱-…" /></div>
            <div><label>عنوان شماره</label>
              <input type="text" value={phoneLabel} onChange={(e) => setPhoneLabel(e.target.value)} placeholder="مثلاً: دفتر مرکزی" /></div>
          </div>
          <div className="fld"><label>آدرس</label>
            <input type="text" value={address} onChange={(e) => setAddress(e.target.value)} placeholder="آدرسِ مشتری…" /></div>
          <div className="fld"><label>توضیحات پرونده</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} placeholder="سوابق یا اطلاعات تکمیلی…" /></div>
          <div className={moreOpen ? 'collapse-h row-style open' : 'collapse-h row-style'} onClick={() => setMoreOpen((v) => !v)}>
            <Icon name="caret" size={13} />
            <span>اطلاعاتِ بیشتر (وب‌سایت، ایمیل، کد پستی، فکس، کد اقتصادی)</span>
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
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !customerName.trim()} aria-busy={busy}>
            {busy ? 'در حال ساخت…' : 'ایجاد پرونده'}
          </button>
        </div>
      </form>
    </div>
  );
}

function EditCustomerModal({ file, onClose, onSaved }: { file: CustomerFile; onClose: () => void; onSaved: () => void }) {
  const [form, setForm] = useState({
    customer_name: file.customer_name,
    business_name: file.business_name ?? '',
    address: file.address ?? '',
    postal_code: file.postal_code ?? '',
    website: file.website ?? '',
    email: file.email ?? '',
    fax: file.fax ?? '',
    economic_code: file.economic_code ?? '',
    description: file.description ?? '',
  });
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setBusy(true);
    setError('');
    try {
      await api.put(`/customer-files/${file.id}`, form);
      onSaved();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox mbox-wide" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ویرایش اطلاعات مشتری</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld fld2">
            <div><label>نام مشتری</label>
              <input value={form.customer_name} onChange={(e) => setForm({ ...form, customer_name: e.target.value })} required /></div>
            <div><label>نام تجاری</label>
              <input value={form.business_name} onChange={(e) => setForm({ ...form, business_name: e.target.value })} /></div>
          </div>
          <div className="fld"><label>آدرس</label>
            <input value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })} /></div>
          <div className="fld fld3">
            <div><label>ایمیل</label><input value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} /></div>
            <div><label>وب‌سایت</label><input value={form.website} onChange={(e) => setForm({ ...form, website: e.target.value })} /></div>
            <div><label>کد پستی</label><input value={form.postal_code} onChange={(e) => setForm({ ...form, postal_code: e.target.value })} /></div>
          </div>
          <div className="fld fld2">
            <div><label>فکس</label><input value={form.fax} onChange={(e) => setForm({ ...form, fax: e.target.value })} /></div>
            <div><label>کد اقتصادی</label><input value={form.economic_code} onChange={(e) => setForm({ ...form, economic_code: e.target.value })} /></div>
          </div>
          <div className="fld"><label>توضیحات</label>
            <RichEditor value={form.description} onChange={(v) => setForm({ ...form, description: v })} minHeight={120} compact /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !form.customer_name.trim()} aria-busy={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
          </button>
        </div>
      </form>
    </div>
  );
}

function CallReportModal({ fileId, onClose, onCreated }: { fileId: number; onClose: () => void; onCreated: () => void }) {
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('outbound');
  const [body, setBody] = useState('');
  const [calledAt, setCalledAt] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!body.trim()) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/call-reports`, {
        direction, body: body.trim(), called_at: calledAt,
      });
      onCreated();
    } catch (err) {
      console.error(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ثبت گزارش تماس</h3></div>
        <div className="mbox-b">
          <div className="fld"><label>نوع تماس</label>
            <div className="seg2">
              <button type="button" className={direction === 'inbound' ? 'on' : ''} onClick={() => setDirection('inbound')}>ورودی</button>
              <button type="button" className={direction === 'outbound' ? 'on' : ''} onClick={() => setDirection('outbound')}>خروجی</button>
            </div>
          </div>
          <div className="fld"><label>تاریخ تماس</label>
            <JalaliDatePicker value={calledAt} onChange={setCalledAt} placeholder="تاریخِ تماس" /></div>
          <div className="fld"><label>گزارش</label>
            <RichEditor value={body} onChange={setBody} minHeight={140} placeholder="شرحِ تماس…" compact /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !body.trim()} aria-busy={busy}>ارسال گزارش</button>
        </div>
      </form>
    </div>
  );
}

function OpportunityModal({ fileId, onClose, onCreated }: { fileId: number; onClose: () => void; onCreated: () => void }) {
  const [title, setTitle] = useState('');
  const [value, setValue] = useState('');
  const [probability, setProbability] = useState('60');
  const [description, setDescription] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || !value) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/opportunities`, {
        title: title.trim(),
        value: Number(value),
        probability: Number(probability),
        description: description || null,
      });
      onCreated();
    } catch (err) {
      console.error(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h">
          <span className="ov-pre" style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>نسخهٔ پیشرفته</span>
          <h3 style={{ flex: 1 }}>ثبت فرصت فروش</h3>
        </div>
        <div className="mbox-b">
          <div className="fld"><label>عنوان فرصت فروش</label>
            <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="نامِ فرصت…" /></div>
          <div className="fld fld2">
            <div><label>ارزش اسمی (تومان)</label>
              <input type="number" value={value} onChange={(e) => setValue(e.target.value)} placeholder="۰" /></div>
            <div><label>درصد احتمال موفقیت</label>
              <input type="number" min={0} max={100} value={probability} onChange={(e) => setProbability(e.target.value)} /></div>
          </div>
          <div className="fld"><label>توضیحات</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim() || !value} aria-busy={busy}>ثبت فرصت</button>
        </div>
      </form>
    </div>
  );
}

function FinDocModal({ fileId, onClose, onCreated }: { fileId: number; onClose: () => void; onCreated: () => void }) {
  const [amount, setAmount] = useState('');
  const [docDate, setDocDate] = useState<string | null>(null);
  const [direction, setDirection] = useState<'inbound' | 'outbound'>('inbound');
  const [instrument, setInstrument] = useState<'cash' | 'cheque' | 'probable' | 'cancellation'>('cash');
  const [description, setDescription] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!amount || !docDate) return;
    setBusy(true);
    try {
      await api.post(`/customer-files/${fileId}/financial-documents`, {
        amount: Number(amount),
        direction,
        instrument_type: instrument,
        document_date: docDate,
        description: description || null,
      });
      onCreated();
    } catch (err) {
      console.error(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h">
          <span className="ov-pre" style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>نسخهٔ پیشرفته</span>
          <h3 style={{ flex: 1 }}>ثبت سند مالی</h3>
        </div>
        <div className="mbox-b">
          <div className="fld fld2">
            <div><label>مبلغ (تومان)</label>
              <input type="number" value={amount} onChange={(e) => setAmount(e.target.value)} placeholder="۰" /></div>
            <div><label>تاریخ</label>
              <JalaliDatePicker value={docDate} onChange={setDocDate} placeholder="تاریخ سند" /></div>
          </div>
          <div className="fld"><label>نوع سند</label>
            <div className="seg2">
              <button type="button" className={direction === 'inbound' ? 'on' : ''} onClick={() => setDirection('inbound')}>دریافتی</button>
              <button type="button" className={direction === 'outbound' ? 'on' : ''} onClick={() => setDirection('outbound')}>پرداختی</button>
            </div>
          </div>
          <div className="fld"><label>ابزار</label>
            <div className="seg2">
              {(['cash', 'cheque', 'probable', 'cancellation'] as const).map((k) => (
                <button key={k} type="button" className={instrument === k ? 'on' : ''} onClick={() => setInstrument(k)}>
                  {INSTRUMENT_LABEL[k]}
                </button>
              ))}
            </div>
          </div>
          <div className="fld"><label>شرح سند</label>
            <textarea value={description} onChange={(e) => setDescription(e.target.value)} /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !amount || !docDate} aria-busy={busy}>ثبت سند</button>
        </div>
      </form>
    </div>
  );
}
