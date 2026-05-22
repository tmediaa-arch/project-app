import { useEffect, useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import faLocale from '@fullcalendar/core/locales/fa';
import type { EventClickArg, EventSourceFuncArg } from '@fullcalendar/core';
import { api, type Envelope } from '@/lib/api';
import { Skeleton } from '@/components/Skeleton';
import '@css/pages/calendar.css';

/**
 * صفحهٔ تقویم با کتابخانهٔ FullCalendar — رویدادهای وظایف و صورتجلسه‌ها
 * در نماهای ماه/هفته/روز با ناوبریِ بومی و کلیکِ رویداد به SPA.
 */

interface ApiEvent {
  id: string;
  type: 'task' | 'meeting';
  title: string;
  start: string;
  end: string;
  allDay?: boolean;
  color?: string;
  url?: string | null;
}
interface CalendarEvent {
  id: string;
  type: 'task' | 'meeting';
  title: string;
  start: string;
  end: string;
  allDay?: boolean;
  color?: string;
  url?: string;
}

function CalendarSkeleton() {
  return (
    <div className="cal-skeleton" aria-busy="true">
      <Skeleton className="sk-block" height={32} style={{ width: '38%' }} />
      <div className="cal-skeleton-grid">
        {Array.from({ length: 35 }).map((_, i) => (
          <Skeleton key={i} className="sk-block" height={70} />
        ))}
      </div>
    </div>
  );
}

export function CalendarPage() {
  const navigate = useNavigate();
  const calRef = useRef<FullCalendar | null>(null);
  const [loading, setLoading] = useState(true);

  async function fetchEvents(
    info: EventSourceFuncArg,
    success: (events: CalendarEvent[]) => void,
    failure: (error: Error) => void,
  ): Promise<void> {
    try {
      const r = await api.get<Envelope<ApiEvent[]>>('/calendar', {
        params: { start: info.startStr, end: info.endStr },
      });
      // FullCalendar نمی‌پذیرد url با null؛ آن را به undefined تبدیل می‌کنیم.
      const events: CalendarEvent[] = (r.data.data ?? []).map((e) => ({ ...e, url: e.url ?? undefined }));
      success(events);
    } catch (err) {
      failure(err instanceof Error ? err : new Error('fetch failed'));
    } finally {
      setLoading(false);
    }
  }

  function onEventClick(arg: EventClickArg): void {
    arg.jsEvent.preventDefault();
    const url = arg.event.url;
    if (url) navigate(url);
  }

  /** کلیک روی یک روز → بازکردنِ aside افزودنِ وظیفه (آیتم #5). */
  function onDateClick(arg: { dateStr: string }): void {
    setNewTaskDate(arg.dateStr.slice(0, 10));
    setAddTaskOpen(true);
  }

  /** Drag یا resize یک رویداد → به‌روزرسانی sender (آیتم #5، #218). */
  async function onEventChange(arg: { event: { id: string; startStr: string; endStr: string } }): Promise<void> {
    const m = arg.event.id.match(/^task-(\d+)$/);
    if (!m) return;
    const taskId = Number(m[1]);
    try {
      await api.put(`/tasks/${taskId}`, {
        starts_at: arg.event.startStr || null,
        due_at: arg.event.endStr || arg.event.startStr || null,
      });
    } catch { /* ignore — UI revert نکن چون مردم آزار می‌بینند */ }
  }

  const [addTaskOpen, setAddTaskOpen] = useState(false);
  const [newTaskDate, setNewTaskDate] = useState<string>('');

  return (
    <div className="cal-page">
      <div className="cal-h">
        <h1>تقویم</h1>
        <div className="cal-legend">
          <span className="cal-li"><span className="cal-dot cal-dot-task" />وظیفه</span>
          <span className="cal-li"><span className="cal-dot cal-dot-meeting" />صورتجلسه</span>
        </div>
      </div>
      <div className="cal-wrap">
        {loading ? <CalendarSkeleton /> : null}
        <div style={{ display: loading ? 'none' : 'block' }}>
          <FullCalendar
            ref={calRef}
            plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
            initialView="dayGridMonth"
            locale={faLocale}
            direction="rtl"
            firstDay={6}
            headerToolbar={{
              start: 'prev,next today',
              center: 'title',
              end: 'dayGridMonth,timeGridWeek,timeGridDay',
            }}
            buttonText={{ today: 'امروز', month: 'ماه', week: 'هفته', day: 'روز' }}
            events={fetchEvents}
            eventClick={onEventClick}
            dateClick={onDateClick}
            editable
            eventResizableFromStart
            eventDrop={onEventChange}
            eventResize={onEventChange}
            height="auto"
            dayMaxEvents={3}
            nowIndicator
            allDayText="تمام‌روز"
          />
        </div>
      </div>

      {addTaskOpen ? (
        <QuickAddTaskModal date={newTaskDate} onClose={() => setAddTaskOpen(false)} onCreated={() => {
          setAddTaskOpen(false);
          calRef.current?.getApi().refetchEvents();
        }} />
      ) : null}
    </div>
  );
}

/* ───────── Quick add task on calendar (#5) ───────── */

function QuickAddTaskModal({ date, onClose, onCreated }: {
  date: string;
  onClose: () => void;
  onCreated: () => void;
}) {
  const [title, setTitle] = useState('');
  const [projectId, setProjectId] = useState<string>('');
  const [projects, setProjects] = useState<Array<{ id: number; title: string }>>([]);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    api.get<Envelope<Array<{ id: number; title: string }>>>('/projects', { params: { status: 'active' } })
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  async function submit(e: React.FormEvent): Promise<void> {
    e.preventDefault();
    if (!title.trim() || !projectId || busy) return;
    setBusy(true);
    try {
      await api.post('/tasks', {
        project_id: Number(projectId),
        title: title.trim(),
        due_at: date,
      });
      onCreated();
    } catch { /* ignore */ }
    finally { setBusy(false); }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" onClick={(e) => e.stopPropagation()} onSubmit={submit} style={{ maxWidth: 420 }}>
        <div className="mbox-h"><h3>وظیفهٔ جدید در {date}</h3></div>
        <div className="mbox-b">
          <div className="fld">
            <label>پروژه</label>
            <select value={projectId} onChange={(e) => setProjectId(e.target.value)} required>
              <option value="">انتخاب کن…</option>
              {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
            </select>
          </div>
          <div className="fld" style={{ marginBottom: 0 }}>
            <label>عنوان وظیفه</label>
            <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} autoFocus required />
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !title.trim() || !projectId} aria-busy={busy}>
            {busy ? 'در حالِ ساخت…' : 'افزودن'}
          </button>
        </div>
      </form>
    </div>
  );
}
