import { useCallback, useEffect, useState, type FormEvent, type KeyboardEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { Icon } from '@/components/Icon';
import { JalaliDatePicker } from '@/components/JalaliDatePicker';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';
import '@css/pages/meetings.css';

interface Person { id: number; full_name: string }
interface AgendaItem { id: number; text: string; position: number }
interface Resolution { id: number; text: string; task_id: number | null; assigned_user_id: number | null }
interface Participant {
  id: number;
  user_id: number | null;
  name: string | null;
  external_phone: string | null;
  role: string;
  attendance_status: 'pending' | 'present' | 'absent';
  signed_at: string | null;
}
interface Report { id: number; body: string; author: string | null; created_at: string | null }
interface SignatureProgress { total: number; signed: number; needed: number }
interface Meeting {
  id: number;
  type: 'simple' | 'advanced';
  state: 'draft' | 'in_session' | 'signing' | 'operational';
  subject: string;
  location: string | null;
  body: string | null;
  held_at: string | null;
  project_id: number | null;
  project_name?: string | null;
  is_template: boolean;
  is_locked?: boolean;
  creator?: Person;
  agenda_items?: AgendaItem[];
  resolutions?: Resolution[];
  participants?: Participant[];
  reports?: Report[];
  signature_progress?: SignatureProgress;
  created_at: string | null;
}
interface ProjectOpt { id: number; title: string }

type MeetingState = Meeting['state'];

const STATE_LABEL: Record<MeetingState, string> = {
  draft: 'پیش‌نویس', in_session: 'در حال تشکیل', signing: 'امضا و ارجاع', operational: 'عملیاتی',
};
const ROLE_LABEL: Record<string, string> = {
  expert: 'کارشناس', chair: 'رئیس', secretary: 'دبیر', observer: 'ناظر', attendee: 'عضو',
};
const ATTENDANCE_LABEL: Record<string, string> = {
  pending: 'نامشخص', present: 'حاضر', absent: 'غایب',
};

export function MeetingsPage() {
  const [tab, setTab] = useState<'all' | 'simple' | 'advanced'>('all');
  const [meetings, setMeetings] = useState<Meeting[] | null>(null);
  const [selectedId, setSelectedId] = useState<number | null>(null);
  const [meeting, setMeeting] = useState<Meeting | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const loadList = useCallback(() => {
    api
      .get<Envelope<Meeting[]>>('/meetings')
      .then((r) => setMeetings(r.data.data ?? []))
      .catch(() => setMeetings([]));
  }, []);

  useEffect(loadList, [loadList]);

  const openMeeting = useCallback((id: number) => {
    setSelectedId(id);
    setMeeting(null);
    api
      .get<Envelope<Meeting>>(`/meetings/${id}`)
      .then((r) => setMeeting(r.data.data ?? null))
      .catch((err) => flash(apiError(err)));
  }, []);

  const visible = (meetings ?? []).filter((m) => tab === 'all' || m.type === tab);

  return (
    <div className="meetings">
      <div className={selectedId ? 'mlist hide-m' : 'mlist'}>
        <div className="ml-h">
          <h2>صورتجلسه‌ها</h2>
          <button className="btn primary" onClick={() => setCreateOpen(true)}>
            <Icon name="plus" size={11} /> جدید
          </button>
        </div>
        <div className="ml-tabs">
          <button className={tab === 'all' ? 'ml-tab on' : 'ml-tab'} onClick={() => setTab('all')}>همه</button>
          <button className={tab === 'simple' ? 'ml-tab on' : 'ml-tab'} onClick={() => setTab('simple')}>ساده</button>
          <button className={tab === 'advanced' ? 'ml-tab on' : 'ml-tab'} onClick={() => setTab('advanced')}>پیشرفته</button>
        </div>
        <div className="ml-rows">
          {meetings === null ? (
            <SkeletonRows count={5} height={70} />
          ) : visible.length === 0 ? (
            <div className="dcard-empty">صورتجلسه‌ای وجود ندارد.</div>
          ) : (
            visible.map((m) => (
              <div
                key={m.id}
                className={`mrow ${m.type === 'advanced' ? 'adv' : ''} ${selectedId === m.id ? 'on' : ''}`}
                onClick={() => openMeeting(m.id)}
              >
                <span className="mr-ic"><Icon name="meetings" size={15} /></span>
                <div>
                  <div className="mr-sub">{m.subject}</div>
                  <div className="mr-meta">
                    {m.project_name ? <span>{m.project_name}</span> : null}
                    {m.held_at ? <span>{faRelative(m.held_at)}</span> : null}
                  </div>
                  <div className="mr-tags">
                    <span className={m.type === 'advanced' ? 'mtag adv' : 'mtag'}>
                      {m.type === 'advanced' ? 'پیشرفته' : 'ساده'}
                    </span>
                    <span className={`mst ${m.state}`}><span className="d" />{STATE_LABEL[m.state]}</span>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>
      </div>

      <div className={selectedId ? 'mview' : 'mview hide-m'}>
        {!selectedId ? (
          <div className="mv-empty">یک صورتجلسه را برای مشاهده انتخاب کنید.</div>
        ) : meeting === null ? (
          <div className="mv-empty"><SkeletonRows count={4} height={42} /></div>
        ) : (
          <MeetingView
            meeting={meeting}
            onBack={() => setSelectedId(null)}
            onChanged={() => { openMeeting(meeting.id); loadList(); }}
            flash={flash}
          />
        )}
      </div>

      {createOpen ? (
        <CreateMeetingModal
          onClose={() => setCreateOpen(false)}
          onCreated={(id) => { setCreateOpen(false); loadList(); openMeeting(id); flash('صورتجلسه ساخته شد.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function MeetingView({ meeting, onBack, onChanged, flash }: {
  meeting: Meeting;
  onBack: () => void;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const { user } = useAuth();
  const [members, setMembers] = useState<Person[]>([]);
  const [editBody, setEditBody] = useState(false);
  const [body, setBody] = useState(meeting.body ?? '');
  const [busy, setBusy] = useState(false);
  const locked = Boolean(meeting.is_locked);
  const isAdvanced = meeting.type === 'advanced';

  useEffect(() => {
    api.get<Envelope<Person[]>>('/workspace/members')
      .then((r) => setMembers(r.data.data ?? []))
      .catch(() => setMembers([]));
  }, []);

  async function patch(payload: Record<string, unknown>, msg: string): Promise<void> {
    setBusy(true);
    try {
      await api.put(`/meetings/${meeting.id}`, payload);
      flash(msg);
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function saveBody(): Promise<void> {
    await patch({ body }, 'متنِ جلسه ذخیره شد.');
    setEditBody(false);
  }

  async function sendForSignature(): Promise<void> {
    setBusy(true);
    try {
      await api.post(`/meetings/${meeting.id}/send-for-signature`);
      flash('صورتجلسه برای امضا ارسال شد.');
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <>
      <div className="mv-h">
        <div className="mv-top">
          <button className="btn hide-m-inv" onClick={onBack}><Icon name="caret" size={13} /></button>
          <h1>{meeting.subject}</h1>
          <div className="mv-acts">
            <button
              className="btn"
              disabled={busy || locked}
              onClick={() => patch({ is_template: !meeting.is_template },
                meeting.is_template ? 'از الگوها حذف شد.' : 'به‌عنوان الگو ذخیره شد.')}
            >
              <Icon name={meeting.is_template ? 'check' : 'copy'} size={12} />
              {meeting.is_template ? 'الگو' : 'ذخیره به‌عنوان الگو'}
            </button>
          </div>
        </div>
        <div className="mv-meta">
          <span>نوع: <b>{isAdvanced ? 'پیشرفته' : 'ساده'}</b></span>
          {meeting.project_name ? <span>پروژه: <b>{meeting.project_name}</b></span> : null}
          {meeting.creator ? <span>سازنده: <b>{meeting.creator.full_name}</b></span> : null}
          {meeting.held_at ? <span>زمان: <b>{faRelative(meeting.held_at)}</b></span> : null}
          {meeting.location ? <span>مکان: <b>{meeting.location}</b></span> : null}
          <span>وضعیت: <b>{STATE_LABEL[meeting.state]}</b></span>
        </div>
        {isAdvanced ? (
          <div className="mv-flow">
            {(['draft', 'in_session', 'signing', 'operational'] as MeetingState[]).map((s) => (
              <span key={s} className={meeting.state === s ? 'flow-step on' : 'flow-step'}>
                {STATE_LABEL[s]}
              </span>
            ))}
            <span className="flow-sp" />
            {meeting.state === 'draft' || meeting.state === 'in_session' ? (
              <button className="btn primary" disabled={busy} onClick={sendForSignature}>
                ارسال برای امضا
              </button>
            ) : null}
            {meeting.state === 'signing' && meeting.signature_progress ? (
              <span className="flow-sig">
                {meeting.signature_progress.signed} از {meeting.signature_progress.total} امضا
                {' '}(نیاز: {meeting.signature_progress.needed})
              </span>
            ) : null}
            {meeting.state === 'operational' ? <span className="flow-done">✓ عملیاتی شد</span> : null}
          </div>
        ) : null}
      </div>
      <div className="mv-body">
        <div className="mv-doc">
          {(meeting.agenda_items ?? []).length > 0 ? (
            <div className="mv-sec">
              <h3>دستور جلسه</h3>
              <div className="sec-in">
                {(meeting.agenda_items ?? []).map((a, i) => (
                  <div className="agenda-li" key={a.id}>
                    <span className="an">{i + 1}.</span>
                    <span>{a.text}</span>
                  </div>
                ))}
              </div>
            </div>
          ) : null}

          <div className="mv-sec">
            <h3>
              متن جلسه
              {!editBody && !locked ? (
                <button className="sh-act" onClick={() => { setBody(meeting.body ?? ''); setEditBody(true); }}>ویرایش</button>
              ) : null}
            </h3>
            <div className="sec-in">
              {editBody ? (
                <>
                  <textarea
                    value={body}
                    onChange={(e) => setBody(e.target.value)}
                    style={{ width: '100%', minHeight: 120, border: '1px solid var(--rule)', padding: 10, fontFamily: 'var(--sans)', fontSize: 13, outline: 'none', resize: 'vertical' }}
                  />
                  <div style={{ display: 'flex', gap: 8, marginTop: 8, justifyContent: 'flex-end' }}>
                    <button className="btn" onClick={() => setEditBody(false)}>انصراف</button>
                    <button className="btn primary" disabled={busy} onClick={saveBody}>ذخیره</button>
                  </div>
                </>
              ) : (
                <div className="agenda-text">{meeting.body || 'متنی ثبت نشده است.'}</div>
              )}
            </div>
          </div>

          <ResolutionsSection meeting={meeting} members={members} locked={locked} onChanged={onChanged} flash={flash} />

          {isAdvanced ? (
            <>
              <ParticipantsSection
                meeting={meeting}
                members={members}
                currentUserId={user?.id ?? 0}
                onChanged={onChanged}
                flash={flash}
              />
              <ReportsSection meeting={meeting} onChanged={onChanged} flash={flash} />
            </>
          ) : null}
        </div>
      </div>
    </>
  );
}

function ResolutionsSection({ meeting, members, locked, onChanged, flash }: {
  meeting: Meeting;
  members: Person[];
  locked: boolean;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [text, setText] = useState('');
  const [assignee, setAssignee] = useState<number | ''>('');
  const [busy, setBusy] = useState(false);

  function nameOf(id: number | null): string {
    return members.find((m) => m.id === id)?.full_name ?? '';
  }

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim() || busy) return;
    setBusy(true);
    try {
      await api.post(`/meetings/${meeting.id}/resolutions`, {
        text: text.trim(),
        assigned_user_id: assignee || null,
      });
      setText('');
      setAssignee('');
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mv-sec">
      <h3>مصوبات</h3>
      <div className="sec-in">
        {(meeting.resolutions ?? []).length === 0 ? (
          <div className="dcard-empty" style={{ padding: '6px 0' }}>هنوز مصوبه‌ای ثبت نشده است.</div>
        ) : (
          (meeting.resolutions ?? []).map((r, i) => (
            <div className="reso" key={r.id}>
              <div className="rs-h">
                <span className="rs-n">{i + 1}</span>
                <span className="rs-t">{r.text}</span>
              </div>
              <div className="rs-f">
                {r.assigned_user_id ? <span>مسئول: {nameOf(r.assigned_user_id) || '—'}</span> : <span>بدون مسئول</span>}
                {r.task_id ? <span style={{ color: 'var(--accent-ink)' }}>✓ وظیفه ساخته شد</span> : null}
              </div>
            </div>
          ))
        )}
        {locked ? null : (
          <>
            <form onSubmit={add} style={{ display: 'flex', gap: 8, marginTop: 10, flexWrap: 'wrap' }}>
              <input
                value={text}
                onChange={(e) => setText(e.target.value)}
                placeholder="متنِ مصوبه…"
                style={{ flex: 1, minWidth: 160, border: '1px solid var(--rule)', padding: '8px 11px', fontFamily: 'var(--sans)', fontSize: 12.5, outline: 'none' }}
              />
              <select
                value={assignee}
                onChange={(e) => setAssignee(e.target.value ? Number(e.target.value) : '')}
                style={{ border: '1px solid var(--rule)', padding: '8px', fontFamily: 'var(--sans)', fontSize: 12 }}
              >
                <option value="">مسئول (اختیاری)</option>
                {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
              </select>
              <button className="btn primary" type="submit" disabled={busy || !text.trim()}>افزودن مصوبه</button>
            </form>
            <div className="hint" style={{ fontFamily: 'var(--mono)', fontSize: 9, color: 'var(--ink-4)', marginTop: 6 }}>
              {meeting.type === 'advanced'
                ? 'مصوبات هنگامِ عملیاتی‌شدنِ صورتجلسه به وظیفه ارجاع می‌شوند.'
                : 'مصوبهٔ دارای مسئول، خودکار به یک وظیفه در پروژه تبدیل می‌شود.'}
            </div>
          </>
        )}
      </div>
    </div>
  );
}

function ParticipantsSection({ meeting, members, currentUserId, onChanged, flash }: {
  meeting: Meeting;
  members: Person[];
  currentUserId: number;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [mode, setMode] = useState<'internal' | 'external'>('internal');
  const [userId, setUserId] = useState<number | ''>('');
  const [extName, setExtName] = useState('');
  const [extPhone, setExtPhone] = useState('');
  const [role, setRole] = useState('attendee');
  const [busy, setBusy] = useState(false);

  const locked = Boolean(meeting.is_locked);
  const list = meeting.participants ?? [];
  const isCreator = meeting.creator?.id === currentUserId;

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (busy) return;
    if (mode === 'internal' ? !userId : !extName.trim()) return;
    setBusy(true);
    try {
      await api.post(`/meetings/${meeting.id}/participants`, mode === 'internal'
        ? { user_id: userId, role }
        : { external_name: extName.trim(), external_phone: extPhone.trim() || null, role });
      setUserId(''); setExtName(''); setExtPhone('');
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  async function call(path: string, method: 'post' | 'delete' | 'put', msg: string, payload?: object): Promise<void> {
    try {
      if (method === 'post') await api.post(path);
      else if (method === 'delete') await api.delete(path);
      else await api.put(path, payload);
      if (msg) flash(msg);
      onChanged();
    } catch (err) {
      flash(apiError(err));
    }
  }

  return (
    <div className="mv-sec">
      <h3>شرکت‌کنندگان</h3>
      <div className="sec-in">
        {list.length === 0 ? (
          <div className="dcard-empty" style={{ padding: '6px 0' }}>شرکت‌کننده‌ای تعریف نشده است.</div>
        ) : (
          <div className="part-list">
            {list.map((p) => (
              <div className="part-row" key={p.id}>
                <span className="part-nm">{p.name || '—'}</span>
                <span className="part-role">{ROLE_LABEL[p.role] ?? p.role}</span>
                {p.external_phone ? <span className="part-ph">{p.external_phone}</span> : null}
                <select
                  className="part-att"
                  value={p.attendance_status}
                  onChange={(e) => call(`/meetings/${meeting.id}/participants/${p.id}/attendance`, 'put', 'حضوروغیاب ثبت شد.', { attendance_status: e.target.value })}
                >
                  {Object.entries(ATTENDANCE_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                </select>
                {p.signed_at ? (
                  <span className="part-signed">✓ امضا شد</span>
                ) : meeting.state === 'signing' && (isCreator || p.user_id === currentUserId) ? (
                  <button className="btn-sm" onClick={() => call(`/meetings/${meeting.id}/participants/${p.id}/sign`, 'post', 'امضا ثبت شد.')}>
                    امضا
                  </button>
                ) : (
                  <span className="part-unsigned">بدون امضا</span>
                )}
                {locked ? null : (
                  <button className="ck-x" onClick={() => call(`/meetings/${meeting.id}/participants/${p.id}`, 'delete', 'شرکت‌کننده حذف شد.')}>
                    <Icon name="close" size={11} />
                  </button>
                )}
              </div>
            ))}
          </div>
        )}
        {locked ? null : (
          <form className="part-add" onSubmit={add}>
            <div className="seg">
              <button type="button" className={mode === 'internal' ? 'on' : ''} onClick={() => setMode('internal')}>عضو</button>
              <button type="button" className={mode === 'external' ? 'on' : ''} onClick={() => setMode('external')}>خارجی</button>
            </div>
            {mode === 'internal' ? (
              <select value={userId} onChange={(e) => setUserId(e.target.value ? Number(e.target.value) : '')}>
                <option value="">— انتخاب عضو —</option>
                {members.map((m) => <option key={m.id} value={m.id}>{m.full_name}</option>)}
              </select>
            ) : (
              <>
                <input value={extName} onChange={(e) => setExtName(e.target.value)} placeholder="نامِ مهمان" />
                <input value={extPhone} onChange={(e) => setExtPhone(e.target.value)} placeholder="تلفن" />
              </>
            )}
            <select value={role} onChange={(e) => setRole(e.target.value)}>
              {Object.entries(ROLE_LABEL).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
            </select>
            <button className="btn primary" type="submit" disabled={busy}>افزودن</button>
          </form>
        )}
      </div>
    </div>
  );
}

function ReportsSection({ meeting, onChanged, flash }: {
  meeting: Meeting;
  onChanged: () => void;
  flash: (t: string) => void;
}) {
  const [text, setText] = useState('');
  const [busy, setBusy] = useState(false);
  const list = meeting.reports ?? [];

  async function add(e: FormEvent): Promise<void> {
    e.preventDefault();
    if (!text.trim() || busy) return;
    setBusy(true);
    try {
      await api.post(`/meetings/${meeting.id}/reports`, { body: text.trim() });
      setText('');
      onChanged();
    } catch (err) {
      flash(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mv-sec">
      <h3>گزارش‌های جلسه</h3>
      <div className="sec-in">
        {list.length === 0 ? (
          <div className="dcard-empty" style={{ padding: '6px 0' }}>گزارشی ثبت نشده است.</div>
        ) : (
          list.map((r) => (
            <div className="mreport" key={r.id}>
              <div className="mrp-meta">{r.author ?? 'کاربر'}{r.created_at ? ` · ${faRelative(r.created_at)}` : ''}</div>
              <div className="mrp-body">{r.body}</div>
            </div>
          ))
        )}
        <form className="part-add" onSubmit={add}>
          <input
            value={text}
            onChange={(e) => setText(e.target.value)}
            placeholder="متنِ گزارش…"
            style={{ flex: 1, minWidth: 160 }}
          />
          <button className="btn primary" type="submit" disabled={busy || !text.trim()}>ثبت گزارش</button>
        </form>
      </div>
    </div>
  );
}

function CreateMeetingModal({ onClose, onCreated }: { onClose: () => void; onCreated: (id: number) => void }) {
  const [type, setType] = useState<'simple' | 'advanced'>('simple');
  const [subject, setSubject] = useState('');
  const [projects, setProjects] = useState<ProjectOpt[]>([]);
  const [projectId, setProjectId] = useState<number | ''>('');
  const [location, setLocation] = useState('');
  const [heldAt, setHeldAt] = useState('');
  const [body, setBody] = useState('');
  const [agenda, setAgenda] = useState<string[]>([]);
  const [draft, setDraft] = useState('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    api.get<Envelope<ProjectOpt[]>>('/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  function addAgenda(e: KeyboardEvent<HTMLInputElement>): void {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    if (!draft.trim()) return;
    setAgenda((p) => [...p, draft.trim()]);
    setDraft('');
  }

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (!projectId) { setError('یک پروژهٔ میزبان انتخاب کنید.'); return; }
    setBusy(true);
    try {
      const r = await api.post<Envelope<Meeting>>('/meetings', {
        type,
        subject,
        project_id: projectId,
        location: location || null,
        held_at: heldAt || null,
        body: body || null,
        agenda_items: agenda,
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
      <form className="mbox" style={{ width: 480 }} onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>صورتجلسهٔ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>نوع صورتجلسه</label>
            <div className="seg">
              <button type="button" className={type === 'simple' ? 'on' : ''} onClick={() => setType('simple')}>ساده</button>
              <button type="button" className={type === 'advanced' ? 'on' : ''} onClick={() => setType('advanced')}>پیشرفته</button>
            </div>
          </div>
          <div className="fld"><label>موضوع جلسه</label>
            <input type="text" value={subject} onChange={(e) => setSubject(e.target.value)} required /></div>
          <div className="fld"><label>پروژهٔ میزبان</label>
            <select
              value={projectId}
              onChange={(e) => setProjectId(e.target.value ? Number(e.target.value) : '')}
              style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontFamily: 'var(--sans)', fontSize: 13 }}
            >
              <option value="">— انتخاب پروژه —</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="fld-grid">
            <div className="fld"><label>مکان</label>
              <input type="text" value={location} onChange={(e) => setLocation(e.target.value)} placeholder="اتاق جلسات" /></div>
            <div className="fld"><label>زمان برگزاری</label>
              <JalaliDatePicker
                value={heldAt || null}
                onChange={(iso) => setHeldAt(iso ?? '')}
                placeholder="انتخابِ تاریخ"
              />
            </div>
          </div>
          <div className="fld"><label>دستور جلسه</label>
            {agenda.map((a, i) => (
              <div className="agenda-li" key={i}>
                <span className="an">{i + 1}.</span>
                <span style={{ flex: 1 }}>{a}</span>
                <button type="button" className="ck-x" onClick={() => setAgenda((p) => p.filter((_, x) => x !== i))}>
                  <Icon name="close" size={11} />
                </button>
              </div>
            ))}
            <input
              value={draft}
              onChange={(e) => setDraft(e.target.value)}
              onKeyDown={addAgenda}
              placeholder="+ افزودن بند (Enter)"
              style={{ width: '100%', border: '1px dashed var(--rule)', background: 'transparent', padding: '6px 9px', fontSize: 12, fontFamily: 'var(--sans)', outline: 'none', marginTop: 4 }}
            />
          </div>
          <div className="fld" style={{ marginBottom: 0 }}><label>متن جلسه</label>
            <textarea value={body} onChange={(e) => setBody(e.target.value)} /></div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !subject.trim()}>
            {busy ? 'در حال ساخت…' : 'ساخت صورتجلسه'}
          </button>
        </div>
      </form>
    </div>
  );
}
