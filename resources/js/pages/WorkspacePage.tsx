import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { SkeletonRows } from '@/components/Skeleton';
import { Icon } from '@/components/Icon';
import { faNum, initials } from '@/lib/format';
import '@css/pages/workspace.css';

type Tab = 'general' | 'domain' | 'whitelabel' | 'members' | 'invite' | 'removed' | 'billing' | 'permissions' | 'positions';

interface WhitelabelSettings {
  app_name?: string;
  logo_url?: string;
  favicon_url?: string;
  brand_color?: string;
  login_background?: string;
  email_sender?: string;
  hide_powered_by?: boolean;
}
interface DomainSettings {
  subdomain?: string;
  custom_domain?: string;
  custom_domain_status?: 'pending' | 'verified' | 'failed';
}
interface BillingSettings {
  plan?: 'free' | 'pro';
  plan_renews_at?: string | null;
  storage_used_gb?: number;
  storage_limit_gb?: number;
}
interface ExtSettings {
  whitelabel?: WhitelabelSettings;
  domain?: DomainSettings;
  billing?: BillingSettings;
}

interface Member {
  id: number;
  full_name: string;
  mobile: string;
  role: string;
  status: string;
  position: { id: number; title: string } | null;
  permission_keys?: string[];
}
interface Position {
  id: number;
  title: string;
}
interface WorkspaceInfo {
  display_name: string | null;
  default_background: string | null;
  settings: Record<string, unknown> | null;
  owner_id: number | null;
}

const BACKGROUNDS = ['bg-1', 'bg-2', 'bg-3', 'bg-4', 'bg-5'];
const BG_STYLE: Record<string, string> = {
  'bg-1': 'linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))',
  'bg-2': 'linear-gradient(135deg,oklch(0.88 0.05 150),oklch(0.82 0.06 170))',
  'bg-3': 'linear-gradient(135deg,oklch(0.90 0.05 95),oklch(0.84 0.06 70))',
  'bg-4': 'linear-gradient(135deg,oklch(0.88 0.05 20),oklch(0.82 0.06 350))',
  'bg-5': 'linear-gradient(135deg,oklch(0.87 0.05 300),oklch(0.81 0.06 320))',
};
const PERMISSIONS = [
  { key: 'chat_advanced', label: 'امکانات پیشرفتهٔ گفتگو' },
  { key: 'create_channel', label: 'ساخت کانال' },
  { key: 'crm', label: 'پروندهٔ مشتریان (CRM)' },
  { key: 'monitoring', label: 'مانیتورینگ تیم' },
  { key: 'secretariat', label: 'دبیرخانه' },
  { key: 'sales_opportunity', label: 'ثبت فرصت فروش' },
  { key: 'financial_doc', label: 'ثبت سند مالی' },
];
const ROLE_LABEL: Record<string, string> = {
  owner: 'مالک', admin: 'مدیر', member: 'عضو', guest: 'مهمان',
};

export function WorkspacePage() {
  const { user } = useAuth();
  const isManager = user?.role === 'owner' || user?.role === 'admin';
  const isOwner = user?.role === 'owner';
  const [tab, setTab] = useState<Tab>('general');
  const [toast, setToast] = useState<{ text: string; warn?: boolean } | null>(null);

  const [info, setInfo] = useState<WorkspaceInfo | null>(null);
  const [members, setMembers] = useState<Member[] | null>(null);
  const [removed, setRemoved] = useState<Member[] | null>(null);
  const [positions, setPositions] = useState<Position[] | null>(null);

  function flash(text: string, warn = false): void {
    setToast({ text, warn });
    window.setTimeout(() => setToast(null), 3200);
  }

  useEffect(() => {
    api.get<Envelope<WorkspaceInfo>>('/workspace')
      .then((r) => setInfo(r.data.data ?? null))
      .catch(() => setInfo(null));
  }, []);

  function loadMembers(): void {
    api.get<Envelope<Member[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch((e) => flash(apiError(e), true));
  }
  function loadPositions(): void {
    api.get<Envelope<Position[]>>('/workspace/positions')
      .then((r) => setPositions(r.data.data ?? []))
      .catch(() => setPositions([]));
  }

  useEffect(() => {
    if ((tab === 'members' || tab === 'permissions') && members === null) loadMembers();
    if (tab === 'removed' && removed === null) {
      api.get<Envelope<Member[]>>('/members/removed')
        .then((r) => setRemoved(r.data.data ?? []))
        .catch(() => setRemoved([]));
    }
    if ((tab === 'positions' || tab === 'general') && positions === null) loadPositions();
  }, [tab, members, removed, positions]);

  return (
    <div className="pg">
      <div className="pg-head">
        <h1>تنظیمات میزکار</h1>
        <div className="sub">{info?.display_name ?? 'میزکار'} · فقط مالک و مدیران دسترسی دارند</div>
      </div>

      <div className="tabs">
        {([
          ['general', 'عمومی'],
          ['domain', 'دامنه'],
          ['whitelabel', 'سفیدبرچسب'],
          ['members', 'اعضا'],
          ['invite', 'دعوت عضو'],
          ['removed', 'حذف‌شده‌ها'],
          ['billing', 'مالی'],
          ['permissions', 'مجوزها'],
          ['positions', 'سمت‌ها'],
        ] as Array<[Tab, string]>).map(([key, label]) => (
          <button key={key} className={tab === key ? 'tab on' : 'tab'} onClick={() => setTab(key)}>
            {label}
          </button>
        ))}
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'general' ? (
          <GeneralTab info={info} members={members ?? []} isOwner={isOwner} isManager={isManager}
            onLoadMembers={loadMembers} onSaved={(i) => setInfo(i)} flash={flash} />
        ) : null}
        {tab === 'domain' ? (
          <DomainTab info={info} isManager={isManager} onSaved={(i) => setInfo(i)} flash={flash} />
        ) : null}
        {tab === 'whitelabel' ? (
          <WhitelabelTab info={info} isManager={isManager} onSaved={(i) => setInfo(i)} flash={flash} />
        ) : null}
        {tab === 'members' ? (
          <MembersTab members={members} reload={loadMembers} flash={flash} />
        ) : null}
        {tab === 'invite' ? <InviteTab flash={flash} /> : null}
        {tab === 'removed' ? (
          <RemovedTab removed={removed} onRestored={() => { setRemoved(null); setMembers(null); }} flash={flash} />
        ) : null}
        {tab === 'billing' ? (
          <BillingTab info={info} isOwner={isOwner} flash={flash} />
        ) : null}
        {tab === 'permissions' ? (
          <PermissionsTab members={members} reload={loadMembers} flash={flash} />
        ) : null}
        {tab === 'positions' ? (
          <PositionsTab positions={positions} reload={loadPositions} flash={flash} />
        ) : null}
      </div>

      {toast ? <div className={toast.warn ? 'toast warn' : 'toast'}>{toast.text}</div> : null}
    </div>
  );
}

