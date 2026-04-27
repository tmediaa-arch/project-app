import { useState } from 'react';
import JalaliPersianDatePicker from 'jalali-persian-datepicker';
import { Popover, PopoverTrigger, PopoverContent } from '@radix-ui/react-popover';
import { toGregorian, toJalaali } from 'jalaali-js';
import { faNum } from '@/lib/format';
import '@css/components/jalali-datepicker.css';

/**
 * انتخاب‌گرِ تاریخِ شمسی بر پایهٔ jalali-persian-datepicker با Radix Popover.
 *
 * ورودی/خروجی به‌صورتِ رشتهٔ ISO 8601 (میلادی) است تا با بک‌اند سازگار
 * باشد؛ تبدیلِ به/از شمسی درون مولفه انجام می‌شود.
 */

interface JalaliDate { jy: number; jm: number; jd: number }

function isoToJalali(iso: string | null): JalaliDate | undefined {
  if (!iso) return undefined;
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return undefined;
  return toJalaali(date.getFullYear(), date.getMonth() + 1, date.getDate());
}

function jalaliToIso(j: JalaliDate | undefined): string | null {
  if (!j) return null;
  const g = toGregorian(j.jy, j.jm, j.jd);
  const date = new Date(g.gy, g.gm - 1, g.gd);
  return date.toISOString();
}

function pad(n: number): string {
  return String(n).padStart(2, '0');
}

export function JalaliDatePicker({ value, onChange, placeholder }: {
  value: string | null;
  onChange: (iso: string | null) => void;
  placeholder?: string;
}) {
  const [open, setOpen] = useState(false);
  const jalali = isoToJalali(value);
  const label = jalali
    ? `${faNum(jalali.jy)}/${faNum(pad(jalali.jm))}/${faNum(pad(jalali.jd))}`
    : (placeholder ?? 'انتخاب تاریخ');

  return (
    <Popover open={open} onOpenChange={setOpen}>
      <PopoverTrigger asChild>
        <button type="button" className={jalali ? 'jdp-trigger' : 'jdp-trigger placeholder'}>
          {label}
        </button>
      </PopoverTrigger>
      <PopoverContent className="jdp-popover" align="start" sideOffset={4}>
        <JalaliPersianDatePicker
          selected={jalali}
          onSelect={(picked) => {
            onChange(jalaliToIso(picked));
            setOpen(false);
          }}
        />
        {value ? (
          <button type="button" className="jdp-clear" onClick={() => { onChange(null); setOpen(false); }}>
            پاک‌کردنِ تاریخ
          </button>
        ) : null}
      </PopoverContent>
    </Popover>
  );
}
