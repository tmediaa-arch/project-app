import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, apiError, type Envelope } from '@/lib/api';
import { useAuth } from '@/lib/auth';
import { Icon } from '@/components/Icon';
import { hasCompletedOnboarding } from '@/pages/OnboardingPage';
import { faNum, faRelative, faDueLabel, isBirthdayToday, initials } from '@/lib/format';

interface DashTask {
  id: number;
  title: string;
  due_at: string | null;
  project: { id: number; title: string; color: string } | null;
}
interface DashProject {
  id: number;
  title: string;
  color: string;
  status: string;
  progress_percent: number;
}
interface DashColleague {
  id: number;
  full_name: string;
  presence_status: string;
  last_completed_task: string | null;
  last_completed_at: string | null;
}
interface DashLetter {
  id: number;
  subject: string;
  kind: string;
  author: string | null;
  created_at: string | null;
}
interface DashBookmark {
  id: number;
  type: string;
  label: string;
}
interface DashData {
  summary: {
    tasks_today: number;
    tasks_overdue: number;
    tasks_active: number;
    projects_count: number;
    unread_notifications: number;
  };
  tasks_today: DashTask[];
  tasks_overdue: DashTask[];
  projects: DashProject[];
  colleagues: DashColleague[];
  recent_letters: DashLetter[];
  bookmarks: DashBookmark[];
}

const PROJECT_STATUS: Record<string, string> = {
  active: 'فعال',
  archived: 'آرشیو',
};
const LETTER_KIND: Record<string, string> = {
  original: 'نامه',
  reply: 'پاسخ',
  forward: 'ارجاع',
};
const BOOKMARK_TYPE: Record<string, string> = {
  Task: 'وظیفه',
  Letter: 'نامه',
  Message: 'پیام چت',
};

function TaskRow({ task }: { task: DashTask }) {
  const overdue = task.due_at !== null && new Date(task.due_at).getTime() < Date.now() - 86400000;
  return (
    <div className={overdue ? 'trow late' : 'trow'}>
      <span className="pri" />
      <div className="tx">
        <div className="tt">{task.title}</div>
        <div className="tm">
          {task.project ? (
            <span className="pj">
              <span className="pd" style={{ background: task.project.color }} />
              {task.project.title}
            </span>
          ) : null}
        </div>
      </div>
      <span className={overdue ? 'due late' : 'due'}>{faDueLabel(task.due_at)}</span>
    </div>
  );
}

