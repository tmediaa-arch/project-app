import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { faNum, faRelative, initials } from '@/lib/format';
import { MobileSubHeader } from '@/components/MobileShell';

interface Person { id: number; full_name: string }
interface AgendaItem { id: number; text: string; position: number }
interface Resolution { id: number; text: string; task_id: number | null; assigned_user_id: number | null }
interface Participant {
  id: number; user_id: number | null;
  name: string | null;
  external_phone: string | null;
  role: string;
  attendance_status: 'pending' | 'present' | 'absent';
  attendance_note?: string | null;
  signed_at: string | null;
}
interface Report { id: number; body: string; author: string | null; created_at: string | null }
interface SignatureProgress { total: number; signed: number; needed: number }
interface Meeting {
  id: number;
  type: 'simple' | 'advanced';
  state: 'draft' | 'in_session' | 'signing' | 'operational';
  subject: string;
  body: string | null;
  location: string | null;
  held_at: string | null;
  project_name?: string | null;
  is_locked?: boolean;
  agenda_items?: AgendaItem[];
  resolutions?: Resolution[];
  participants?: Participant[];
  reports?: Report[];
  signature_progress?: SignatureProgress;
}

const STATE_LABEL: Record<Meeting['state'], string> = {
  draft: 'پیش‌نویس', in_session: 'در حال تشکیل', signing: 'امضا و ارجاع', operational: 'عملیاتی',
};
const ROLE_LABEL: Record<string, string> = {
  chair: 'رئیس', secretary: 'دبیر', expert: 'کارشناس', observer: 'ناظر', attendee: 'عضو',
};
const ATT_LABEL: Record<string, string> = { pending: 'نامشخص', present: 'حاضر', absent: 'غایب' };

export function MMeetingsPage() {
  const t = useT();
  const [list, setList] = useState<Meeting[] | null>(null);
  const [tab, setTab] = useState<'all' | 'simple' | 'advanced'>('all');
  const [openId, setOpenId] = useState<number | null>(null);
  const [createOpen, setCreateOpen] = useState(false);

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<Meeting[]>>('/meetings')
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, []);

  useEffect(load, [load]);

  const visible = (list ?? []).filter((m) => tab === 'all' || m.type === tab);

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
            <div className="m-row" key={m.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 5 }} onClick={() => setOpenId(m.id)}>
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
                {STATE_LABEL[m.state]} {m.location ? `· ${m.location}` : ''}
              </div>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />
      <button className="m-fab" onClick={() => setCreateOpen(true)} aria-label={t('meetings.new_meeting')}>
        <Icon name="plus" size={22} />
      </button>

      {openId !== null ? (
        <MMeetingView meetingId={openId} onBack={() => setOpenId(null)} onChanged={load} />
      ) : null}

      {createOpen ? (
        <MNewMeetingSheet onClose={() => setCreateOpen(false)} onCreated={(id) => { setCreateOpen(false); load(); setOpenId(id); }} />
      ) : null}
    </>
  );
}

/* ───────── Meeting Detail (full-screen) ───────── */

type MeetingTab = 'info' | 'members' | 'reso' | 'att' | 'reports' | 'sms' | 'final';

