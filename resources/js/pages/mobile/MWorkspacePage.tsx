import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, initials } from '@/lib/format';

type Tab = 'general' | 'domain' | 'whitelabel' | 'members' | 'invite' | 'removed' | 'billing' | 'permissions' | 'positions';

interface WorkspaceInfo {
  display_name: string | null;
  default_background: string | null;
  settings: Record<string, unknown> | null;
}
interface Member {
  id: number; full_name: string; mobile: string;
  role: string; status: string;
  position: { id: number; title: string } | null;
  permission_keys?: string[];
}
interface Position { id: number; title: string }
interface BillingPlan {
  id: number; name: string; slug: string; tier: number;
  price: number; currency: string; billing_cycle: string;
  user_limit?: number; storage_quota_bytes?: number;
  is_current?: boolean;
}
interface BillingSummary {
  plan: BillingPlan | null;
  subscription: { status: string; expires_at: string | null } | null;
  usage: { user_count: number; user_limit: number; storage_used_bytes: number; storage_quota_bytes: number };
  available_plans: BillingPlan[];
}

const PERMISSIONS = [
  { key: 'chat_advanced', label: 'گفتگوی پیشرفته' },
  { key: 'create_channel', label: 'ساخت کانال' },
  { key: 'crm', label: 'پروندهٔ مشتریان' },
  { key: 'monitoring', label: 'مانیتورینگ' },
  { key: 'secretariat', label: 'دبیرخانه' },
  { key: 'sales_opportunity', label: 'فرصت فروش' },
  { key: 'financial_doc', label: 'سند مالی' },
];

const ROLE_LABEL: Record<string, string> = {
  owner: 'مالک', admin: 'مدیر', member: 'عضو', guest: 'مهمان',
};

function formatBytes(b: number): string {
  if (b < 1024 * 1024) return `${faNum((b / 1024).toFixed(0))} KB`;
  if (b < 1024 * 1024 * 1024) return `${faNum((b / 1048576).toFixed(1))} MB`;
  return `${faNum((b / 1073741824).toFixed(2))} GB`;
}

function formatPrice(amount: number, currency: string): string {
  if (currency === 'IRR') return `${faNum(Math.round(amount / 10).toLocaleString('en-US'))} تومان`;
  return `${faNum(amount.toLocaleString('en-US'))} ${currency}`;
}