export function DashboardPage() {
  const navigate = useNavigate();
  const { user } = useAuth();
  const [data, setData] = useState<DashData | null>(null);
  const [error, setError] = useState('');

  useEffect(() => {
    if (!hasCompletedOnboarding()) {
      navigate('/onboarding', { replace: true });
      return;
    }
    api
      .get<Envelope<DashData>>('/dashboard')
      .then((res) => setData(res.data.data ?? null))
      .catch((err) => setError(apiError(err)));
  }, [navigate]);

  if (error) {
    return <div className="dash"><div className="anotice warn">{error}</div></div>;
  }
  if (!data) {
    return <div className="screen-center"><div className="spinner" /></div>;
  }

  const birthday = isBirthdayToday(user?.birthday);

  return (
    <div className="dash">
      <div className={birthday ? 'greet birthday' : 'greet'}>
        <div className="gm">داشبورد · میزکار</div>
        <h1>
          {birthday ? <span className="cake">🎉 </span> : null}
          سلام، {user?.full_name}
          <span className="d"> — امروز {faNum(data.summary.tasks_today)} وظیفه روی شماست.</span>
        </h1>
      </div>

      <div className="dstats">
        <div className="dstat accent">
          <div className="k">وظایف امروز</div>
          <div className="v">{faNum(data.summary.tasks_today)}</div>
          <div className="dl">از {faNum(data.summary.tasks_active)} وظیفهٔ فعال</div>
        </div>
        <div className="dstat warn">
          <div className="k">دارای تأخیر</div>
          <div className="v">{faNum(data.summary.tasks_overdue)}</div>
          <div className="dl">نیازمند پیگیری</div>
        </div>
        <div className="dstat">
          <div className="k">پروژه‌های فعال</div>
          <div className="v">{faNum(data.summary.projects_count)}</div>
          <div className="dl">عضویت شما</div>
        </div>
        <div className="dstat">
          <div className="k">اعلان نخوانده</div>
          <div className="v">{faNum(data.summary.unread_notifications)}</div>
          <div className="dl">از پنل اعلان‌ها</div>
        </div>
      </div>

      <div className="dgrid">
        <div className="dcard">
          <div className="dcard-h">
            <h3>وظایف امروز</h3>
            <span className="c">{faNum(data.tasks_today.length)} مورد</span>
          </div>
          {data.tasks_today.length === 0 ? (
            <div className="dcard-empty">برای امروز وظیفه‌ای ندارید.</div>
          ) : (
            data.tasks_today.map((t) => <TaskRow key={t.id} task={t} />)
          )}
        </div>
        <div className="dcard">
          <div className="dcard-h">
            <h3>وظایف دارای تأخیر</h3>
            <span className="c">{faNum(data.tasks_overdue.length)} مورد</span>
          </div>
          {data.tasks_overdue.length === 0 ? (
            <div className="dcard-empty">وظیفهٔ دارای تأخیری ندارید.</div>
          ) : (
            data.tasks_overdue.map((t) => <TaskRow key={t.id} task={t} />)
          )}
        </div>
      </div>

      <div className="dgrid">
        <div className="dcard">
          <div className="dcard-h">
            <h3>نمای پروژه‌ها</h3>
            <span className="c">{faNum(data.projects.length)} پروژه</span>
          </div>
          {data.projects.length === 0 ? (
            <div className="dcard-empty">عضو هیچ پروژه‌ای نیستید.</div>
          ) : (
            data.projects.map((p) => (
              <div className="prow" key={p.id}>
                <div className="ph">
                  <span className="ptag" style={{ background: p.color }} />
                  <span className="pn">{p.title}</span>
                  <span className="pp">{faNum(Math.round(p.progress_percent))}٪</span>
                </div>
                <div className="pmeta">{PROJECT_STATUS[p.status] ?? p.status}</div>
                <div className="bar">
                  <i
                    className={p.progress_percent >= 100 ? 'ok' : ''}
                    style={{ width: `${Math.min(100, p.progress_percent)}%` }}
                  />
                </div>
              </div>
            ))
          )}
        </div>
        <div className="dcard">
          <div className="dcard-h">
            <h3>نشان‌شده‌ها</h3>
            <span className="c">{faNum(data.bookmarks.length)} مورد</span>
          </div>
          {data.bookmarks.length === 0 ? (
            <div className="dcard-empty">موردی نشان نکرده‌اید.</div>
          ) : (
            data.bookmarks.map((b) => (
              <div className="bmrow" key={b.id}>
                <span className={`bic ${b.type.toLowerCase()}`}>
                  <Icon
                    name={b.type === 'Letter' ? 'letters' : b.type === 'Message' ? 'chat' : 'tasks'}
                    size={13}
                  />
                </span>
                <div className="bx">
                  <div className="bt">{b.label}</div>
                  <div className="bm">{BOOKMARK_TYPE[b.type] ?? b.type}</div>
                </div>
                <span className="star">
                  <Icon name="star" size={14} fill />
                </span>
              </div>
            ))
          )}
        </div>
      </div>

      <div className="dcard" style={{ marginBottom: 14 }}>
        <div className="dcard-h">
          <h3>آخرین نامه‌ها</h3>
          <span className="c">{faNum(data.recent_letters.length)} مورد</span>
        </div>
        {data.recent_letters.length === 0 ? (
          <div className="dcard-empty">نامه‌ای وجود ندارد.</div>
        ) : (
          data.recent_letters.map((l) => (
            <div className="lrow" key={l.id}>
              <span className="lic">
                <Icon name="letters" size={14} />
              </span>
              <div className="lx">
                <div className="lt">{l.subject}</div>
                <div className="lm">
                  {LETTER_KIND[l.kind] ?? l.kind}
                  {l.author ? ` · ${l.author}` : ''}
                </div>
              </div>
              <span className="lw">{faRelative(l.created_at)}</span>
            </div>
          ))
        )}
      </div>

      <div className="dcard">
        <div className="dcard-h">
          <h3>همکاران — آخرین فعالیت</h3>
          <span className="c">{faNum(data.colleagues.length)} عضو</span>
        </div>
        {data.colleagues.length === 0 ? (
          <div className="dcard-empty">همکار دیگری در میزکار نیست.</div>
        ) : (
          <div className="cstrip">
            {data.colleagues.map((c) => (
              <div className="ccell" key={c.id}>
                <span className="cav">
                  {initials(c.full_name)}
                  <span className={`pres ${c.presence_status}`} />
                </span>
                <div className="cn">{c.full_name}</div>
                <div className="cl">
                  {c.last_completed_task ?? 'فعالیتی ثبت نشده'}
                  <br />
                  {c.last_completed_at ? faRelative(c.last_completed_at) : ''}
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