function MMeetingView({ meetingId, onBack, onChanged }: {
  meetingId: number;
  onBack: () => void;
  onChanged: () => void;
}) {
  const [meeting, setMeeting] = useState<Meeting | null>(null);
  const [optionsOpen, setOptionsOpen] = useState(false);
  const [printOpen, setPrintOpen] = useState(false);
  const [tab, setTab] = useState<MeetingTab>('reso');
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 2400);
  }

  const load = useCallback(() => {
    api.get<Envelope<Meeting>>(`/meetings/${meetingId}`)
      .then((r) => setMeeting(r.data.data ?? null))
      .catch(() => undefined);
  }, [meetingId]);

  useEffect(load, [load]);

  const isAdvanced = meeting?.type === 'advanced';

  const TABS: Array<[MeetingTab, string]> = [
    ['info', 'اطلاعات'],
    ['members', 'اعضا'],
    ['reso', 'مصوبات'],
    ...(isAdvanced ? [
      ['att', 'حضور'] as [MeetingTab, string],
      ['reports', 'گزارش'] as [MeetingTab, string],
      ['sms', 'پیامک'] as [MeetingTab, string],
      ['final', 'ثبت نهایی'] as [MeetingTab, string],
    ] : []),
  ];

  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 100 }}>
      <MobileSubHeader
        title={meeting?.subject ?? '…'}
        subtitle={meeting ? `${meeting.type === 'advanced' ? 'پیشرفته' : 'ساده'} · ${STATE_LABEL[meeting.state]}` : ''}
        onBack={onBack}
        right={<button className="m-tb-btn" onClick={() => setOptionsOpen(true)}><Icon name="more" size={18} /></button>}
      />

      <div className="m-tabs">
        {TABS.map(([k, label]) => (
          <button key={k} className={tab === k ? 'm-tab on' : 'm-tab'} onClick={() => setTab(k)}>
            {label}
          </button>
        ))}
      </div>

      {meeting === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={48} /></div>
      ) : (
        <div style={{ flex: 1, overflowY: 'auto' }} className="anim-tab" key={tab}>
          {tab === 'info' ? <InfoTab m={meeting} /> : null}
          {tab === 'members' ? <MembersTab m={meeting} reload={load} flash={flash} /> : null}
          {tab === 'reso' ? <ResolutionsTab m={meeting} reload={load} flash={flash} /> : null}
          {tab === 'att' ? <AttendanceTab m={meeting} reload={load} flash={flash} /> : null}
          {tab === 'reports' ? <ReportsTab m={meeting} reload={load} flash={flash} /> : null}
          {tab === 'sms' ? <SmsTab m={meeting} flash={flash} /> : null}
          {tab === 'final' ? <FinalTab m={meeting} reload={() => { load(); onChanged(); }} flash={flash} /> : null}
        </div>
      )}

      {optionsOpen && meeting ? (
        <MeetingOptionsSheet
          meeting={meeting}
          onClose={() => setOptionsOpen(false)}
          onPrint={() => { setOptionsOpen(false); setPrintOpen(true); }}
          onDeleted={() => { setOptionsOpen(false); onChanged(); onBack(); }}
          flash={flash}
        />
      ) : null}

      {printOpen && meeting ? (
        <MeetingPrintPreview meeting={meeting} onClose={() => setPrintOpen(false)} />
      ) : null}

      {toast ? <div className="toast" style={{ bottom: 'calc(18px + env(safe-area-inset-bottom))' }}>{toast}</div> : null}
    </div>
  );
}

function InfoTab({ m }: { m: Meeting }) {
  return (
    <>
      <div className="m-list">
        <div className="m-row">
          <span className="mr-ic"><Icon name="clock" size={16} /></span>
          <div className="mr-x"><div className="mr-s">زمان</div><div className="mr-t">{faRelative(m.held_at)}</div></div>
        </div>
        {m.location ? (
          <div className="m-row">
            <span className="mr-ic"><Icon name="info" size={16} /></span>
            <div className="mr-x"><div className="mr-s">مکان</div><div className="mr-t">{m.location}</div></div>
          </div>
        ) : null}
        {m.project_name ? (
          <div className="m-row">
            <span className="mr-ic"><Icon name="projects" size={16} /></span>
            <div className="mr-x"><div className="mr-s">پروژه</div><div className="mr-t">{m.project_name}</div></div>
          </div>
        ) : null}
      </div>

      {(m.agenda_items ?? []).length > 0 ? (
        <>
          <div className="m-section-h">دستورِ جلسه</div>
          <div className="m-list">
            {(m.agenda_items ?? []).map((a, i) => (
              <div className="m-row" key={a.id}>
                <span style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)', minWidth: 18 }}>{faNum(i + 1)}.</span>
                <div className="mr-x"><div className="mr-t">{a.text}</div></div>
              </div>
            ))}
          </div>
        </>
      ) : null}

      {m.body ? (
        <div className="m-pad">
          <div style={{ fontFamily: 'var(--mono)', fontSize: 9.5, color: 'var(--ink-3)', textTransform: 'uppercase', marginBottom: 6 }}>متن</div>
          <div style={{ fontSize: 13, lineHeight: 1.85, whiteSpace: 'pre-wrap' }}>{m.body}</div>
        </div>
      ) : null}
    </>
  );
}

