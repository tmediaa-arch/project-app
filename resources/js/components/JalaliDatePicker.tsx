import { useMemo, useState } from 'react';
import { Popover, PopoverTrigger, PopoverContent } from '@radix-ui/react-popover';
import { toGregorian, toJalaali, jalaaliMonthLength } from 'jalaali-js';
import { faNum } from '@/lib/format';
import '@css/components/jalali-datepicker.css';

/**
 * انتخاب‌گرِ تاریخِ شمسی — تقویمِ بومیِ پروژه (بدونِ پکیجِ ثالث) داخلِ Radix Popover.
 *
 * ورودی/خروجی به‌صورتِ رشتهٔ ISO 8601 (میلادی) است تا با بک‌اند سازگار باشد؛
 * تبدیلِ به/از شمسی درون کامپوننت با jalaali-js انجام می‌شود.
 */

interface JalaliDate { jy: number; jm: number; jd: number }

const MONTH_NAMES = [
  'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
  'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
];
const WEEKDAY_NAMES = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

function isoToJalali(iso: string | null): JalaliDate | undefined {
  if (!iso) return undefined;
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return undefined;
  return toJalaali(date.getFullYear(), date.getMonth() + 1, date.getDate());
}

function jalaliToIso(j: JalaliDate): string {
  const g = toGregorian(j.jy, j.jm, j.jd);
  // بدونِ زمان — همان روزِ گریگوری در منطقهٔ زمانیِ محلی به ISO.
  const date = new Date(g.gy, g.gm - 1, g.gd, 0, 0, 0, 0);
  return date.toISOString();
}

function todayJalali(): JalaliDate {
  const now = new Date();
  return toJalaali(now.getFullYear(), now.getMonth() + 1, now.getDate());
}

function pad(n: number): string { return String(n).padStart(2, '0'); }

/**
 * نخستین روزِ هفته در تقویمِ ایرانی شنبه (=0) است. ولی Date.getDay() یکشنبه=0
 * و شنبه=6 را برمی‌گرداند. این تبدیل لازم است.
 */
function weekdayIndexFa(date: Date): number {
  // 6=Sat→0, 0=Sun→1, 1=Mon→2, …, 5=Fri→6
  return (date.getDay() + 1) % 7;
}

interface Props {
  value: string | null;
  onChange: (iso: string | null) => void;
  placeholder?: string;
  disabled?: boolean;
}

export function JalaliDatePicker({ value, onChange, placeholder, disabled }: Props) {
  const [open, setOpen] = useState(false);
  const today = useMemo(todayJalali, []);
  const selected = isoToJalali(value);

  // ماهی که در تقویم نمایش داده می‌شود (مستقل از مقدارِ انتخاب‌شده).
  const initialCursor = selected ?? today;
  const [cursor, setCursor] = useState<{ jy: number; jm: number }>({
    jy: initialCursor.jy,
    jm: initialCursor.jm,
  });

  const triggerLabel = selected
    ? `${faNum(selected.jy)}/${faNum(pad(selected.jm))}/${faNum(pad(selected.jd))}`
    : (placeholder ?? 'انتخاب تاریخ');

  function shiftMonth(delta: number): void {
    let m = cursor.jm + delta;
    let y = cursor.jy;
    while (m < 1) { m += 12; y--; }
    while (m > 12) { m -= 12; y++; }
    setCursor({ jy: y, jm: m });
  }

  function pick(jd: number): void {
    const iso = jalaliToIso({ jy: cursor.jy, jm: cursor.jm, jd });
    onChange(iso);
    setOpen(false);
  }

  // محاسبهٔ کلِ سلول‌های تقویمِ ماهِ جاری.
  const cells = useMemo(() => {
    const monthLen = jalaaliMonthLength(cursor.jy, cursor.jm);
    const firstG = toGregorian(cursor.jy, cursor.jm, 1);
    const firstDate = new Date(firstG.gy, firstG.gm - 1, firstG.gd);
    const startOffset = weekdayIndexFa(firstDate);

    const out: Array<{ jd: number | null }> = [];
    for (let i = 0; i < startOffset; i++) out.push({ jd: null });
    for (let d = 1; d <= monthLen; d++) out.push({ jd: d });
    while (out.length % 7 !== 0) out.push({ jd: null });
    return out;
  }, [cursor.jy, cursor.jm]);

  return (
    <Popover open={open} onOpenChange={(v) => !disabled && setOpen(v)}>
      <PopoverTrigger asChild>
        <button
          type="button"
          disabled={disabled}
          className={selected ? 'jdp-trigger' : 'jdp-trigger placeholder'}>
          {triggerLabel}
        </button>
      </PopoverTrigger>
      <PopoverContent className="jdp-popover" align="start" sideOffset={4}>
        <div className="jdp-cal" dir="rtl">
          <div className="jdp-head">
            <button type="button" className="jdp-nav" onClick={() => shiftMonth(-1)} aria-label="ماهِ قبل">‹</button>
            <span className="jdp-title">
              {MONTH_NAMES[cursor.jm - 1]} <span className="jy">{faNum(cursor.jy)}</span>
            </span>
            <button type="button" className="jdp-nav" onClick={() => shiftMonth(1)} aria-label="ماهِ بعد">›</button>
          </div>

          <div className="jdp-wkrow">
            {WEEKDAY_NAMES.map((w) => <span key={w} className="jdp-wk">{w}</span>)}
          </div>

          <div className="jdp-grid">
            {cells.map((c, i) => {
              if (c.jd === null) return <span key={i} className="jdp-day empty" />;
              const isToday = today.jy === cursor.jy && today.jm === cursor.jm && today.jd === c.jd;
              const isSelected = selected && selected.jy === cursor.jy && selected.jm === cursor.jm && selected.jd === c.jd;
              const cls = ['jdp-day', isToday ? 'today' : '', isSelected ? 'on' : ''].filter(Boolean).join(' ');
              return (
                <button key={i} type="button" className={cls} onClick={() => pick(c.jd!)}>
                  {faNum(c.jd)}
                </button>
              );
            })}
          </div>

          <div className="jdp-foot">
            <button type="button" className="jdp-foot-btn" onClick={() => {
              const t = todayJalali();
              setCursor({ jy: t.jy, jm: t.jm });
              pick(t.jd);
            }}>
              امروز
            </button>
            {value ? (
              <button type="button" className="jdp-clear" onClick={() => { onChange(null); setOpen(false); }}>
                پاک‌کردنِ تاریخ
              </button>
            ) : null}
          </div>
        </div>
      </PopoverContent>
    </Popover>
  );
}
