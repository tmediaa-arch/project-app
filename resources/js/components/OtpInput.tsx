import { useRef } from 'react';

interface OtpInputProps {
  value: string;
  onChange: (value: string) => void;
}

/** ورودیِ کدِ شش‌رقمی — شش خانه با پیمایشِ خودکار. */
export function OtpInput({ value, onChange }: OtpInputProps) {
  const refs = useRef<Array<HTMLInputElement | null>>([]);
  const cells = Array.from({ length: 6 }, (_, i) => value[i] ?? '');

  function setCell(index: number, char: string): void {
    const next = cells.slice();
    next[index] = char;
    onChange(next.join(''));
    if (char && index < 5) {
      refs.current[index + 1]?.focus();
    }
  }

  return (
    <div className="otp">
      {cells.map((cell, i) => (
        <input
          key={i}
          ref={(el) => {
            refs.current[i] = el;
          }}
          inputMode="numeric"
          maxLength={1}
          value={cell}
          onChange={(e) => setCell(i, e.target.value.replace(/\D/g, '').slice(-1))}
          onKeyDown={(e) => {
            if (e.key === 'Backspace' && !cells[i] && i > 0) {
              refs.current[i - 1]?.focus();
            }
          }}
        />
      ))}
    </div>
  );
}