function MembersTab({ m, reload, flash }: { m: Meeting; reload: () => void; flash: (t: string) => void }) {
  const list = m.participants ?? [];
  const [adding, setAdding] = useState(false);
  const [extName, setExtName] = useState('');
  const [extPhone, setExtPhone] = useState('');
  const [members, setMembers] = useState<Person[]>([]);
  const [pickUser, setPickUser] = useState<number | ''>('');
  const [role, setRole] = useState('attendee');
  const [mode, setMode] = useState<'internal' | 'external'>('internal');

  useEffect(() => {
    api.get<Envelope<Person[]>>('/workspace/members').then((r) => setMembers(r.data.data ?? [])).catch(() => undefined);
  }, []);

  async function add(): Promise<void> {
    try {
      if (mode === 'internal' && pickUser) {
        await api.post(`/meetings/${m.id}/participants`, { user_id: pickUser, role });
      } else if (mode === 'external' && extName.trim()) {
        await api.post(`/meetings/${m.id}/participants`, { external_name: extName, external_phone: extPhone || null, role });
      } else return;
      setAdding(false); setExtName(''); setExtPhone(''); setPickUser('');
      reload(); flash('عضو اضافه شد.');
    } catch (e) { flash(apiError(e)); }
  }

  async function remove(p: Participant): Promise<void> {
    if (!window.confirm(`«${p.name}» حذف شود؟`)) return;
    try { await api.delete(`/meetings/${m.id}/participants/${p.id}`); reload(); }
    catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <div className="m-list anim-stagger">
        {list.map((p) => (
          <div className="m-row" key={p.id}>
            <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(p.name ?? '?')}</span>
            <div className="mr-x">
              <div className="mr-t">{p.name}</div>
              <div className="mr-s">{ROLE_LABEL[p.role] ?? p.role}{p.external_phone ? ` · ${p.external_phone}` : ''}</div>
            </div>
            {!m.is_locked ? (
              <button className="m-icon-btn" onClick={() => void remove(p)} style={{ color: 'var(--warn)' }}>
                <Icon name="close" size={12} />
              </button>
            ) : null}
          </div>
        ))}
        {list.length === 0 ? <div className="m-empty" style={{ padding: 16 }}>عضوی تعریف نشده.</div> : null}
      </div>

      {!m.is_locked ? (
        <div className="m-pad">
          {adding ? (
            <div style={{ background: 'var(--paper)', border: '1px solid var(--rule)', padding: 12 }}>
              <div style={{ display: 'flex', gap: 8, marginBottom: 10 }}>
                <button type="button" className={mode === 'internal' ? 'm-chip on' : 'm-chip'} onClick={() => setMode('internal')}>عضو</button>
                <button type="button" className={mode === 'external' ? 'm-chip on' : 'm-chip'} onClick={() => setMode('external')}>خارجی</button>
              </div>
              {mode === 'internal' ? (
                <select value={pickUser} onChange={(e) => setPickUser(e.target.value ? Number(e.target.value) : '')}
                  style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontSize: 13, background: 'var(--paper-2)' }}>
                  <option value="">— انتخاب —</option>
                  {members.map((u) => <option key={u.id} value={u.id}>{u.full_name}</option>)}
                </select>
              ) : (
                <>
                  <input value={extName} onChange={(e) => setExtName(e.target.value)} placeholder="نام مهمان"
                    style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontSize: 13, background: 'var(--paper-2)', marginBottom: 6 }} />
                  <input value={extPhone} onChange={(e) => setExtPhone(e.target.value)} placeholder="تلفن (اختیاری)"
                    style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontSize: 13, background: 'var(--paper-2)' }} />
                </>
              )}
              <select value={role} onChange={(e) => setRole(e.target.value)}
                style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontSize: 13, background: 'var(--paper-2)', marginTop: 6 }}>
                {Object.entries(ROLE_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
              </select>
              <div style={{ display: 'flex', gap: 8, marginTop: 10 }}>
                <button className="m-btn block" onClick={() => setAdding(false)}>انصراف</button>
                <button className="m-btn primary block" onClick={() => void add()}>افزودن</button>
              </div>
            </div>
          ) : (
            <button className="m-btn primary block" onClick={() => setAdding(true)}>+ افزودنِ عضو</button>
          )}
        </div>
      ) : null}
    </>
  );
}

