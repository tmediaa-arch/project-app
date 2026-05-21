import type { ButtonHTMLAttributes, ReactNode } from 'react';

/**
 * دکمهٔ مشترک با حالتِ بارگذاری.
 *
 * - `loading={true}` خودکار disabled می‌کند، spinnerِ کوچک نشان می‌دهد و متنِ
 *   `loadingText` (یا «در حالِ پردازش…») را جایگزینِ children می‌کند.
 * - برای استفاده در کنارِ کلاس‌های موجود (`btn`، `btn primary`، `m-btn` و …)
 *   className قابلِ ترکیب است.
 */
interface Props extends ButtonHTMLAttributes<HTMLButtonElement> {
  loading?: boolean;
  loadingText?: string;
  variant?: 'primary' | 'default' | 'ghost' | 'danger';
  block?: boolean;
  icon?: ReactNode;
}

export function Button({
  loading = false,
  loadingText,
  variant = 'default',
  block = false,
  icon,
  children,
  disabled,
  className = '',
  type = 'button',
  ...rest
}: Props) {
  const variantClass = variant === 'primary' ? 'btn primary'
    : variant === 'danger' ? 'btn danger'
    : variant === 'ghost' ? 'btn-sm'
    : 'btn';
  const cls = [
    variantClass,
    block ? 'block' : '',
    loading ? 'is-loading' : '',
    className,
  ].filter(Boolean).join(' ');

  return (
    <button
      type={type}
      disabled={disabled || loading}
      className={cls}
      aria-busy={loading ? 'true' : undefined}
      {...rest}
    >
      {loading ? (
        <>
          <span className="btn-spinner" aria-hidden="true" />
          <span>{loadingText ?? 'در حالِ پردازش…'}</span>
        </>
      ) : (
        <>
          {icon}{children}
        </>
      )}
    </button>
  );
}
