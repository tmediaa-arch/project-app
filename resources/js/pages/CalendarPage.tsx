import { useRef, useState } from 'react';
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
            height="auto"
            dayMaxEvents={3}
            nowIndicator
            allDayText="تمام‌روز"
          />
        </div>
      </div>
    </div>
  );
}
