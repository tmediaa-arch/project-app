import { useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, initials } from '@/lib/format';

type Tab = 'general' | 'members' | 'invite' | 'removed' | 'permissions' | 'positions';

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
          ['members', 'اعضا'],
          ['invite', 'دعوت عضو'],
          ['removed', 'حذف‌شده‌ها'],
          ['permissions', 'مجوزها'],
          ['positions', 'سمت‌ها'],
        ] as Array<[Tab, string]>).map(([key, label]) => (
          <button key={key} className={tab === key ? 'tab on' : 'tab'} onClick={() => setTab(key)}>
            {label}
          </button>
        ))}
      </div>

      {tab === 'general' ? (
        <GeneralTab info={info} members={members ?? []} isOwner={isOwner} isManager={isManager}
          onLoadMembers={loadMembers} onSaved={(i) => setInfo(i)} flash={flash} />
      ) : null}
      {tab === 'members' ? (
        <MembersTab members={members} reload={loadMembers} flash={flash} />
      ) : null}
      {tab === 'invite' ? <InviteTab flash={flash} /> : null}
      {tab === 'removed' ? (
        <RemovedTab removed={removed} onRestored={() => { setRemoved(null); setMembers(null); }} flash={flash} />
      ) : null}
      {tab === 'permissions' ? (
        <PermissionsTab members={members} reload={loadMembers} flash={flash} />
      ) : null}
      {tab === 'positions' ? (
        <PositionsTab positions={positions} reload={loadPositions} flash={flash} />
      ) : null}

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
        <h3>دامنهٔ میزکار</h3>
        <div className="sc-in">
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>نشانی فعلی میزکار</label>
            <input type="text" value={window.location.host} readOnly />
            <div className="hint">اتصال دامنهٔ سفارشی توسط مدیر سامانه انجام می‌شود.</div>
          </div>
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
            <button type="submit" className="btn primary" disabled={busy}>{busy ? '…' : 'ارسال دعوت'}</button>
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