type Flash = (text: string, warn?: boolean) => void;

function GeneralTab({ info, members, isOwner, isManager, onLoadMembers, onSaved, flash }: {
  info: WorkspaceInfo | null;
  members: Member[];
  isOwner: boolean;
  isManager: boolean;
  onLoadMembers: () => void;
  onSaved: (i: WorkspaceInfo) => void;
  flash: Flash;
}) {
  const [name, setName] = useState('');
  const [bg, setBg] = useState('');
  const [busy, setBusy] = useState(false);
  const [transferTo, setTransferTo] = useState('');
  const [subFrom, setSubFrom] = useState('');
  const [subTo, setSubTo] = useState('');
  const [subTasks, setSubTasks] = useState(true);
  const [subChats, setSubChats] = useState(true);
  const [subFiles, setSubFiles] = useState(false);

  useEffect(() => {
    if (!info) return;
    setName(info.display_name ?? '');
    setBg(info.default_background ?? '');
  }, [info]);

  useEffect(() => { onLoadMembers(); }, [onLoadMembers]);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', {
        display_name: name,
        default_background: bg || null,
      });
      if (r.data.data) onSaved(r.data.data);
      flash('تنظیمات میزکار ذخیره شد.');
    } catch (e) {
      flash(apiError(e), true);
    } finally {
      setBusy(false);
    }
  }

  async function transfer(): Promise<void> {
    if (!transferTo) return;
    try {
      await api.post('/workspace/transfer-ownership', { user_id: Number(transferTo) });
      flash('مالکیت میزکار منتقل شد. صفحه را تازه کنید.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  async function substitute(): Promise<void> {
    if (!subFrom || !subTo) {
      flash('کاربر مبدأ و مقصد را انتخاب کنید.', true);
      return;
    }
    try {
      await api.post('/workspace/substitution', {
        from_user_id: Number(subFrom),
        to_user_id: Number(subTo),
        scope_tasks: subTasks,
        scope_chats: subChats,
        scope_customer_files: subFiles,
      });
      flash('جابه‌جایی کاربر ثبت شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  const admins = members.filter((m) => m.role === 'admin');

  return (
    <>
      <div className="scard">
        <h3>اطلاعات کلی</h3>
        <div className="sc-in">
          <div className="fld">
            <label>نام تیم / شرکت (میزکار)</label>
            <input type="text" value={name} onChange={(e) => setName(e.target.value)} disabled={!isManager} />
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>پس‌زمینهٔ پیش‌فرض میزکار</label>
            <div className="swrow">
              {BACKGROUNDS.map((k) => (
                <button key={k} className={bg === k ? 'swatch on' : 'swatch'}
                  style={{ background: BG_STYLE[k] }} onClick={() => setBg(k)} disabled={!isManager} />
              ))}
            </div>
          </div>
        </div>
      </div>

      <div className="scard">
        <h3>طرحِ فعلی و فضای ذخیره‌سازی</h3>
        <div className="sc-in">
          <PlanCard info={info} />
          <StorageBar info={info} />
        </div>
      </div>

      {isOwner ? (
        <div className="scard">
          <h3>انتقال مالکیت میزکار</h3>
          <div className="sc-in">
            <div className="fld" style={{ marginBottom: 0 }}>
              <label>مالک جدید — باید از پیش مدیر باشد</label>
              <div className="rowedit">
                <select className="wsel" value={transferTo} onChange={(e) => setTransferTo(e.target.value)}>
                  <option value="">انتخاب مدیر…</option>
                  {admins.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
                </select>
                <button className="btn" onClick={() => void transfer()} disabled={!transferTo}>انتقال مالکیت</button>
              </div>
            </div>
          </div>
        </div>
      ) : null}

      {isManager ? (
        <div className="scard">
          <h3>جابه‌جایی کاربر (جانشینی)</h3>
          <div className="sc-in">
            <div className="fld fld-grid">
              <div>
                <label>کاربر مبدأ</label>
                <select className="wsel" value={subFrom} onChange={(e) => setSubFrom(e.target.value)}>
                  <option value="">انتخاب…</option>
                  {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
                </select>
              </div>
              <div>
                <label>کاربر مقصد</label>
                <select className="wsel" value={subTo} onChange={(e) => setSubTo(e.target.value)}>
                  <option value="">انتخاب…</option>
                  {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
                </select>
              </div>
            </div>
            <div className="fld" style={{ marginBottom: 0 }}>
              <label>حوزه‌های جابه‌جایی</label>
              <label className="ckline"><input type="checkbox" checked={subTasks} onChange={(e) => setSubTasks(e.target.checked)} /> وظایف و پروژه‌ها</label>
              <label className="ckline"><input type="checkbox" checked={subChats} onChange={(e) => setSubChats(e.target.checked)} /> گروه‌های گفتگو</label>
              <label className="ckline"><input type="checkbox" checked={subFiles} onChange={(e) => setSubFiles(e.target.checked)} /> پرونده‌های مشتری</label>
              <button className="btn" style={{ marginTop: 10 }} onClick={() => void substitute()}>ثبت جابه‌جایی</button>
            </div>
          </div>
        </div>
      ) : null}

      {isManager ? (
        <div className="pg-foot">
          <button className="btn primary" onClick={() => void save()} disabled={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
          </button>
        </div>
      ) : null}
    </>
  );
}

function MembersTab({ members, reload, flash }: { members: Member[] | null; reload: () => void; flash: Flash }) {
  async function changeRole(m: Member, role: string): Promise<void> {
    try {
      await api.put(`/members/${m.id}/role`, { role });
      reload();
      flash('نقش عضو تغییر کرد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }
  async function remove(m: Member): Promise<void> {
    try {
      await api.delete(`/members/${m.id}`);
      reload();
      flash('عضو حذف شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }
  if (members === null) return <SkeletonRows count={5} height={48} />;
  return (
    <div className="scard">
      <h3>اعضای میزکار <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', fontWeight: 400 }}>{faNum(members.length)} عضو</span></h3>
      {members.map((m) => (
        <div className="mrow" key={m.id}>
          <span className="mav">{initials(m.full_name)}</span>
          <div className="mx">
            <div className="mn">{m.full_name}</div>
            <div className="mm">{m.mobile} · {m.position?.title ?? 'بدون سمت'}</div>
          </div>
          {m.role === 'owner' ? (
            <span className="mrole">مالک میزکار</span>
          ) : (
            <>
              <div className="rseg">
                <button className={m.role === 'member' ? 'on' : ''} onClick={() => void changeRole(m, 'member')}>عضو</button>
                <button className={m.role === 'admin' ? 'on' : ''} onClick={() => void changeRole(m, 'admin')}>مدیر</button>
              </div>
              <button className="mrm" onClick={() => void remove(m)}>حذف</button>
            </>
          )}
        </div>
      ))}
    </div>
  );
}

function InviteTab({ flash }: { flash: Flash }) {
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
      const token = r.data.data?.token;
      if (token) setLink(`${window.location.origin}/invitations/${token}`);
      setMobile('');
      flash('دعوت‌نامه ساخته شد.');
    } catch (err) {
      flash(apiError(err), true);
    } finally {
      setBusy(false);
    }
  }

  return (
    <form className="scard" onSubmit={submit}>
      <h3>دعوت عضو جدید</h3>
      <div className="sc-in">
        <div className="fld">
          <label>نوع کاربر</label>
          <div className="rseg" style={{ display: 'inline-flex' }}>
            <button type="button" className={type === 'member' ? 'on' : ''} onClick={() => setType('member')}>کاربر عادی</button>
            <button type="button" className={type === 'guest' ? 'on' : ''} onClick={() => setType('guest')}>کاربر مهمان</button>
          </div>
        </div>
        <div className="fld" style={{ marginBottom: 0 }}>
          <label>شمارهٔ موبایل</label>
          <div className="rowedit">
            <input type="text" value={mobile} onChange={(e) => setMobile(e.target.value)} placeholder="۰۹…" />
            <button type="submit" className="btn primary" disabled={busy} aria-busy={busy}>{busy ? '…' : 'ارسال دعوت'}</button>
          </div>
          <div className="hint">لینک دعوت با پیامک ارسال می‌شود.</div>
          {link ? <div className="anotice ok" style={{ marginTop: 10 }}>لینک دعوت: <b>{link}</b></div> : null}
        </div>
      </div>
    </form>
  );
}

function RemovedTab({ removed, onRestored, flash }: {
  removed: Member[] | null; onRestored: () => void; flash: Flash;
}) {
  async function restore(m: Member): Promise<void> {
    try {
      await api.post(`/members/${m.id}/restore`);
      onRestored();
      flash('عضو بازیابی شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }
  if (removed === null) return <SkeletonRows count={4} height={48} />;
  return (
    <div className="scard">
      <h3>اعضای حذف‌شده <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', fontWeight: 400 }}>مستندات آنان حفظ شده است</span></h3>
      {removed.length === 0 ? (
        <div className="dcard-empty">عضو حذف‌شده‌ای وجود ندارد.</div>
      ) : (
        removed.map((m) => (
          <div className="mrow" key={m.id}>
            <span className="mav">{initials(m.full_name)}</span>
            <div className="mx">
              <div className="mn">{m.full_name}</div>
              <div className="mm">{m.mobile}</div>
            </div>
            <button className="btn" onClick={() => void restore(m)}>بازگرداندن</button>
          </div>
        ))
      )}
    </div>
  );
}

function PermissionsTab({ members, reload, flash }: {
  members: Member[] | null; reload: () => void; flash: Flash;
}) {
  const [selected, setSelected] = useState<number | null>(null);

  async function toggle(m: Member, key: string, has: boolean): Promise<void> {
    try {
      if (has) {
        await api.delete(`/members/${m.id}/permissions`, { data: { permission_key: key } });
      } else {
        await api.post(`/members/${m.id}/permissions`, { permission_key: key });
      }
      reload();
      flash(has ? 'مجوز سلب شد.' : 'مجوز اعطا شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  if (members === null) return <SkeletonRows count={5} height={48} />;
  const member = members.find((m) => m.id === selected) ?? null;

  return (
    <div className="scard">
      <h3>مجوزهای ریز اعضا</h3>
      <div className="sc-in">
        <div className="fld" style={{ marginBottom: member ? 14 : 0 }}>
          <label>انتخاب عضو</label>
          <select className="wsel" value={selected ?? ''} onChange={(e) => setSelected(e.target.value ? Number(e.target.value) : null)}>
            <option value="">یک عضو را انتخاب کنید…</option>
            {members.map((m) => <option key={m.id} value={m.id}>{m.full_name} — {ROLE_LABEL[m.role] ?? m.role}</option>)}
          </select>
        </div>
      </div>
      {member ? PERMISSIONS.map((p) => {
        const has = (member.permission_keys ?? []).includes(p.key);
        return (
          <div className="set-row" key={p.key}>
            <div className="sx"><b>{p.label}</b><span>{p.key}</span></div>
            <button className={has ? 'tgl on' : 'tgl'} onClick={() => void toggle(member, p.key, has)} />
          </div>
        );
      }) : null}
    </div>
  );
}

function PositionsTab({ positions, reload, flash }: {
  positions: Position[] | null; reload: () => void; flash: Flash;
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
    } catch (err) {
      flash(apiError(err), true);
    }
  }
  async function remove(p: Position): Promise<void> {
    try {
      await api.delete(`/positions/${p.id}`);
      reload();
      flash('سمت حذف شد.');
    } catch (e) {
      flash(apiError(e), true);
    }
  }

  return (
    <div className="scard">
      <h3>سمت‌های سازمانی</h3>
      <form className="sc-in" onSubmit={add}>
        <div className="fld" style={{ marginBottom: 0 }}>
          <label>سمت جدید</label>
          <div className="rowedit">
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="مثلاً: کارشناس پشتیبانی" />
            <button type="submit" className="btn primary">افزودن</button>
          </div>
        </div>
      </form>
      {positions === null ? (
        <SkeletonRows count={4} height={48} />
      ) : positions.length === 0 ? (
        <div className="dcard-empty">سمتی تعریف نشده است.</div>
      ) : (
        positions.map((p) => (
          <div className="set-row" key={p.id}>
            <div className="sx"><b>{p.title}</b></div>
            <button className="mrm" onClick={() => void remove(p)}>حذف</button>
          </div>
        ))
      )}
    </div>
  );
}

/* ───────────────── طرح و فضای ذخیره‌سازی ───────────────── */

function extSettings(info: WorkspaceInfo | null): ExtSettings {
  return (info?.settings ?? {}) as ExtSettings;
}

function PlanCard({ info }: { info: WorkspaceInfo | null }) {
  const billing = extSettings(info).billing ?? {};
  const planName = billing.plan === 'pro' ? 'طرح پیشرفته' : 'طرح پایه';
  const planMeta = billing.plan_renews_at
    ? `تمدید در ${billing.plan_renews_at}`
    : 'بدون تمدید — نسخهٔ رایگان';
  return (
    <div className="plan-card">
      <span className="pc-ic"><Icon name="star" size={18} /></span>
      <div className="pc-x">
        <div className="pc-nm">{planName}</div>
        <div className="pc-m">{planMeta}</div>
      </div>
      <span className="pc-tag">فعال</span>
    </div>
  );
}

function StorageBar({ info }: { info: WorkspaceInfo | null }) {
  const billing = extSettings(info).billing ?? {};
  const used = billing.storage_used_gb ?? 0;
  const limit = billing.storage_limit_gb ?? (billing.plan === 'pro' ? 50 : 5);
  const pct = Math.min(100, Math.round((used / limit) * 100));
  return (
    <div className="storage">
      <label>فضای ذخیره‌سازی</label>
      <div className="st-bar"><i style={{ width: `${pct}%` }} /></div>
      <div className="st-x">
        <span>{faNum(used)} گیگابایت مصرف‌شده</span>
        <span>از {faNum(limit)} گیگابایت</span>
      </div>
    </div>
  );
}

/* ───────────────── دامنه ───────────────── */

function DomainTab({ info, isManager, onSaved, flash }: {
  info: WorkspaceInfo | null;
  isManager: boolean;
  onSaved: (i: WorkspaceInfo) => void;
  flash: Flash;
}) {
  const initial = extSettings(info).domain ?? {};
  const [subdomain, setSubdomain] = useState(initial.subdomain ?? '');
  const [customDomain, setCustomDomain] = useState(initial.custom_domain ?? '');
  const [busy, setBusy] = useState(false);
  const status = initial.custom_domain_status ?? (customDomain ? 'pending' : null);

  async function save(payload: Partial<DomainSettings>): Promise<void> {
    setBusy(true);
    try {
      const newDomain = { ...initial, ...payload };
      const settings = { ...extSettings(info), domain: newDomain };
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', { settings });
      if (r.data.data) onSaved(r.data.data);
      flash('تنظیماتِ دامنه ذخیره شد.');
    } catch (e) {
      flash(apiError(e), true);
    } finally {
      setBusy(false);
    }
  }

  const host = window.location.host;

  return (
    <>
      <div className="scard anim-fade-up">
        <h3>زیردامنهٔ پلتفرم</h3>
        <div className="sc-in">
          <div className="fld">
            <label>نشانی میزکار</label>
            <div className="dom-row">
              <input
                value={subdomain}
                onChange={(e) => setSubdomain(e.target.value)}
                placeholder="tajrish"
                disabled={!isManager}
              />
              <span className="dom-suffix">.{host.replace(/^[^.]+\./, '') || 'mizito.ir'}</span>
            </div>
            <div className="hint">میزکار شما از این نشانی در دسترس است؛ تغییر نشانی پیوندهای قبلی را غیرفعال می‌کند.</div>
          </div>
          <div className="dom-status ok">
            <Icon name="check" size={12} /> فعال و امن — گواهی HTTPS صادر شده
          </div>
          {isManager ? (
            <div className="pg-foot" style={{ marginTop: 14 }}>
              <button className="btn primary anim-press" disabled={busy || !subdomain}
                onClick={() => void save({ subdomain })}>
                ذخیرهٔ زیردامنه
              </button>
            </div>
          ) : null}
        </div>
      </div>

      <div className="scard anim-fade-up">
        <h3>دامنهٔ سفارشی</h3>
        <div className="sc-in">
          <div className="dom-intro">
            دامنهٔ متعلق به سازمان خود را به میزکار وصل کنید. پس از ثبت دامنه، رکوردهای DNS زیر را در پنل مدیریت دامنه تنظیم کنید
            تا مالکیت تأیید و گواهی امن صادر شود.
          </div>
          <div className="fld">
            <label>دامنهٔ سفارشی</label>
            <div className="row-edit">
              <input
                type="text"
                value={customDomain}
                onChange={(e) => setCustomDomain(e.target.value)}
                placeholder="office.example.com"
                disabled={!isManager}
              />
              <button className="btn anim-press" disabled={busy || !customDomain}
                onClick={() => void save({ custom_domain: customDomain, custom_domain_status: 'pending' })}>
                <Icon name="check" size={12} /> ثبت دامنه
              </button>
            </div>
          </div>

          {status === 'verified' ? (
            <div className="dom-status ok"><Icon name="check" size={12} /> دامنه تأیید شده — HTTPS فعال</div>
          ) : status === 'failed' ? (
            <div className="dom-status warn"><Icon name="clock" size={12} /> تأیید DNS ناموفق بود</div>
          ) : status === 'pending' ? (
            <div className="dom-status warn"><Icon name="clock" size={12} /> در انتظار تأیید DNS — رکوردها هنوز شناسایی نشده‌اند</div>
          ) : null}

          {customDomain ? (
            <div className="dns-box">
              <h5>رکوردهای DNS موردنیاز</h5>
              <div className="dns-rec">
                <span className="rt">CNAME</span>
                <span className="rk">{customDomain.split('.')[0]}</span>
                <span className="rv">cname.{host.replace(/^[^.]+\./, '') || 'mizito.ir'}</span>
              </div>
              <div className="dns-rec">
                <span className="rt">TXT</span>
                <span className="rk">_mizito</span>
                <span className="rv">verify=ws-{Math.abs(hashCode(customDomain)).toString(16).padStart(8, '0')}</span>
              </div>
            </div>
          ) : null}

          {customDomain && isManager ? (
            <div style={{ marginTop: 12 }}>
              <button className="btn anim-press" disabled={busy}
                onClick={() => void save({ custom_domain: customDomain, custom_domain_status: 'pending' })}>
                <Icon name="refresh" size={12} /> بررسی مجدد DNS
              </button>
            </div>
          ) : null}
        </div>
      </div>
    </>
  );
}

function hashCode(s: string): number {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = ((h << 5) - h + s.charCodeAt(i)) | 0;
  return h;
}

/* ───────────────── سفیدبرچسب ───────────────── */

const BRAND_COLORS = [
  'oklch(0.50 0.08 245)',
  'oklch(0.45 0.10 165)',
  'oklch(0.48 0.12 30)',
  'oklch(0.30 0.04 270)',
  'oklch(0.55 0.14 60)',
];

function WhitelabelTab({ info, isManager, onSaved, flash }: {
  info: WorkspaceInfo | null;
  isManager: boolean;
  onSaved: (i: WorkspaceInfo) => void;
  flash: Flash;
}) {
  const initial = extSettings(info).whitelabel ?? {};
  const [appName, setAppName] = useState(initial.app_name ?? '');
  const [logoUrl, setLogoUrl] = useState(initial.logo_url ?? '');
  const [faviconUrl, setFaviconUrl] = useState(initial.favicon_url ?? '');
  const [brandColor, setBrandColor] = useState(initial.brand_color ?? BRAND_COLORS[0]);
  const [emailSender, setEmailSender] = useState(initial.email_sender ?? '');
  const [hidePoweredBy, setHidePoweredBy] = useState(initial.hide_powered_by ?? false);
  const [busy, setBusy] = useState(false);

  async function save(): Promise<void> {
    setBusy(true);
    try {
      const wl: WhitelabelSettings = {
        app_name: appName || undefined,
        logo_url: logoUrl || undefined,
        favicon_url: faviconUrl || undefined,
        brand_color: brandColor,
        email_sender: emailSender || undefined,
        hide_powered_by: hidePoweredBy,
      };
      const settings = { ...extSettings(info), whitelabel: wl };
      const r = await api.put<Envelope<WorkspaceInfo>>('/workspace', { settings });
      if (r.data.data) onSaved(r.data.data);
      flash('تنظیماتِ سفیدبرچسب ذخیره شد.');
    } catch (e) {
      flash(apiError(e), true);
    } finally {
      setBusy(false);
    }
  }

  async function uploadImage(file: File): Promise<string | null> {
    const fd = new FormData();
    fd.append('file', file);
    fd.append('kind', 'workspace_logo');
    try {
      const r = await api.post<Envelope<{ url: string }>>('/uploads', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return r.data.data?.url ?? null;
    } catch (e) {
      flash(apiError(e), true);
      return null;
    }
  }

  function onPickLogo(e: React.ChangeEvent<HTMLInputElement>): void {
    const file = e.target.files?.[0];
    if (!file) return;
    void uploadImage(file).then((url) => { if (url) setLogoUrl(url); });
  }
  function onPickFavicon(e: React.ChangeEvent<HTMLInputElement>): void {
    const file = e.target.files?.[0];
    if (!file) return;
    void uploadImage(file).then((url) => { if (url) setFaviconUrl(url); });
  }

  return (
    <>
      <div className="plan-note anim-fade-up">
        <Icon name="info" size={13} />
        <span>عمق سفارشی‌سازی سفیدبرچسب وابسته به سطح پلن است؛ حذف نشانِ «قدرت‌گرفته از» تنها در پلن پیشرفته در دسترس است.</span>
      </div>

      <div className="scard anim-fade-up">
        <h3>هویت برند</h3>
        <div className="sc-in">
          <div className="fld">
            <label>نام نمایشی اپلیکیشن</label>
            <input
              type="text"
              value={appName}
              onChange={(e) => setAppName(e.target.value)}
              placeholder="مثلاً: میزکار تجریش"
              disabled={!isManager}
            />
          </div>
          <div className="fld">
            <label>لوگوی اپلیکیشن</label>
            <div className="wl-up">
              <span className="wl-ph">
                {logoUrl
                  ? <img src={logoUrl} alt="logo" />
                  : <Icon name="image" size={18} />}
              </span>
              <label className="btn anim-press">
                <Icon name="image" size={12} /> بارگذاری لوگو
                <input type="file" accept="image/*" onChange={onPickLogo} style={{ display: 'none' }} disabled={!isManager} />
              </label>
              {logoUrl ? (
                <button className="btn anim-press" onClick={() => setLogoUrl('')}>حذف</button>
              ) : null}
            </div>
            <div className="hint">PNG یا SVG با پس‌زمینهٔ شفاف — حداکثر ۱ مگابایت.</div>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>favicon</label>
            <div className="wl-up">
              <span className="wl-ph fav">
                {faviconUrl
                  ? <img src={faviconUrl} alt="favicon" />
                  : <Icon name="image" size={14} />}
              </span>
              <label className="btn anim-press">
                <Icon name="image" size={12} /> بارگذاری favicon
                <input type="file" accept="image/*" onChange={onPickFavicon} style={{ display: 'none' }} disabled={!isManager} />
              </label>
            </div>
          </div>
        </div>
      </div>

      <div className="scard anim-fade-up">
        <h3>رنگ و ظاهر</h3>
        <div className="sc-in">
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>رنگ اصلی برند</label>
            <div className="wl-sw">
              {BRAND_COLORS.map((c) => (
                <button
                  key={c}
                  className={brandColor === c ? 'swb on' : 'swb'}
                  style={{ background: c }}
                  onClick={() => setBrandColor(c)}
                  disabled={!isManager}
                />
              ))}
            </div>
          </div>
        </div>
      </div>

      <div className="scard anim-fade-up">
        <h3>ایمیل و نشان</h3>
        <div className="sc-in">
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>نام فرستندهٔ ایمیل‌های خروجی</label>
            <input
              type="text"
              value={emailSender}
              onChange={(e) => setEmailSender(e.target.value)}
              placeholder="مثلاً: آژانس تجریش"
              disabled={!isManager}
            />
            <div className="hint">ایمیل‌های اعلان با این نام برای کاربران ارسال می‌شوند.</div>
          </div>
        </div>
        <div className="set-row">
          <div className="sx">
            <b>حذف نشان «قدرت‌گرفته از مدیریت پروژه تدبیر»</b>
            <span>نسخهٔ پیشرفته</span>
          </div>
          <button
            className={hidePoweredBy ? 'tgl on anim-toggle' : 'tgl anim-toggle'}
            onClick={() => setHidePoweredBy((v) => !v)}
            disabled={!isManager}
          />
        </div>
      </div>

      {isManager ? (
        <div className="pg-foot">
          <button className="btn primary anim-press" onClick={() => void save()} disabled={busy}>
            {busy ? 'در حال ذخیره…' : 'ذخیرهٔ تغییرات'}
          </button>
        </div>
      ) : null}
    </>
  );
}

/* ───────────────── مالی ───────────────── */

interface BillingPlan {
  id: number;
  name: string;
  slug: string;
  tier: number;
  price: number;
  currency: string;
  billing_cycle: 'monthly' | 'yearly';
  user_limit?: number;
  storage_quota_bytes?: number;
  feature_flags?: Record<string, boolean>;
  is_current?: boolean;
}
interface BillingSubscription {
  id: number;
  license_key: string;
  status: string;
  starts_at: string | null;
  expires_at: string | null;
  cancelled_at: string | null;
}
interface BillingUsage {
  user_count: number;
  user_limit: number;
  storage_used_bytes: number;
  storage_quota_bytes: number;
}
interface BillingSummary {
  plan: BillingPlan | null;
  subscription: BillingSubscription | null;
  usage: BillingUsage;
  available_plans: BillingPlan[];
}
interface BillingInvoice {
  id: number;
  number: string;
  amount: number;
  currency: string;
  status: 'draft' | 'issued' | 'paid' | 'overdue' | 'void';
  issued_at: string | null;
  due_at: string | null;
  paid_at: string | null;
}
interface BillingPayment {
  id: number;
  invoice_id: number;
  amount: number;
  method: 'gateway' | 'card_transfer' | 'manual';
  reference: string | null;
  paid_at: string | null;
}

const FEATURE_LABELS: Record<string, string> = {
  gantt: 'گانت',
  secretariat: 'دبیرخانه',
  online_meeting: 'جلسهٔ آنلاین',
  crm_finance: 'CRM مالی',
  advanced_meeting: 'صورت‌جلسهٔ پیشرفته',
  guests: 'کاربر مهمان',
  white_label: 'سفیدبرچسب',
  custom_domain: 'دامنهٔ سفارشی',
  monitoring: 'مانیتورینگ',
};

const INVOICE_STATUS_LABEL: Record<BillingInvoice['status'], string> = {
  draft: 'پیش‌نویس',
  issued: 'صادرشده',
  paid: 'پرداخت‌شده',
  overdue: 'سررسید گذشته',
  void: 'باطل',
};

const PAY_METHOD_LABEL: Record<BillingPayment['method'], string> = {
  gateway: 'درگاهِ آنلاین',
  card_transfer: 'کارت‌به‌کارت',
  manual: 'دستی/نقد',
};

function formatBytes(b: number): string {
  if (b < 1024) return `${faNum(b)} بایت`;
  if (b < 1024 * 1024) return `${faNum((b / 1024).toFixed(1))} کیلوبایت`;
  if (b < 1024 * 1024 * 1024) return `${faNum((b / 1024 / 1024).toFixed(1))} مگابایت`;
  return `${faNum((b / 1024 / 1024 / 1024).toFixed(2))} گیگابایت`;
}

function formatPrice(amount: number, currency: string): string {
  if (currency === 'IRR') {
    const toman = amount / 10;
    return `${faNum(Math.round(toman).toLocaleString('en-US'))} تومان`;
  }
  return `${faNum(amount.toLocaleString('en-US'))} ${currency}`;
}

function BillingTab({ isOwner, flash }: {
  info: WorkspaceInfo | null;
  isOwner: boolean;
  flash: Flash;
}) {
  const [summary, setSummary] = useState<BillingSummary | null>(null);
  const [invoices, setInvoices] = useState<BillingInvoice[] | null>(null);
  const [payments, setPayments] = useState<BillingPayment[] | null>(null);
  const [busy, setBusy] = useState(false);

  const loadAll = useCallback(() => {
    api.get<Envelope<BillingSummary>>('/billing/summary')
      .then((r) => setSummary(r.data.data ?? null))
      .catch((e) => { flash(apiError(e), true); setSummary(null); });
    api.get<Envelope<BillingInvoice[]>>('/billing/invoices')
      .then((r) => setInvoices(r.data.data ?? []))
      .catch(() => setInvoices([]));
    api.get<Envelope<BillingPayment[]>>('/billing/payments')
      .then((r) => setPayments(r.data.data ?? []))
      .catch(() => setPayments([]));
  }, [flash]);

  useEffect(loadAll, [loadAll]);

  async function requestUpgrade(slug: string): Promise<void> {
    if (!isOwner) {
      flash('فقط مالکِ میزکار می‌تواند پلن را تغییر دهد.', true);
      return;
    }
    setBusy(true);
    try {
      await api.post('/billing/upgrade-request', { plan_slug: slug });
      flash('فاکتور برای پلنِ تازه صادر شد. پس از پرداخت، پلنِ شما فعال می‌شود.');
      loadAll();
    } catch (e) {
      flash(apiError(e), true);
    } finally {
      setBusy(false);
    }
  }

  if (summary === null) {
    return <SkeletonRows count={5} height={56} />;
  }

  const usage = summary.usage;
  const userPct = usage.user_limit > 0 ? Math.min(100, Math.round((usage.user_count / usage.user_limit) * 100)) : 0;
  const storagePct = usage.storage_quota_bytes > 0
    ? Math.min(100, Math.round((usage.storage_used_bytes / usage.storage_quota_bytes) * 100))
    : 0;

  return (
    <>
      <div className="scard anim-fade-up">
        <h3>پلنِ فعلی و مصرف</h3>
        <div className="sc-in">
          {summary.plan ? (
            <div className="plan-card">
              <span className="pc-ic"><Icon name="star" size={18} /></span>
              <div className="pc-x">
                <div className="pc-nm">{summary.plan.name} — {summary.plan.billing_cycle === 'yearly' ? 'سالانه' : 'ماهانه'}</div>
                <div className="pc-m">
                  {summary.subscription?.expires_at
                    ? `تمدید تا ${new Date(summary.subscription.expires_at).toLocaleDateString('fa-IR')}`
                    : 'بدون تمدیدِ خودکار'}
                </div>
              </div>
              <span className="pc-tag">{summary.subscription?.status === 'active' ? 'فعال' : (summary.subscription?.status ?? '—')}</span>
            </div>
          ) : (
            <div className="anotice warn">هیچ پلنی برای میزکار شما تخصیص نیافته است. با مدیر سامانه تماس بگیرید.</div>
          )}

          <div className="storage" style={{ marginTop: 14 }}>
            <label>مصرفِ کاربر — {faNum(usage.user_count)} از {faNum(usage.user_limit)}</label>
            <div className="st-bar"><i style={{ width: `${userPct}%`, background: userPct > 80 ? 'var(--warn)' : 'var(--accent)' }} /></div>
          </div>

          <div className="storage" style={{ marginTop: 14 }}>
            <label>فضای ذخیره‌سازی — {formatBytes(usage.storage_used_bytes)} از {formatBytes(usage.storage_quota_bytes)}</label>
            <div className="st-bar"><i style={{ width: `${storagePct}%`, background: storagePct > 80 ? 'var(--warn)' : 'var(--accent)' }} /></div>
          </div>
        </div>
      </div>

      {summary.available_plans.length > 0 ? (
        <div className="scard anim-fade-up">
          <h3>پلن‌های قابلِ ارتقا</h3>
          <div className="sc-in">
            <div className="plan-grid">
              {summary.available_plans.map((p) => {
                const features = Object.entries(p.feature_flags ?? {})
                  .filter(([, on]) => on)
                  .map(([k]) => FEATURE_LABELS[k] ?? k);
                return (
                  <div key={p.id} className={p.is_current ? 'plan-opt cur' : 'plan-opt'}>
                    <div className="po-nm">{p.name}</div>
                    <div className="po-pr">
                      {formatPrice(p.price, p.currency)}{' '}
                      <small>/ {p.billing_cycle === 'yearly' ? 'سال' : 'ماه'}</small>
                    </div>
                    <ul>
                      <li>{faNum(p.user_limit ?? 0)} کاربر · {formatBytes(p.storage_quota_bytes ?? 0)}</li>
                      {features.length > 0 ? <li>{features.join('، ')}</li> : null}
                    </ul>
                    <button
                      className={p.is_current ? 'btn anim-press' : 'btn primary anim-press'}
                      style={{ width: '100%', justifyContent: 'center', opacity: p.is_current ? 0.5 : 1 }}
                      disabled={p.is_current || busy || !isOwner}
                      onClick={() => void requestUpgrade(p.slug)}
                    >
                      {p.is_current ? 'پلنِ فعلیِ شماست' : 'ارتقا به این پلن'}
                    </button>
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      ) : null}

      <div className="scard anim-fade-up">
        <h3>فاکتورها</h3>
        {invoices === null ? (
          <SkeletonRows count={3} height={44} />
        ) : invoices.length === 0 ? (
          <div className="dcard-empty">فاکتوری ثبت نشده است.</div>
        ) : (
          <div className="hist-row" style={{ display: 'grid', gridTemplateColumns: '120px 1fr 120px 120px', padding: '10px 15px', background: 'var(--paper-2)', borderBottom: '1px solid var(--rule)', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textTransform: 'uppercase' }}>
            <span>شماره</span>
            <span>تاریخ صدور</span>
            <span>مبلغ</span>
            <span>وضعیت</span>
          </div>
        )}
        {invoices?.map((inv) => (
          <div className="hist-row" key={inv.id} style={{ gridTemplateColumns: '120px 1fr 120px 120px' }}>
            <span style={{ fontFamily: 'var(--mono)' }}>{inv.number}</span>
            <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>
              {inv.issued_at ? new Date(inv.issued_at).toLocaleDateString('fa-IR') : '—'}
            </span>
            <span>{formatPrice(inv.amount, inv.currency)}</span>
            <span>
              <span className={`spill ${inv.status === 'paid' ? 'done' : inv.status === 'overdue' ? 'late' : inv.status === 'void' ? 'wait' : 'prog'}`}>
                <span className="d" />
                {INVOICE_STATUS_LABEL[inv.status]}
              </span>
            </span>
          </div>
        ))}
      </div>

      <div className="scard anim-fade-up">
        <h3>سابقهٔ پرداخت‌ها</h3>
        {payments === null ? (
          <SkeletonRows count={3} height={44} />
        ) : payments.length === 0 ? (
          <div className="dcard-empty">پرداختی ثبت نشده است.</div>
        ) : (
          <div className="hist-row" style={{ display: 'grid', gridTemplateColumns: '1fr 130px 130px 130px', padding: '10px 15px', background: 'var(--paper-2)', borderBottom: '1px solid var(--rule)', fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', textTransform: 'uppercase' }}>
            <span>مرجع/کدِ پیگیری</span>
            <span>روش</span>
            <span>مبلغ</span>
            <span>زمان</span>
          </div>
        )}
        {payments?.map((p) => (
          <div className="hist-row" key={p.id} style={{ gridTemplateColumns: '1fr 130px 130px 130px' }}>
            <span style={{ fontFamily: 'var(--mono)' }}>{p.reference ?? '—'}</span>
            <span>{PAY_METHOD_LABEL[p.method]}</span>
            <span>{formatPrice(p.amount, 'IRR')}</span>
            <span style={{ fontFamily: 'var(--mono)', fontSize: 11 }}>
              {p.paid_at ? new Date(p.paid_at).toLocaleString('fa-IR') : '—'}
            </span>
          </div>
        ))}
      </div>
    </>
  );
}
