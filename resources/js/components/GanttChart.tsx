import { useEffect, useMemo, useRef } from 'react';
import * as am5 from '@amcharts/amcharts5';
import * as am5gantt from '@amcharts/amcharts5/gantt';
import am5themes_Animated from '@amcharts/amcharts5/themes/Animated';

/**
 * نمودار گانتِ پروژه با ماژولِ بومیِ `am5gantt.Gantt` در amCharts 5.
 *
 * قواعدِ این پیاده‌سازی:
 *  • فقط وظیفه‌هایی که فاز دارند روی نمودار دیده می‌شوند.
 *  • سلسله‌مراتب: «فاز» والد و «وظیفه» فرزند است.
 *  • هنگامِ کشیدنِ نوارِ وظیفه، فقط جابه‌جایی افقی (زمان) مجاز است؛ تغییرِ
 *    ترتیبِ ردیف‌ها فقط از سایدبارِ راست انجام می‌شود.
 *  • نمایِ نمودار RTL است (محورِ زمان معکوس + برچسبِ فاز سمتِ راست).
 *  • کلیک روی نوارِ وظیفه `onTaskClick` را با شناسهٔ وظیفه فراخوانی می‌کند.
 *  • تغییرِ زمان (zoom) با prop‌ـِ `zoom` کنترل می‌شود.
 */

export type ZoomLevel = 'day' | 'week' | 'month' | 'quarter';

export interface GanttPhase {
  id: number;
  title: string;
  color: string | null;
  position: number;
  starts_at: string | null;
  ends_at: string | null;
}
export interface GanttTask {
  id: number;
  title: string;
  phase_id: number | null;
  starts_at: string | null;
  due_at: string | null;
  state: string;
  progress_percent: number;
}
export interface GanttDep {
  id: number;
  predecessor_task_id: number;
  dependent_task_id: number;
  is_valid: boolean;
}
export interface GanttData {
  can_edit: boolean;
  phases: GanttPhase[];
  tasks: GanttTask[];
  dependencies: GanttDep[];
}

const DAY = 86_400_000;

const ZOOM_WINDOW: Record<ZoomLevel, number> = {
  day: 14 * DAY,
  week: 60 * DAY,
  month: 180 * DAY,
  quarter: 360 * DAY,
};

interface CategoryRow {
  id: string;
  name: string;
  parentId?: string;
}
interface SeriesRow {
  id: string;
  start: number;
  duration: number; // in days
  progress: number; // 0..1
  linkTo?: string[];
}

const PHASE_KEY = (id: number): string => `phase_${id}`;
const TASK_KEY = (id: number): string => `task_${id}`;
const parseTaskId = (key: string): number | null => {
  if (!key.startsWith('task_')) return null;
  const n = Number(key.slice('task_'.length));
  return Number.isFinite(n) ? n : null;
};

/** ساختِ دو لیستِ categoryData و seriesData از وضعیتِ موجودِ سرور. */
function buildData(data: GanttData): { categories: CategoryRow[]; series: SeriesRow[] } {
  const categories: CategoryRow[] = [];
  const series: SeriesRow[] = [];
  const phases = [...data.phases].sort((a, b) => a.position - b.position);
  const phaseIds = new Set(phases.map((p) => p.id));

  for (const p of phases) {
    categories.push({ id: PHASE_KEY(p.id), name: p.title });
  }

  // وابستگی‌ها به‌صورتِ linkTo روی پیش‌نیاز.
  const linksByPredecessor = new Map<number, number[]>();
  for (const d of data.dependencies) {
    if (!linksByPredecessor.has(d.predecessor_task_id)) linksByPredecessor.set(d.predecessor_task_id, []);
    linksByPredecessor.get(d.predecessor_task_id)!.push(d.dependent_task_id);
  }

  // فقط وظیفه‌هایی که به یک فازِ معتبر تخصیص یافته‌اند.
  const visibleTasks = data.tasks.filter((t) => t.phase_id !== null && phaseIds.has(t.phase_id));
  for (const t of visibleTasks) {
    const parentId = PHASE_KEY(t.phase_id as number);
    categories.push({ id: TASK_KEY(t.id), name: t.title, parentId });

    const startTs = t.starts_at ? new Date(t.starts_at).getTime() : Date.now();
    const endTs = t.due_at ? new Date(t.due_at).getTime() : startTs;
    const duration = Math.max(0, Math.round((endTs - startTs) / DAY));
    series.push({
      id: TASK_KEY(t.id),
      start: startTs,
      duration,
      progress: Math.max(0, Math.min(1, (t.progress_percent ?? 0) / 100)),
      linkTo: (linksByPredecessor.get(t.id) ?? []).map(TASK_KEY),
    });
  }

  return { categories, series };
}

/** بازهٔ کلیِ زمانیِ داده‌ها — برای فِیتِ اولیه و zoom. */
function dataSpan(series: SeriesRow[]): { start: number; end: number } | null {
  if (series.length === 0) return null;
  let start = Number.POSITIVE_INFINITY;
  let end = Number.NEGATIVE_INFINITY;
  for (const s of series) {
    start = Math.min(start, s.start);
    end = Math.max(end, s.start + s.duration * DAY);
  }
  return { start: start - DAY, end: end + DAY };
}

