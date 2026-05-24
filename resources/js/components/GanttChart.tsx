import { useEffect, useMemo, useRef } from 'react';
import * as am5 from '@amcharts/amcharts5';
import * as am5gantt from '@amcharts/amcharts5/gantt';
import am5themes_Animated from '@amcharts/amcharts5/themes/Animated';

/**
 * نمودار گانتِ پروژه با ماژولِ بومیِ `am5gantt.Gantt` در amCharts 5.
 *
 * سلسله‌مراتب: «فاز» والد و «وظیفه» فرزند است (دو سطح). نوارهای نشست‌خوردهٔ
 * زمانی، پیشرفت، وابستگی (linkTo)، علامت‌گذاریِ تاریخ و ویرایش با ماوس
 * (drag/resize/progress) — همگی توسطِ خودِ کتابخانه فراهم می‌شود. هنگامِ
 * تغییرِ کاربر، رویدادِ `valueschanged` با دادهٔ جدید فراخوانی می‌شود و
 * تنها وظیفه‌هایی که start/duration شان عوض شده به سرور ارسال می‌شوند.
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
const ROOT_KEY = '__no_phase__';

/** ساختِ دو لیستِ categoryData و seriesData از وضعیتِ موجودِ سرور. */
function buildData(data: GanttData): { categories: CategoryRow[]; series: SeriesRow[] } {
  const categories: CategoryRow[] = [];
  const series: SeriesRow[] = [];
  const phases = [...data.phases].sort((a, b) => a.position - b.position);
  const phaseIds = new Set(phases.map((p) => p.id));

  // والدهای سطحِ بالا — فازها (و یک گروهِ «مستقل» در صورتِ وجودِ وظیفهٔ بی‌فاز).
  for (const p of phases) {
    categories.push({ id: PHASE_KEY(p.id), name: p.title });
  }
  const hasIndependent = data.tasks.some((t) => !t.phase_id || !phaseIds.has(t.phase_id));
  if (hasIndependent) {
    categories.push({ id: ROOT_KEY, name: 'مستقل' });
  }

  // ساختنِ نگاشت id → linkTo از وابستگی‌ها (پیش‌نیاز → وابسته).
  const linksByPredecessor = new Map<number, number[]>();
  for (const d of data.dependencies) {
    if (!linksByPredecessor.has(d.predecessor_task_id)) linksByPredecessor.set(d.predecessor_task_id, []);
    linksByPredecessor.get(d.predecessor_task_id)!.push(d.dependent_task_id);
  }

  // وظیفه‌ها — به‌عنوانِ فرزندِ فاز یا «مستقل».
  for (const t of data.tasks) {
    const parentId = t.phase_id && phaseIds.has(t.phase_id) ? PHASE_KEY(t.phase_id) : ROOT_KEY;
    categories.push({ id: TASK_KEY(t.id), name: t.title, parentId });

    // وظیفه‌های بی‌تاریخ به‌صورتِ milestone (duration=0) در امروز نشان داده می‌شوند.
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

export function GanttChart({ data, editable, onReschedule }: {
  data: GanttData;
  zoom?: ZoomLevel;
  editable: boolean;
  onReschedule: (taskId: number, startMs: number, endMs: number) => void;
}) {
  const hostRef = useRef<HTMLDivElement | null>(null);
  const rootRef = useRef<am5.Root | null>(null);
  const rescheduleRef = useRef(onReschedule);
  rescheduleRef.current = onReschedule;

  const { categories, series } = useMemo(() => buildData(data), [data]);
  // snapshot قبلی برای محاسبهٔ diff در رویدادِ valueschanged.
  const previousSeriesRef = useRef<Map<string, { start: number; duration: number }>>(new Map());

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

    gantt.yAxis.data.setAll(categories);
    gantt.series.data.setAll(series);

    // ذخیرهٔ snapshot اولیه برای diff.
    const snapshot = new Map<string, { start: number; duration: number }>();
    for (const s of series) snapshot.set(s.id, { start: s.start, duration: s.duration });
    previousSeriesRef.current = snapshot;

    // هنگامِ ویرایشِ کاربر — تفاوت‌ها را پیدا و به سرور ارسال کن.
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
            const taskId = Number(row.id.slice('task_'.length));
            if (Number.isFinite(taskId)) {
              rescheduleRef.current(taskId, newStart, newStart + newDuration * DAY);
            }
          }
          previous.set(row.id, { start: newStart, duration: newDuration });
        }
      }, 500);
    }

    gantt.appear(800, 100);

    return () => {
      root.dispose();
      rootRef.current = null;
    };
    // وابستگیِ خالی — تنها برای mount/unmount. تغییرِ داده‌ها در effect دوم اعمال می‌شود.
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  // هنگامِ تغییرِ props (داده/قابلِ‌ویرایش) — داده‌ها را به‌روزرسانی کن بدونِ remount.
  useEffect(() => {
    const root = rootRef.current;
    if (!root) return;
    const gantt = root.container.children.values.find(
      (c): c is am5gantt.Gantt => c instanceof am5gantt.Gantt,
    );
    if (!gantt) return;

    gantt.set('editable', editable);
    gantt.yAxis.data.setAll(categories);
    gantt.series.data.setAll(series);

    const snapshot = new Map<string, { start: number; duration: number }>();
    for (const s of series) snapshot.set(s.id, { start: s.start, duration: s.duration });
    previousSeriesRef.current = snapshot;
  }, [categories, series, editable]);

  return (
    <div className="gantt-chart" style={{ minHeight: 480 }}>
      <div ref={hostRef} style={{ width: '100%', minHeight: 480, direction: 'ltr' }} />
    </div>
  );
}
