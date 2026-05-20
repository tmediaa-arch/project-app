import type { ReactNode } from 'react';
import '@css/components/animations.css';

interface AuthShellProps {
  pre: string;
  title: string;
  desc?: string;
  stepper?: ReactNode;
  children: ReactNode;
  footer?: ReactNode;
  wide?: boolean;
}

/** پوستهٔ مشترکِ صفحه‌های احراز هویت — کارتِ متمرکز با هدرِ برند. */
export function AuthShell({ pre, title, desc, stepper, children, footer, wide }: AuthShellProps) {
  return (
    <div className="auth-wrap">
      <div className={wide ? 'acard wide' : 'acard'}>
        <div className="abrand">
          <span className="lg" />
          <span className="nm">
            مدیریت پروژه تدبیر<span className="lt">MZ</span>
          </span>
          <span className="pre">{pre}</span>
        </div>
        {stepper}
        <div className="ahead">
          <h2>{title}</h2>
          {desc ? <p>{desc}</p> : null}
        </div>
        {children}
        {footer ? <div className="afoot">{footer}</div> : null}
      </div>
    </div>
  );
}

/** نوارِ مرحله‌ایِ ویزارد (بازیابی رمز، ثبت‌نام). */
export function Stepper({ total, current }: { total: number; current: number }) {
  return (
    <div className="astep">
      {Array.from({ length: total }, (_, i) => {
        const n = i + 1;
        const cls = n < current ? 'sd done' : n === current ? 'sd on' : 'sd';
        return <span key={n} className={cls} />;
      })}
    </div>
  );
}
