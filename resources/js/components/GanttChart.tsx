import { useEffect, useMemo, useRef } from 'react';
import * as am5 from '@amcharts/amcharts5';
import * as am5xy from '@amcharts/amcharts5/xy';
import am5themes_Animated from '@amcharts/amcharts5/themes/Animated';
import * as am5plugins_exporting from '@amcharts/amcharts5/plugins/exporting';
import { faNum } from '@/lib/format';

/**
 * نمودار گانتِ پروژه با کتابخانهٔ amCharts 5.
 *
 * هر وظیفه یک ردیف است؛ نوارِ کم‌رنگ بازهٔ کل و نوارِ پررنگ پیشرفت را
 * نشان می‌دهد. رنگِ نوار از فازِ وظیفه می‌آید. محورِ زمان با تقویمِ
 * شمسی برچسب می‌خورد. در حالتِ ویرایش‌پذیر، کشیدنِ نوار بازهٔ وظیفه را
 * جابه‌جا می‌کند (F-GANTT-3) و پیکانِ وابستگی‌ها رسم می‌شود (F-GANTT-4).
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

interface GanttRow {
  task: string;
  taskId: number;
  start: number;
  end: number;
  progressEnd: number;
  progress: number;
  color: string;
  phaseLabel: string;
  startLabel: string;
  endLabel: string;
}

const DAY = 86_400_000;
const NEUTRAL = '#9aa0a6';
const FONT = "'Vazirmatn', system-ui, sans-serif";
const ZOOM_WINDOW: Record<ZoomLevel, number> = {
  day: 21 * DAY,
  week: 75 * DAY,
  month: 210 * DAY,
  quarter: Number.POSITIVE_INFINITY,
};

/** قالب‌بندیِ یک زمان به تاریخِ کوتاهِ شمسی. */
function jalali(ts: number): string {
  return new Date(ts).toLocaleDateString('fa-IR', { month: 'short', day: 'numeric' });
}

/** تبدیلِ رنگِ CSS (هگز یا rgb) به رنگِ amCharts. */
function amColor(css: string): am5.Color {
  if (css.startsWith('#')) return am5.color(css);
  const parts = css.match(/\d+/g);
  return am5.color(
    parts ? (Number(parts[0]) << 16) | (Number(parts[1]) << 8) | Number(parts[2]) : 0x888888,
  );
}

/** خواندنِ مقدارِ یک متغیرِ CSS از سبکِ طراحیِ پروژه. */
function readVar(name: string): string {
  const probe = document.createElement('span');
  probe.style.cssText = `color:var(${name});display:none`;
  document.body.appendChild(probe);
  const value = getComputedStyle(probe).color;
  probe.remove();
  return value || 'rgb(136,136,136)';
}

/** ساختِ ردیف‌های گانت — مرتب بر اساس فاز، با کلیدِ یکتا. */
function buildRows(data: GanttData): GanttRow[] {
  const phaseById = new Map(data.phases.map((p) => [p.id, p]));
  const ordered: GanttTask[] = [];
  for (const phase of [...data.phases].sort((a, b) => a.position - b.position)) {
    ordered.push(...data.tasks.filter((t) => t.phase_id === phase.id));
  }
  ordered.push(...data.tasks.filter((t) => t.phase_id === null));

  const seen = new Set<string>();
  const rows: GanttRow[] = [];
  for (const task of ordered) {
    let start = task.starts_at ? new Date(task.starts_at).getTime() : null;
    let end = task.due_at ? new Date(task.due_at).getTime() : null;
    if (start === null && end === null) continue;
    if (start === null) start = (end as number) - DAY;
    if (end === null) end = start + DAY;
    if (end < start) end = start + DAY;

    // کلیدِ دسته باید یکتا باشد؛ عنوان‌های تکراری با فاصله یکتا می‌شوند.
    let key = task.title || `#${task.id}`;
    while (seen.has(key)) key += ' ';
    seen.add(key);

    const phase = task.phase_id ? phaseById.get(task.phase_id) : null;
    const progress = Math.min(100, Math.max(0, Math.round(task.progress_percent || 0)));
    rows.push({
      task: key,
      taskId: task.id,
      start,
      end,
      progressEnd: start + ((end - start) * progress) / 100,
      progress,
      color: phase?.color || NEUTRAL,
      phaseLabel: phase ? phase.title : 'مستقل',
      startLabel: jalali(start),
      endLabel: jalali(end),
    });
  }
  return rows;
}