function ResolutionsTab({ m, reload, flash }: { m: Meeting; reload: () => void; flash: (t: string) => void }) {
  const list = m.resolutions ?? [];
  const [text, setText] = useState('');

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    try {
      await api.post(`/meetings/${m.id}/resolutions`, { text });
      setText(''); reload(); flash('مصوبه ثبت شد.');
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <div className="m-list anim-stagger">
        {list.map((r, i) => (
          <div className="m-row" key={r.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 6 }}>
            <div style={{ display: 'flex', gap: 8 }}>
              <span style={{ width: 24, height: 24, borderRadius: '50%', background: 'var(--accent-soft)', color: 'var(--accent-ink)', display: 'grid', placeItems: 'center', fontWeight: 600, fontSize: 11, flex: '0 0 auto' }}>{faNum(i + 1)}</span>
              <div style={{ flex: 1, fontSize: 13, lineHeight: 1.7 }}>{r.text}</div>
            </div>
            {r.task_id ? <div style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ok)' }}>✓ به وظیفه ارجاع شد</div> : null}
          </div>
        ))}
        {list.length === 0 ? <div className="m-empty" style={{ padding: 16 }}>مصوبه‌ای ثبت نشده.</div> : null}
      </div>
      {!m.is_locked ? (
        <form onSubmit={add} style={{ padding: 14, display: 'flex', gap: 8 }}>
          <input value={text} onChange={(e) => setText(e.target.value)} placeholder="مصوبهٔ تازه…"
            style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '9px 11px', fontSize: 13, outline: 'none' }} />
          <button type="submit" className="m-icon-btn" disabled={!text.trim()} style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
            <Icon name="plus" size={14} />
          </button>
        </form>
      ) : null}
    </>
  );
}

function AttendanceTab({ m, reload, flash }: { m: Meeting; reload: () => void; flash: (t: string) => void }) {
  const list = m.participants ?? [];
  const present = list.filter((p) => p.attendance_status === 'present').length;
  const absent = list.filter((p) => p.attendance_status === 'absent').length;

  async function setStatus(p: Participant, status: 'present' | 'absent'): Promise<void> {
    try {
      await api.put(`/meetings/${m.id}/participants/${p.id}/attendance`, { attendance_status: status });
      reload();
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <div className="m-section-h">
        حضور و غیاب <span className="c">{faNum(present)} حاضر · {faNum(absent)} غایب</span>
      </div>
      <div className="m-list anim-stagger">
        {list.map((p) => (
          <div className="m-row" key={p.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 8 }}>
            <div style={{ display: 'flex', alignItems: 'center', gap: 9 }}>
              <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(p.name ?? '?')}</span>
              <div className="mr-x"><div className="mr-t">{p.name}</div><div className="mr-s">{ROLE_LABEL[p.role] ?? p.role}</div></div>
            </div>
            <div style={{ display: 'flex', gap: 0, border: '1px solid var(--rule)', overflow: 'hidden' }}>
              <button onClick={() => void setStatus(p, 'present')}
                style={{ flex: 1, padding: '7px 0', fontSize: 12, background: p.attendance_status === 'present' ? 'var(--ok)' : 'var(--paper)', color: p.attendance_status === 'present' ? '#fff' : 'var(--ink-2)', border: 'none', cursor: 'pointer' }}>
                {ATT_LABEL.present}
              </button>
              <button onClick={() => void setStatus(p, 'absent')}
                style={{ flex: 1, padding: '7px 0', fontSize: 12, background: p.attendance_status === 'absent' ? 'var(--warn)' : 'var(--paper)', color: p.attendance_status === 'absent' ? '#fff' : 'var(--ink-2)', border: 'none', borderInlineStart: '1px solid var(--rule)', cursor: 'pointer' }}>
                {ATT_LABEL.absent}
              </button>
            </div>
          </div>
        ))}
      </div>
    </>
  );
}

function ReportsTab({ m, reload, flash }: { m: Meeting; reload: () => void; flash: (t: string) => void }) {
  const list = m.reports ?? [];
  const [text, setText] = useState('');

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim()) return;
    try {
      await api.post(`/meetings/${m.id}/reports`, { body: text });
      setText(''); reload(); flash('گزارش ثبت شد.');
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <>
      <form onSubmit={add} style={{ padding: 14, display: 'flex', gap: 8 }}>
        <input value={text} onChange={(e) => setText(e.target.value)} placeholder="گزارشِ تازه…"
          style={{ flex: 1, border: '1px solid var(--rule)', background: 'var(--paper-2)', padding: '9px 11px', fontSize: 13, outline: 'none' }} />
        <button type="submit" className="m-icon-btn" disabled={!text.trim()} style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
          <Icon name="send" size={14} />
        </button>
      </form>
      <div className="m-list anim-stagger">
        {list.map((r) => (
          <div className="m-row" key={r.id} style={{ flexDirection: 'column', alignItems: 'stretch', gap: 4 }}>
            <div style={{ display: 'flex', justifyContent: 'space-between' }}>
              <span style={{ fontWeight: 600, fontSize: 12 }}>{r.author ?? '—'}</span>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>{r.created_at?.slice(0, 10)}</span>
            </div>
            <div style={{ fontSize: 12.5, color: 'var(--ink-2)', lineHeight: 1.7 }}>{r.body}</div>
          </div>
        ))}
      </div>
    </>
  );
}