export function MWorkspacePage() {
  const { user } = useAuth();
  const t = useT();
  const isManager = user?.role === 'owner' || user?.role === 'admin';
  const isOwner = user?.role === 'owner';
  const [tab, setTab] = useState<Tab>('general');
  const [info, setInfo] = useState<WorkspaceInfo | null>(null);
  const [members, setMembers] = useState<Member[] | null>(null);
  const [removed, setRemoved] = useState<Member[] | null>(null);
  const [positions, setPositions] = useState<Position[] | null>(null);
  const [billing, setBilling] = useState<BillingSummary | null>(null);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  useEffect(() => {
    api.get<Envelope<WorkspaceInfo>>('/workspace')
      .then((r) => setInfo(r.data.data ?? null))
      .catch(() => setInfo(null));
  }, []);

  const loadMembers = useCallback(() => {
    api.get<Envelope<Member[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  useEffect(() => {
    if ((tab === 'members' || tab === 'invite' || tab === 'permissions') && members === null) loadMembers();
    if (tab === 'removed' && removed === null) {
      api.get<Envelope<Member[]>>('/members/removed').then((r) => setRemoved(r.data.data ?? [])).catch(() => setRemoved([]));
    }
    if (tab === 'positions' && positions === null) {
      api.get<Envelope<Position[]>>('/workspace/positions').then((r) => setPositions(r.data.data ?? [])).catch(() => setPositions([]));
    }
    if (tab === 'billing' && billing === null) {
      api.get<Envelope<BillingSummary>>('/billing/summary').then((r) => setBilling(r.data.data ?? null)).catch(() => setBilling(null));
    }
  }, [tab, members, removed, positions, billing, loadMembers]);

  const TABS: Array<[Tab, string]> = [
    ['general', t('workspace.tab_general')],
    ['domain', t('workspace.tab_domain')],
    ['whitelabel', t('workspace.tab_whitelabel')],
    ['members', t('workspace.tab_members')],
    ['invite', t('workspace.tab_invite')],
    ['removed', t('workspace.tab_removed')],
    ['billing', t('workspace.tab_billing')],
    ['permissions', t('workspace.tab_permissions')],
    ['positions', t('workspace.tab_positions')],
  ];

  return (
    <>
      <div className="m-tabs anim-fade-up">
        {TABS.map(([k, label]) => (
          <button key={k} className={tab === k ? 'm-tab on' : 'm-tab'} onClick={() => setTab(k)}>
            {label}
          </button>
        ))}
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'general' ? (
          <GeneralTab info={info} isManager={isManager} flash={flash} onSaved={setInfo} />
        ) : null}
        {tab === 'domain' ? <DomainTab info={info} isManager={isManager} flash={flash} onSaved={setInfo} /> : null}
        {tab === 'whitelabel' ? <WhitelabelTab info={info} isManager={isManager} flash={flash} onSaved={setInfo} /> : null}
        {tab === 'members' ? <MembersTab members={members} reload={loadMembers} flash={flash} /> : null}
        {tab === 'invite' ? <InviteTab flash={flash} /> : null}
        {tab === 'removed' ? <RemovedTab removed={removed} onChanged={() => { setRemoved(null); setMembers(null); }} flash={flash} /> : null}
        {tab === 'billing' ? <BillingTab billing={billing} isOwner={isOwner} reload={() => setBilling(null)} flash={flash} /> : null}
        {tab === 'permissions' ? <PermissionsTab members={members} reload={loadMembers} flash={flash} /> : null}
        {tab === 'positions' ? <PositionsTab positions={positions} reload={() => setPositions(null)} flash={flash} /> : null}
      </div>

      <div style={{ height: 80 }} />

      {toast ? <div className="toast" style={{ bottom: 'calc(var(--m-bnav-h) + 18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </>
  );
}

/* ───────── General ───────── */

function GeneralTab({ info, isManager, flash, onSaved }: {
  info: WorkspaceInfo | null;
  isManager: boolean;
  flash: (t: string) => void;
  onSaved: (i: WorkspaceInfo) => void;
}) {
  const { user } = useAuth();
  const isOwner = user?.role === 'owner';
  const [name, setName] = useState('');
  const [members, setMembers] = useState<Member[]>([]);
  const [transferTo, setTransferTo] = useState<number | ''>('');
  const [subFrom, setSubFrom] = useState<number | ''>('');
  const [subTo, setSubTo] = useState<number | ''>('');
  const [subTasks, setSubTasks] = useState(true);
  const [subChats, setSubChats] = useState(true);
  const [subFiles, setSubFiles] = useState(false);
  const [busy, setBusy] = useState(false);

  useEffect(() => { setName(info?.display_name ?? ''); }, [info]);

  useEffect(() => {
    api.get<Envelope<Member[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', { display_name: name });
      if (r.data.data) onSaved(r.data.data);
      flash('ذخیره شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  async function transferOwnership(): Promise<void> {
    if (!transferTo) return;
    if (!window.confirm('مالکیتِ میزکار منتقل شود؟ این عمل برگشت‌ناپذیر است.')) return;
    try {
      await api.post('/workspace/transfer-ownership', { user_id: transferTo });
      flash('مالکیت منتقل شد. لطفاً صفحه را تازه کنید.');
    } catch (e) { flash(apiError(e)); }
  }

  async function substitute(): Promise<void> {
    if (!subFrom || !subTo) { flash('کاربرِ مبدأ و مقصد را انتخاب کنید.'); return; }
    try {
      await api.post('/workspace/substitution', {
        from_user_id: subFrom, to_user_id: subTo,
        scope_tasks: subTasks, scope_chats: subChats, scope_customer_files: subFiles,
      });
      flash('جابه‌جایی ثبت شد.');
    } catch (e) { flash(apiError(e)); }
  }

  const admins = members.filter((m) => m.role === 'admin');

  return (
    <>
      <div className="m-field">
        <label>نام میزکار</label>
        <input value={name} onChange={(e) => setName(e.target.value)} disabled={!isManager} />
      </div>
      {isManager ? (
        <div style={{ padding: 14 }}>
          <button className="m-btn primary block" onClick={() => void save()} disabled={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
          </button>
        </div>
      ) : null}

      {isOwner ? (
        <>
          <div className="m-section-h">انتقالِ مالکیت میزکار</div>
          <div className="m-field">
            <label>مالکِ جدید (باید از پیش مدیر باشد)</label>
            <select value={transferTo} onChange={(e) => setTransferTo(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب مدیر —</option>
              {admins.map((a) => <option key={a.id} value={a.id}>{a.full_name}</option>)}
            </select>
          </div>
          <div className="m-pad">
            <button className="m-btn block" style={{ borderColor: 'var(--warn)', color: 'var(--warn)' }}
              onClick={() => void transferOwnership()} disabled={!transferTo}>
              انتقالِ مالکیت
            </button>
          </div>
        </>
      ) : null}

      {isManager ? (
        <>
          <div className="m-section-h">جابه‌جایی کاربر (جانشینی)</div>
          <div className="m-field">
            <label>کاربر مبدأ</label>
            <select value={subFrom} onChange={(e) => setSubFrom(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب —</option>
              {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
            </select>
          </div>
          <div className="m-field">
            <label>کاربر مقصد</label>
            <select value={subTo} onChange={(e) => setSubTo(e.target.value ? Number(e.target.value) : '')}>
              <option value="">— انتخاب —</option>
              {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
            </select>
          </div>
          <div className="m-field">
            <label>حوزه‌های جابه‌جایی</label>
            <label style={{ display: 'flex', alignItems: 'center', gap: 8, padding: '6px 0' }}>
              <input type="checkbox" checked={subTasks} onChange={(e) => setSubTasks(e.target.checked)} />
              <span>وظایف و پروژه‌ها</span>
            </label>
            <label style={{ display: 'flex', alignItems: 'center', gap: 8, padding: '6px 0' }}>
              <input type="checkbox" checked={subChats} onChange={(e) => setSubChats(e.target.checked)} />
              <span>گروه‌های گفتگو</span>
            </label>
            <label style={{ display: 'flex', alignItems: 'center', gap: 8, padding: '6px 0' }}>
              <input type="checkbox" checked={subFiles} onChange={(e) => setSubFiles(e.target.checked)} />
              <span>پرونده‌های مشتری</span>
            </label>
          </div>
          <div className="m-pad">
            <button className="m-btn primary block" onClick={() => void substitute()}>
              ثبتِ جابه‌جایی
            </button>
          </div>
        </>
      ) : null}
    </>
  );
}

/* ───────── Domain ───────── */

function DomainTab({ info, isManager, flash, onSaved }: {
  info: WorkspaceInfo | null;
  isManager: boolean;
  flash: (t: string) => void;
  onSaved: (i: WorkspaceInfo) => void;
}) {
  const ext = (info?.settings ?? {}) as { domain?: { subdomain?: string; custom_domain?: string; custom_domain_status?: string } };
  const [subdomain, setSubdomain] = useState(ext.domain?.subdomain ?? '');
  const [customDomain, setCustomDomain] = useState(ext.domain?.custom_domain ?? '');
  const [busy, setBusy] = useState(false);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      const settings = { ...(info?.settings ?? {}), domain: { subdomain, custom_domain: customDomain, custom_domain_status: customDomain ? 'pending' : null } };
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', { settings });
      if (r.data.data) onSaved(r.data.data);
      flash('ذخیره شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-field">
        <label>زیردامنه</label>
        <input value={subdomain} onChange={(e) => setSubdomain(e.target.value)} disabled={!isManager} placeholder="tajrish" />
      </div>
      <div className="m-field">
        <label>دامنهٔ سفارشی</label>
        <input value={customDomain} onChange={(e) => setCustomDomain(e.target.value)} disabled={!isManager} placeholder="office.example.com" />
      </div>
      {ext.domain?.custom_domain_status ? (
        <div style={{ padding: 14 }}>
          <div className="anotice warn">وضعیتِ DNS: {ext.domain.custom_domain_status}</div>
        </div>
      ) : null}
      {isManager ? (
        <div style={{ padding: 14 }}>
          <button className="m-btn primary block" onClick={() => void save()} disabled={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیره'}
          </button>
        </div>
      ) : null}
    </>
  );
}

/* ───────── Whitelabel ───────── */

function WhitelabelTab({ info, isManager, flash, onSaved }: {
  info: WorkspaceInfo | null;
  isManager: boolean;
  flash: (t: string) => void;
  onSaved: (i: WorkspaceInfo) => void;
}) {
  const ext = (info?.settings ?? {}) as { whitelabel?: { app_name?: string; brand_color?: string; hide_powered_by?: boolean } };
  const [appName, setAppName] = useState(ext.whitelabel?.app_name ?? '');
  const [brandColor, setBrandColor] = useState(ext.whitelabel?.brand_color ?? '#2563eb');
  const [hidePowered, setHidePowered] = useState(ext.whitelabel?.hide_powered_by ?? false);
  const COLORS = ['#2563eb', '#16a34a', '#dc2626', '#7c3aed', '#ea580c'];
  const [busy, setBusy] = useState(false);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      const settings = { ...(info?.settings ?? {}), whitelabel: { app_name: appName || undefined, brand_color: brandColor, hide_powered_by: hidePowered } };
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', { settings });
      if (r.data.data) onSaved(r.data.data);
      flash('ذخیره شد.');
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-field">
        <label>نام نمایشی اپلیکیشن</label>
        <input value={appName} onChange={(e) => setAppName(e.target.value)} disabled={!isManager} />
      </div>
      <div className="m-section-h">رنگ برند</div>
      <div style={{ display: 'flex', gap: 10, padding: '0 14px 14px' }}>
        {COLORS.map((c) => (
          <button key={c} type="button" onClick={() => isManager && setBrandColor(c)}
            style={{ width: 38, height: 38, borderRadius: '50%', background: c, border: 'none', cursor: 'pointer', outline: brandColor === c ? '2px solid var(--ink)' : 'none', outlineOffset: 2 }} />
        ))}
      </div>
      <div className="m-list">
        <div className="m-row" onClick={() => isManager && setHidePowered(!hidePowered)}>
          <div className="mr-x">
            <div className="mr-t">حذف نشانِ «قدرت‌گرفته از»</div>
            <div className="mr-s">نسخهٔ پیشرفته</div>
          </div>
          <ToggleBtn on={hidePowered} disabled={!isManager} />
        </div>
      </div>
      {isManager ? (
        <div style={{ padding: 14 }}>
          <button className="m-btn primary block" onClick={() => void save()} disabled={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیره'}
          </button>
        </div>
      ) : null}
    </>
  );
}

/* ───────── Members ───────── */

function MembersTab({ members, reload, flash }: {
  members: Member[] | null;
  reload: () => void;
  flash: (t: string) => void;
}) {
  async function changeRole(m: Member, role: string): Promise<void> {
    try { await api.put(`/members/${m.id}/role`, { role }); reload(); flash('نقش تغییر کرد.'); }
    catch (e) { flash(apiError(e)); }
  }
  async function remove(m: Member): Promise<void> {
    if (!window.confirm(`«${m.full_name}» حذف شود؟`)) return;
    try { await api.delete(`/members/${m.id}`); reload(); flash('حذف شد.'); }
    catch (e) { flash(apiError(e)); }
  }

  if (members === null) return <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>;

  return (
    <div className="m-list anim-stagger">
      {members.map((m) => (
        <div className="m-row" key={m.id}>
          <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(m.full_name)}</span>
          <div className="mr-x">
            <div className="mr-t">{m.full_name}</div>
            <div className="mr-s">{m.mobile} · {m.position?.title ?? 'بدون سمت'}</div>
          </div>
          {m.role === 'owner' ? (
            <span className="m-chip" style={{ pointerEvents: 'none' }}>مالک</span>
          ) : (
            <>
              <select
                value={m.role}
                onChange={(e) => void changeRole(m, e.target.value)}
                style={{ fontSize: 11, padding: '4px 6px', border: '1px solid var(--rule)', background: 'var(--paper)' }}
              >
                <option value="member">عضو</option>
                <option value="admin">مدیر</option>
              </select>
              <button className="m-icon-btn" onClick={() => void remove(m)} style={{ color: 'var(--warn)' }}>
                <Icon name="trash" size={13} />
              </button>
            </>
          )}
        </div>
      ))}
    </div>
  );
}

/* ───────── Invite ───────── */

function InviteTab({ flash }: { flash: (t: string) => void }) {
  const [type, setType] = useState<'member' | 'guest'>('member');
  const [mobile, setMobile] = useState('');
  const [busy, setBusy] = useState(false);
  const [link, setLink] = useState('');

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setBusy(true);
    setLink('');
    try {
      const r = await api.post<Envelope<{ token: string }>>('/members/invite', { mobile, type });
      if (r.data.data?.token) setLink(`${window.location.origin}/invitations/${r.data.data.token}`);
      setMobile('');
      flash('دعوت‌نامه ساخته شد.');
    } catch (err) { flash(apiError(err)); }
    finally { setBusy(false); }
  }

  return (
    <form onSubmit={submit}>
      <div className="m-section-h">نوع کاربر</div>
      <div style={{ display: 'flex', gap: 8, padding: '0 14px 14px' }}>
        <button type="button" className={type === 'member' ? 'm-chip on' : 'm-chip'} onClick={() => setType('member')}>کاربر عادی</button>
        <button type="button" className={type === 'guest' ? 'm-chip on' : 'm-chip'} onClick={() => setType('guest')}>کاربر مهمان</button>
      </div>
      <div className="m-field">
        <label>شمارهٔ موبایل</label>
        <input value={mobile} onChange={(e) => setMobile(e.target.value)} placeholder="۰۹..." inputMode="tel" />
      </div>
      <div style={{ padding: 14 }}>
        <button type="submit" className="m-btn primary block" disabled={busy || !mobile.trim()}>
          {busy ? 'در حال ارسال…' : 'ارسالِ دعوت'}
        </button>
      </div>
      {link ? (
        <div className="m-pad">
          <div className="anotice ok" style={{ fontSize: 11 }}>لینکِ دعوت: <b style={{ wordBreak: 'break-all' }}>{link}</b></div>
        </div>
      ) : null}
    </form>
  );
}

/* ───────── Removed ───────── */

function RemovedTab({ removed, onChanged, flash }: {
  removed: Member[] | null;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  async function restore(m: Member): Promise<void> {
    try { await api.post(`/members/${m.id}/restore`); onChanged(); flash('بازیابی شد.'); }
    catch (e) { flash(apiError(e)); }
  }

  if (removed === null) return <div style={{ padding: 14 }}><SkeletonRows count={3} height={56} /></div>;
  if (removed.length === 0) return <div className="m-empty">عضو حذف‌شده‌ای نیست.</div>;

  return (
    <div className="m-list anim-stagger">
      {removed.map((m) => (
        <div className="m-row" key={m.id}>
          <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(m.full_name)}</span>
          <div className="mr-x"><div className="mr-t">{m.full_name}</div><div className="mr-s">{m.mobile}</div></div>
          <button className="m-btn sm" onClick={() => void restore(m)}>بازیابی</button>
        </div>
      ))}
    </div>
  );
}

/* ───────── Billing ───────── */

function BillingTab({ billing, isOwner, reload, flash }: {
  billing: BillingSummary | null;
  isOwner: boolean;
  reload: () => void;
  flash: (t: string) => void;
}) {
  const [busy, setBusy] = useState(false);

  async function upgrade(slug: string): Promise<void> {
    if (!isOwner) { flash('فقط مالک می‌تواند پلن را تغییر دهد.'); return; }
    setBusy(true);
    try {
      await api.post('/billing/upgrade-request', { plan_slug: slug });
      flash('فاکتور صادر شد.');
      reload();
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  if (billing === null) return <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>;

  const u = billing.usage;
  const userPct = u.user_limit > 0 ? Math.min(100, Math.round((u.user_count / u.user_limit) * 100)) : 0;
  const stPct = u.storage_quota_bytes > 0 ? Math.min(100, Math.round((u.storage_used_bytes / u.storage_quota_bytes) * 100)) : 0;

  return (
    <>
      <div className="m-pad anim-fade-up">
        <div style={{ background: 'var(--accent-soft)', border: '1px solid color-mix(in oklch, var(--accent), transparent 72%)', padding: 14 }}>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--accent-ink)', textTransform: 'uppercase' }}>پلنِ فعلی</div>
          <div style={{ fontSize: 18, fontWeight: 600, marginTop: 5 }}>{billing.plan?.name ?? '—'}</div>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 6 }}>
            {billing.subscription?.expires_at ? `تمدید تا ${billing.subscription.expires_at.slice(0, 10)}` : ''}
          </div>
        </div>
      </div>

      <div className="m-section-h">مصرفِ کاربر</div>
      <UsageBar pct={userPct} label={`${faNum(u.user_count)} از ${faNum(u.user_limit)}`} />

      <div className="m-section-h">فضای ذخیره‌سازی</div>
      <UsageBar pct={stPct} label={`${formatBytes(u.storage_used_bytes)} از ${formatBytes(u.storage_quota_bytes)}`} />

      {billing.available_plans.length > 0 ? (
        <>
          <div className="m-section-h">پلن‌های قابلِ ارتقا</div>
          <div className="m-pad" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
            {billing.available_plans.map((p) => (
              <div key={p.id} className="anim-fade-up" style={{
                background: 'var(--paper)',
                border: '1px solid',
                borderColor: p.is_current ? 'var(--ink)' : 'var(--rule)',
                borderWidth: p.is_current ? 2 : 1,
                padding: 13,
              }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline' }}>
                  <div style={{ fontSize: 15, fontWeight: 600 }}>{p.name}</div>
                  <div style={{ fontFamily: 'var(--mono)', fontSize: 14, fontWeight: 600 }}>
                    {formatPrice(p.price, p.currency)}
                  </div>
                </div>
                <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginTop: 4 }}>
                  {faNum(p.user_limit ?? 0)} کاربر · {formatBytes(p.storage_quota_bytes ?? 0)} · {p.billing_cycle === 'yearly' ? 'سالانه' : 'ماهانه'}
                </div>
                <button className={p.is_current ? 'm-btn block' : 'm-btn primary block'}
                  style={{ marginTop: 10, opacity: p.is_current ? 0.5 : 1 }}
                  disabled={p.is_current || busy || !isOwner}
                  onClick={() => void upgrade(p.slug)}>
                  {p.is_current ? 'پلنِ فعلیِ شماست' : 'ارتقا'}
                </button>
              </div>
            ))}
          </div>
        </>
      ) : null}
    </>
  );
}

function UsageBar({ pct, label }: { pct: number; label: string }) {
  return (
    <div className="m-pad">
      <div style={{ fontSize: 12, color: 'var(--ink-2)', marginBottom: 6 }}>{label}</div>
      <div style={{ height: 8, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
        <div style={{
          position: 'absolute', inset: 0, insetInlineEnd: 'auto',
          width: `${pct}%`,
          background: pct > 80 ? 'var(--warn)' : 'var(--accent)',
          transition: 'width 600ms ease',
        }} />
      </div>
    </div>
  );
}

/* ───────── Permissions ───────── */

function PermissionsTab({ members, reload, flash }: {
  members: Member[] | null;
  reload: () => void;
  flash: (t: string) => void;
}) {
  const [selected, setSelected] = useState<number | null>(null);

  async function toggle(m: Member, key: string, has: boolean): Promise<void> {
    try {
      if (has) await api.delete(`/members/${m.id}/permissions`, { data: { permission_key: key } });
      else await api.post(`/members/${m.id}/permissions`, { permission_key: key });
      reload();
      flash(has ? 'مجوز سلب شد.' : 'مجوز اعطا شد.');
    } catch (e) { flash(apiError(e)); }
  }

  if (members === null) return <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>;
  const member = members.find((m) => m.id === selected) ?? null;

  return (
    <>
      <div className="m-field">
        <label>عضو</label>
        <select value={selected ?? ''} onChange={(e) => setSelected(e.target.value ? Number(e.target.value) : null)}>
          <option value="">— انتخاب —</option>
          {members.map((m) => <option key={m.id} value={m.id}>{m.full_name} — {ROLE_LABEL[m.role] ?? m.role}</option>)}
        </select>
      </div>
      {member ? (
        <div className="m-list">
          {PERMISSIONS.map((p) => {
            const has = (member.permission_keys ?? []).includes(p.key);
            return (
              <div className="m-row" key={p.key} onClick={() => void toggle(member, p.key, has)}>
                <div className="mr-x">
                  <div className="mr-t">{p.label}</div>
                  <div className="mr-s" style={{ fontFamily: 'var(--mono)' }}>{p.key}</div>
                </div>
                <ToggleBtn on={has} />
              </div>
            );
          })}
        </div>
      ) : null}
    </>
  );
}

/* ───────── Positions ───────── */

function PositionsTab({ positions, reload, flash }: {
  positions: Position[] | null;
  reload: () => void;
  flash: (t: string) => void;
}) {
  const [title, setTitle] = useState('');

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim()) return;
    try {
      await api.post('/positions', { title });
      setTitle('');
      reload();
      flash('سمت ساخته شد.');
    } catch (err) { flash(apiError(err)); }
  }
  async function remove(p: Position): Promise<void> {
    if (!window.confirm(`سمتِ «${p.title}» حذف شود؟`)) return;
    try { await api.delete(`/positions/${p.id}`); reload(); flash('حذف شد.'); }
    catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <form onSubmit={add}>
        <div className="m-field">
          <label>سمتِ تازه</label>
          <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="مثلاً: کارشناس پشتیبانی" />
        </div>
        <div style={{ padding: 14 }}>
          <button type="submit" className="m-btn primary block" disabled={!title.trim()}>افزودن</button>
        </div>
      </form>
      {positions === null ? <SkeletonRows count={3} height={48} /> : positions.length === 0 ? (
        <div className="m-empty" style={{ padding: 20 }}>سمتی تعریف نشده.</div>
      ) : (
        <div className="m-list anim-stagger">
          {positions.map((p) => (
            <div className="m-row" key={p.id}>
              <div className="mr-x"><div className="mr-t">{p.title}</div></div>
              <button className="m-icon-btn" onClick={() => void remove(p)} style={{ color: 'var(--warn)' }}>
                <Icon name="trash" size={13} />
              </button>
            </div>
          ))}
        </div>
      )}
    </>
  );
}

function ToggleBtn({ on, disabled }: { on: boolean; disabled?: boolean }) {
  return (
    <span style={{
      width: 42, height: 24, borderRadius: 12, background: on ? 'var(--ok)' : 'var(--rule-strong)',
      position: 'relative', flex: '0 0 auto', opacity: disabled ? 0.5 : 1,
    }}>
      <span style={{
        position: 'absolute', width: 18, height: 18, background: '#fff',
        borderRadius: '50%', top: 3, [on ? 'left' : 'right' as 'left']: 3,
        transition: 'all 180ms',
      } as React.CSSProperties} />
    </span>
  );
}