export function GanttChart({ data, zoom, editable, onReschedule }: {
  data: GanttData;
  zoom: ZoomLevel;
  editable: boolean;
  onReschedule: (taskId: number, startMs: number, endMs: number) => void;
}) {
  const hostRef = useRef<HTMLDivElement | null>(null);
  const rootRef = useRef<am5.Root | null>(null);
  const xAxisRef = useRef<am5xy.DateAxis<am5xy.AxisRenderer> | null>(null);
  const spanRef = useRef<{ start: number; end: number } | null>(null);
  const zoomRef = useRef<ZoomLevel>(zoom);
  const rescheduleRef = useRef(onReschedule);
  zoomRef.current = zoom;
  rescheduleRef.current = onReschedule;

  const rows = useMemo(() => buildRows(data), [data]);
  const undated = data.tasks.length - rows.length;

  function applyZoom(level: ZoomLevel): void {
    const xAxis = xAxisRef.current;
    const span = spanRef.current;
    if (!xAxis || !span) return;
    const windowSize = ZOOM_WINDOW[level];
    const to = Number.isFinite(windowSize) && windowSize < span.end - span.start
      ? span.start + windowSize
      : span.end;
    xAxis.zoomToDates(new Date(span.start), new Date(to));
  }

  useEffect(() => {
    const host = hostRef.current;
    if (!host || rows.length === 0) return;

    const stamps = rows.flatMap((r) => [r.start, r.end]);
    const span = { start: Math.min(...stamps) - DAY, end: Math.max(...stamps) + DAY };
    spanRef.current = span;

    const ink = amColor(readVar('--ink'));
    const ink3 = amColor(readVar('--ink-3'));
    const rule = amColor(readVar('--rule'));
    const paper = amColor(readVar('--paper'));
    const okColor = amColor(readVar('--ok'));
    const warnColor = amColor(readVar('--warn'));

    const root = am5.Root.new(host);
    root.setThemes([am5themes_Animated.new(root)]);
    rootRef.current = root;

    const chart = root.container.children.push(
      am5xy.XYChart.new(root, {
        panX: true,
        panY: false,
        wheelX: 'panX',
        wheelY: 'zoomX',
        paddingLeft: 0,
        paddingRight: 16,
        paddingTop: 6,
      }),
    );

    const yRenderer = am5xy.AxisRendererY.new(root, { inversed: true, minGridDistance: 16 });
    yRenderer.grid.template.setAll({ stroke: rule, strokeOpacity: 0.5 });
    yRenderer.labels.template.setAll({
      fontFamily: FONT,
      fontSize: 11,
      fill: ink,
      maxWidth: 170,
      oversizedBehavior: 'truncate',
    });
    const yAxis = chart.yAxes.push(
      am5xy.CategoryAxis.new(root, { categoryField: 'task', renderer: yRenderer }),
    );
    yAxis.data.setAll(rows.map((r) => ({ task: r.task })));

    const xRenderer = am5xy.AxisRendererX.new(root, { minGridDistance: 70, strokeOpacity: 0 });
    xRenderer.grid.template.setAll({ stroke: rule, strokeOpacity: 0.6 });
    xRenderer.labels.template.setAll({ fontFamily: FONT, fontSize: 10, fill: ink3 });
    xRenderer.labels.template.adapters.add('text', (text, target) => {
      const value = (target.dataItem as { get?(k: string): unknown } | undefined)?.get?.('value');
      return typeof value === 'number' ? jalali(value) : text;
    });
    const xAxis = chart.xAxes.push(
      am5xy.DateAxis.new(root, {
        baseInterval: { timeUnit: 'day', count: 1 },
        renderer: xRenderer,
        min: span.start,
        max: span.end,
      }),
    );
    xAxisRef.current = xAxis;

    const tooltip = am5.Tooltip.new(root, {});
    tooltip.get('background')?.setAll({ fill: ink, fillOpacity: 0.96 });
    tooltip.label.setAll({ fontFamily: FONT, fontSize: 11, fill: paper });

    const colorAdapter = (_value: am5.Color | undefined, target: { dataItem?: { dataContext?: unknown } }) =>
      amColor((target.dataItem?.dataContext as GanttRow | undefined)?.color ?? NEUTRAL);

    // نوارِ بازهٔ کل (کم‌رنگ).
    const track = chart.series.push(
      am5xy.ColumnSeries.new(root, {
        xAxis,
        yAxis,
        openValueXField: 'start',
        valueXField: 'end',
        categoryYField: 'task',
      }),
    );
    track.columns.template.setAll({
      height: am5.percent(56),
      cornerRadiusTL: 3,
      cornerRadiusTR: 3,
      cornerRadiusBL: 3,
      cornerRadiusBR: 3,
      fillOpacity: 0.24,
      strokeOpacity: 1,
      tooltipText: '{task}\n{phaseLabel} · {startLabel} ← {endLabel} · {progress}٪',
    });
    track.columns.template.adapters.add('fill', colorAdapter);
    track.columns.template.adapters.add('stroke', colorAdapter);
    track.set('tooltip', tooltip);
    track.data.setAll(rows);

    // نوارِ پیشرفت (پررنگ) که روی نوارِ بازه قرار می‌گیرد.
    const progress = chart.series.push(
      am5xy.ColumnSeries.new(root, {
        xAxis,
        yAxis,
        openValueXField: 'start',
        valueXField: 'progressEnd',
        categoryYField: 'task',
      }),
    );
    progress.columns.template.setAll({
      height: am5.percent(56),
      cornerRadiusTL: 3,
      cornerRadiusTR: 3,
      cornerRadiusBL: 3,
      cornerRadiusBR: 3,
      fillOpacity: 0.92,
      strokeOpacity: 0,
    });
    progress.columns.template.adapters.add('fill', colorAdapter);
    progress.data.setAll(rows);

    // برچسبِ درصدِ پیشرفت در انتهای هر نوار.
    track.bullets.push(() =>
      am5.Bullet.new(root, {
        locationX: 1,
        sprite: am5.Label.new(root, {
          text: "{progress}٪",
          populateText: true,
          fontFamily: FONT,
          fontSize: 9,
          fill: ink3,
          centerY: am5.p50,
          centerX: am5.p0,
          paddingLeft: 6,
        }),
      }),
    );

    // کشیدنِ نوار برای زمان‌بندیِ مجدد — F-GANTT-3.
    if (editable) {
      track.columns.template.setAll({ draggable: true, cursorOverStyle: 'ew-resize' });
      track.columns.template.events.on('dragged', (ev) => {
        ev.target.set('dy', 0);
      });
      track.columns.template.events.on('dragstop', (ev) => {
        const column = ev.target;
        const row = column.dataItem?.dataContext as GanttRow | undefined;
        const dx = column.get('dx', 0) ?? 0;
        column.set('dx', 0);
        column.set('dy', 0);
        const plotWidth = chart.plotContainer.width();
        if (!row || dx === 0 || plotWidth <= 0) return;
        const newStart = xAxis.positionToValue(xAxis.valueToPosition(row.start) + dx / plotWidth);
        const shiftDays = Math.round((newStart - row.start) / DAY);
        if (shiftDays === 0) return;
        const shift = shiftDays * DAY;
        rescheduleRef.current(row.taskId, row.start + shift, row.end + shift);
      });
    }

    chart.set('cursor', am5xy.XYCursor.new(root, { behavior: 'none', xAxis }));
    chart.set('scrollbarX', am5.Scrollbar.new(root, { orientation: 'horizontal' }));

    // لایهٔ پیکانِ وابستگی‌ها — F-GANTT-4.
    const arrowLayer = chart.plotContainer.children.push(
      am5.Container.new(root, { isMeasured: false }),
    );

    function drawArrows(): void {
      try {
        arrowLayer.children.values.slice().forEach((child) => child.dispose());
        const columnByTask = new Map<number, am5.Graphics>();
        for (const item of track.dataItems) {
          const row = item.dataContext as GanttRow | undefined;
          const graphics = item.get('graphics');
          if (row && graphics) columnByTask.set(row.taskId, graphics);
        }
        for (const dep of data.dependencies) {
          const pre = columnByTask.get(dep.predecessor_task_id);
          const post = columnByTask.get(dep.dependent_task_id);
          if (!pre || !post) continue;
          const pb = pre.globalBounds();
          const qb = post.globalBounds();
          const from = chart.plotContainer.toLocal({ x: pb.right, y: (pb.top + pb.bottom) / 2 });
          const to = chart.plotContainer.toLocal({ x: qb.left, y: (qb.top + qb.bottom) / 2 });
          const tint = dep.is_valid ? okColor : warnColor;
          arrowLayer.children.push(
            am5.Graphics.new(root, {
              stroke: tint,
              strokeWidth: 1.6,
              strokeDasharray: dep.is_valid ? undefined : [4, 3],
              draw: (display) => {
                display.moveTo(from.x, from.y);
                display.lineTo(from.x + 9, from.y);
                display.lineTo(from.x + 9, to.y);
                display.lineTo(to.x, to.y);
              },
            }),
          );
          arrowLayer.children.push(
            am5.Graphics.new(root, {
              fill: tint,
              draw: (display) => {
                display.moveTo(to.x, to.y);
                display.lineTo(to.x - 6, to.y - 3.5);
                display.lineTo(to.x - 6, to.y + 3.5);
                display.closePath();
              },
            }),
          );
        }
      } catch {
        // رسمِ پیکان نباید نمودار را بشکند.
      }
    }

    track.events.on('datavalidated', drawArrows);
    xAxis.on('start', drawArrows);
    xAxis.on('end', drawArrows);
    chart.plotContainer.events.on('boundschanged', drawArrows);
    const arrowTimer = window.setTimeout(drawArrows, 750);

    // چاپ و خروجیِ تصویر — F-GANTT-7.
    am5plugins_exporting.Exporting.new(root, {
      filePrefix: 'gantt',
      menu: am5plugins_exporting.ExportingMenu.new(root, {
        items: [
          { type: 'format', format: 'print', label: 'چاپ' },
          { type: 'format', format: 'png', label: 'خروجی PNG' },
        ],
      }),
    });

    applyZoom(zoomRef.current);

    return () => {
      window.clearTimeout(arrowTimer);
      root.dispose();
      rootRef.current = null;
      xAxisRef.current = null;
    };
  }, [rows, editable, data.dependencies]);

  useEffect(() => {
    applyZoom(zoom);
  }, [zoom]);

  if (rows.length === 0) {
    return <div className="dcard-empty">وظیفه‌ای با بازهٔ زمانی برای نمایش در گانت وجود ندارد.</div>;
  }

  return (
    <>
      <div
        ref={hostRef}
        className="gantt-chart"
        dir="ltr"
        style={{ height: Math.max(rows.length * 32 + 92, 240) }}
      />
      {undated > 0 ? (
        <div className="gantt-undated">
          {faNum(undated)} وظیفهٔ بدونِ بازهٔ زمانی در نمودار نمایش داده نشده است.
        </div>
      ) : null}
    </>
  );
}