function SmsTab({ m, flash }: { m: Meeting; flash: (t: string) => void }) {
  const [body, setBody] = useState('با تشکر از حضور شما در جلسهٔ هماهنگی.');
  const [busy, setBusy] = useState(false);
  const count = (m.participants ?? []).length;

  async function send(): Promise<void> {
    if (!body.trim()) return;
    setBusy(true);
    try {
      const r = await api.post<Envelope<{ sent: number }>>(`/meetings/${m.id}/sms`, { body });
      flash(`به ${faNum(r.data.data?.sent ?? 0)} عضو ارسال شد.`);
    } catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-field">
        <label>متنِ پیامک</label>
        <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={5} />
      </div>
      <div className="m-pad">
        <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)', marginBottom: 10 }}>
          گیرندگان: {faNum(count)} عضو
        </div>
        <button className="m-btn primary block" disabled={busy || !body.trim() || count === 0} onClick={() => void send()}>
          <Icon name="send" size={12} /> {busy ? 'در حال ارسال…' : 'ارسال پیامک'}
        </button>
      </div>
    </>
  );
}

function FinalTab({ m, reload, flash }: { m: Meeting; reload: () => void; flash: (t: string) => void }) {
  const sig = m.signature_progress;
  const total = sig?.total ?? (m.participants?.length ?? 0);
  const signed = sig?.signed ?? 0;
  const needed = sig?.needed ?? Math.ceil(total / 2) + 1;
  const pct = total > 0 ? Math.round((signed / total) * 100) : 0;
  const [busy, setBusy] = useState(false);

  async function sendForSignature(): Promise<void> {
    setBusy(true);
    try { await api.post(`/meetings/${m.id}/send-for-signature`); flash('برای امضا ارسال شد.'); reload(); }
    catch (e) { flash(apiError(e)); }
    finally { setBusy(false); }
  }

  return (
    <>
      <div className="m-pad">
        <div className="anotice warn" style={{ marginBottom: 14 }}>
          <Icon name="flag" size={13} /> پس از ارسال برای امضا، صورت‌جلسه قفلِ ویرایش می‌شود.
        </div>

        <div style={{ display: 'flex', alignItems: 'center', gap: 14, padding: 14, background: 'var(--paper)', border: '1px solid var(--rule)' }}>
          <div style={{ width: 64, height: 64, borderRadius: '50%', background: 'var(--paper-2)', border: '3px solid var(--accent)', display: 'grid', placeItems: 'center', fontFamily: 'var(--mono)', fontWeight: 600, fontSize: 13 }}>
            {faNum(signed)}/{faNum(total)}
          </div>
          <div style={{ flex: 1 }}>
            <div style={{ fontSize: 12, color: 'var(--ink-2)' }}>
              {m.state === 'draft' ? <>حدِ نصاب: <b>{faNum(needed)} امضا</b></>
                : m.state === 'signing' ? 'در حال جمع‌آوریِ امضا' : 'عملیاتی شد'}
            </div>
            <div style={{ height: 8, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', marginTop: 8, position: 'relative', overflow: 'hidden' }}>
              <div style={{ position: 'absolute', inset: 0, insetInlineEnd: 'auto', width: `${pct}%`, background: 'var(--accent)' }} />
            </div>
          </div>
        </div>

        {m.state === 'draft' || m.state === 'in_session' ? (
          <button className="m-btn primary block" style={{ marginTop: 14 }} disabled={busy} onClick={() => void sendForSignature()}>
            <Icon name="flag" size={13} /> {busy ? '…' : 'ارسال جهتِ امضا'}
          </button>
        ) : null}

        <div className="m-section-h" style={{ paddingTop: 18 }}>اعضا</div>
        <div className="m-list">
          {(m.participants ?? []).map((p) => (
            <div className="m-row" key={p.id}>
              <span className="mr-ic" style={{ borderRadius: '50%' }}>{initials(p.name ?? '?')}</span>
              <div className="mr-x"><div className="mr-t">{p.name}</div></div>
              {p.signed_at ? <Icon name="check" size={16} /> : <span style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-3)' }}>بدون امضا</span>}
            </div>
          ))}
        </div>
      </div>
    </>
  );
}

/* ───────── New Meeting Sheet ───────── */

function MNewMeetingSheet({ onClose, onCreated }: { onClose: () => void; onCreated: (id: number) => void }) {
  const [subject, setSubject] = useState('');
  const [type, setType] = useState<'simple' | 'advanced'>('simple');
  const [location, setLocation] = useState('');
  const [heldAt, setHeldAt] = useState('');
  const [body, setBody] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!subject.trim()) return;
    setBusy(true);
    try {
      const r = await api.post<Envelope<Meeting>>('/meetings', { subject, type, location, held_at: heldAt || null, body });
      if (r.data.data?.id) onCreated(r.data.data.id);
    } catch (e) { /* ignore */ void apiError(e); }
    finally { setBusy(false); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet" style={{ maxHeight: '92dvh' }}>
        <div className="m-dgrab" />
        <div className="m-dhead"><h3>صورت‌جلسهٔ تازه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button></div>
        <form className="m-dbody" onSubmit={submit}>
          <div style={{ display: 'flex', gap: 8, padding: 14 }}>
            <button type="button" className={type === 'simple' ? 'm-chip on' : 'm-chip'} onClick={() => setType('simple')}>ساده</button>
            <button type="button" className={type === 'advanced' ? 'm-chip on' : 'm-chip'} onClick={() => setType('advanced')}>پیشرفته</button>
          </div>
          <div className="m-field"><label>موضوع</label>
            <input value={subject} onChange={(e) => setSubject(e.target.value)} autoFocus /></div>
          <div className="m-field"><label>مکان</label>
            <input value={location} onChange={(e) => setLocation(e.target.value)} /></div>
          <div className="m-field"><label>زمان</label>
            <JalaliDatePicker value={heldAt} onChange={(v) => setHeldAt(v ?? '')} /></div>
          <div className="m-field"><label>متنِ جلسه</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} rows={4} /></div>
          <div style={{ padding: 14 }}>
            <button type="submit" className="m-btn primary block" disabled={busy || !subject.trim()}>
              {busy ? '…' : 'ساختِ صورت‌جلسه'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

/* ───────── Meeting Options Sheet ───────── */

function MeetingOptionsSheet({ meeting, onClose, onPrint, onDeleted, flash }: {
  meeting: Meeting;
  onClose: () => void;
  onPrint: () => void;
  onDeleted: () => void;
  flash: (t: string) => void;
}) {
  async function saveAsTemplate(): Promise<void> {
    try {
      await api.put(`/meetings/${meeting.id}`, { is_template: true });
      flash('به‌عنوانِ الگو ذخیره شد.');
      onClose();
    } catch (e) { flash(apiError(e)); }
  }
  async function remove(): Promise<void> {
    if (!window.confirm('این صورت‌جلسه حذف شود؟')) return;
    try {
      await api.delete(`/meetings/${meeting.id}`);
      onDeleted();
    } catch (e) { flash(apiError(e)); }
  }

  return (
    <div className="m-drawer">
      <div className="ds-scrim" onClick={onClose} />
      <div className="m-sheet">
        <div className="m-dgrab" />
        <div className="m-dhead">
          <h3>گزینه‌های صورت‌جلسه</h3>
          <button className="m-dclose" onClick={onClose}><Icon name="close" size={14} /></button>
        </div>
        <div className="m-dbody">
          <div className="m-list">
            <div className="m-row" onClick={onPrint}>
              <span className="mr-ic"><Icon name="printer" size={16} /></span>
              <div className="mr-x"><div className="mr-t">پیش‌نمای چاپ</div></div>
            </div>
            <div className="m-row" onClick={() => void saveAsTemplate()}>
              <span className="mr-ic"><Icon name="copy" size={16} /></span>
              <div className="mr-x">
                <div className="mr-t">ذخیره به‌عنوانِ الگو</div>
                <div className="mr-s">برای استفادهٔ مجدد در ساختِ صورت‌جلسه</div>
              </div>
            </div>
            <div className="m-row" onClick={() => void remove()} style={{ color: 'var(--warn)' }}>
              <span className="mr-ic" style={{ color: 'var(--warn)' }}><Icon name="trash" size={16} /></span>
              <div className="mr-x"><div className="mr-t" style={{ color: 'var(--warn)' }}>حذفِ صورت‌جلسه</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

/* ───────── Print Preview ───────── */

function MeetingPrintPreview({ meeting, onClose }: { meeting: Meeting; onClose: () => void }) {
  return (
    <div style={{ position: 'fixed', inset: 0, background: 'var(--bg)', display: 'flex', flexDirection: 'column', zIndex: 110 }}>
      <header className="m-topbar">
        <button className="m-tb-back" onClick={onClose}><Icon name="close" size={18} /></button>
        <div className="m-tb-ttl"><b>پیش‌نمای چاپ</b><span>{meeting.subject}</span></div>
        <button className="m-tb-btn" onClick={() => window.print()}><Icon name="printer" size={18} /></button>
      </header>
      <div style={{ flex: 1, overflowY: 'auto', padding: 20, background: 'var(--paper)' }}>
        <div style={{ textAlign: 'center', borderBottom: '2px solid var(--ink)', paddingBottom: 14, marginBottom: 18 }}>
          <h1 style={{ fontSize: 18, fontWeight: 700 }}>صورت‌جلسه</h1>
          <div style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--ink-3)', marginTop: 6 }}>
            شناسه #{meeting.id} · {STATE_LABEL[meeting.state]}
          </div>
        </div>
        <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: 12.5, marginBottom: 14 }}>
          <tbody>
            <tr><td style={{ padding: 6, fontWeight: 600, width: 90 }}>موضوع:</td><td>{meeting.subject}</td></tr>
            {meeting.held_at ? <tr><td style={{ padding: 6, fontWeight: 600 }}>زمان:</td><td>{meeting.held_at}</td></tr> : null}
            {meeting.location ? <tr><td style={{ padding: 6, fontWeight: 600 }}>مکان:</td><td>{meeting.location}</td></tr> : null}
            <tr><td style={{ padding: 6, fontWeight: 600 }}>نوع:</td><td>{meeting.type === 'advanced' ? 'پیشرفته' : 'ساده'}</td></tr>
          </tbody>
        </table>
        {(meeting.agenda_items ?? []).length > 0 ? (
          <>
            <div style={{ fontWeight: 600, fontSize: 13, marginBottom: 8 }}>دستورِ جلسه:</div>
            <ol style={{ paddingInlineStart: 20, fontSize: 12.5, lineHeight: 2, marginBottom: 14 }}>
              {(meeting.agenda_items ?? []).map((a) => <li key={a.id}>{a.text}</li>)}
            </ol>
          </>
        ) : null}
        {meeting.body ? (
          <>
            <div style={{ fontWeight: 600, fontSize: 13, marginBottom: 8 }}>متن:</div>
            <div style={{ fontSize: 12.5, lineHeight: 2, whiteSpace: 'pre-wrap', marginBottom: 14 }}>{meeting.body}</div>
          </>
        ) : null}
        {(meeting.resolutions ?? []).length > 0 ? (
          <>
            <div style={{ fontWeight: 600, fontSize: 13, marginBottom: 8 }}>مصوبات:</div>
            <ol style={{ paddingInlineStart: 20, fontSize: 12.5, lineHeight: 2, marginBottom: 14 }}>
              {(meeting.resolutions ?? []).map((r) => <li key={r.id}>{r.text}</li>)}
            </ol>
          </>
        ) : null}
        {(meeting.participants ?? []).length > 0 ? (
          <>
            <div style={{ fontWeight: 600, fontSize: 13, marginBottom: 8 }}>شرکت‌کنندگان:</div>
            <ul style={{ paddingInlineStart: 20, fontSize: 12, lineHeight: 1.9, marginBottom: 14 }}>
              {(meeting.participants ?? []).map((p) => (
                <li key={p.id}>
                  {p.name} ({ROLE_LABEL[p.role] ?? p.role}) — {p.signed_at ? '✓ امضا شد' : '☐ بدون امضا'}
                </li>
              ))}
            </ul>
          </>
        ) : null}
      </div>
    </div>
  );
}