export function GanttChart({ data, editable, zoom = 'week', onReschedule, onTaskClick }: {
  data: GanttData;
  zoom?: ZoomLevel;
  editable: boolean;
  onReschedule: (taskId: number, startMs: number, endMs: number) => void;
  onTaskClick?: (taskId: number) => void;
}) {
  const hostRef = useRef<HTMLDivElement | null>(null);
  const rootRef = useRef<am5.Root | null>(null);
  const ganttRef = useRef<am5gantt.Gantt | null>(null);
  const rescheduleRef = useRef(onReschedule);
  const taskClickRef = useRef(onTaskClick);
  rescheduleRef.current = onReschedule;
  taskClickRef.current = onTaskClick;

  const { categories, series } = useMemo(() => buildData(data), [data]);
  const previousSeriesRef = useRef<Map<string, { start: number; duration: number }>>(new Map());

  // ─── mount: root + chart ──────────────────────────────────────────────
  useEffect(() => {
    const host = hostRef.current;
    if (!host) return;

    const root = am5.Root.new(host);
    root.setThemes([am5themes_Animated.new(root)]);
    rootRef.current = root;

    const gantt = root.container.children.push(
      am5gantt.Gantt.new(root, {
        editable,
        durationUnit: 'day',
        linkNewTasks: false,
      }),
    );
    ganttRef.current = gantt;

    // RTL: محورِ زمان از راست به چپ، برچسبِ فاز در سمتِ راست.
    try {
      const xRenderer = gantt.xAxis?.get('renderer');
      if (xRenderer) xRenderer.set('inversed', true);
      const yRenderer = gantt.yAxis?.get('renderer');
      if (yRenderer) yRenderer.set('opposite', true);
    } catch { /* اگر API تغییر کرد، حداقل LTR کار می‌کند. */ }

    gantt.yAxis.data.setAll(categories);
    gantt.series.data.setAll(series);

    // snapshot برای diff.
    const snapshot = new Map<string, { start: number; duration: number }>();
    for (const s of series) snapshot.set(s.id, { start: s.start, duration: s.duration });
    previousSeriesRef.current = snapshot;

    // قفلِ دراگِ عمودی — پس از هر dragged، dy را صفر کن.
    try {
      const tmpl = gantt.series.columns.template;
      tmpl.events.on('dragged', (ev) => {
        ev.target.set('dy', 0);
      });
      tmpl.events.on('dragstop', (ev) => {
        ev.target.set('dy', 0);
      });
      // کلیک روی نوارِ وظیفه — بازکردنِ درآرِ جزئیاتِ وظیفه.
      tmpl.events.on('click', (ev) => {
        const ctx = ev.target.dataItem?.dataContext as { id?: string } | undefined;
        const taskId = ctx?.id ? parseTaskId(ctx.id) : null;
        if (taskId !== null) taskClickRef.current?.(taskId);
      });
      tmpl.set('cursorOverStyle', 'pointer');
    } catch { /* در نسخه‌های قدیمی‌تر template ممکن است متفاوت باشد. */ }

    // ارسالِ تغییرِ زمان‌ها به سرور.
    if (editable) {
      gantt.events.onDebounced('valueschanged', () => {
        const current = gantt.series.data.values as unknown as Array<{
          id: string; start: number; duration: number;
        }>;
        const previous = previousSeriesRef.current;
        for (const row of current) {
          if (!row?.id?.startsWith('task_')) continue;
          const prev = previous.get(row.id);
          const newStart = Number(row.start ?? 0);
          const newDuration = Number(row.duration ?? 0);
          if (!prev || prev.start !== newStart || prev.duration !== newDuration) {
            const taskId = parseTaskId(row.id);
            if (taskId !== null) {
              rescheduleRef.current(taskId, newStart, newStart + newDuration * DAY);
            }
          }
          previous.set(row.id, { start: newStart, duration: newDuration });
        }
      }, 500);
    }

    // فِیتِ اولیه: تنظیمِ بازهٔ نمایش بر اساس zoom.
    const span = dataSpan(series);
    if (span) {
      const windowSize = ZOOM_WINDOW[zoom];
      const to = Math.min(span.end, span.start + windowSize);
      try { gantt.xAxis?.zoomToDates(new Date(span.start), new Date(to)); } catch { /* پیش از mount کامل */ }
    }

    gantt.appear(800, 100);

    return () => {
      root.dispose();
      rootRef.current = null;
      ganttRef.current = null;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  // ─── به‌روزرسانیِ داده‌ها بدون remount ──────────────────────────────────
  useEffect(() => {
    const gantt = ganttRef.current;
    if (!gantt) return;

    gantt.set('editable', editable);
    gantt.yAxis.data.setAll(categories);
    gantt.series.data.setAll(series);

    const snapshot = new Map<string, { start: number; duration: number }>();
    for (const s of series) snapshot.set(s.id, { start: s.start, duration: s.duration });
    previousSeriesRef.current = snapshot;
  }, [categories, series, editable]);

  // ─── zoom دستی توسطِ کاربر ─────────────────────────────────────────────
  useEffect(() => {
    const gantt = ganttRef.current;
    if (!gantt) return;
    const span = dataSpan(series);
    if (!span) return;
    const windowSize = ZOOM_WINDOW[zoom];
    const to = Math.min(span.end, span.start + windowSize);
    try { gantt.xAxis?.zoomToDates(new Date(span.start), new Date(to)); } catch { /* ignore */ }
  }, [zoom, series]);

  return (
    <div className="gantt-chart" style={{ minHeight: 480 }}>
      <div ref={hostRef} style={{ width: '100%', minHeight: 480, direction: 'ltr' }} />
    </div>
  );
}
