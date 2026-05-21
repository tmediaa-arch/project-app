import { Suspense, lazy } from 'react';

interface Props {
  value: string;
  onChange: (v: string) => void;
  placeholder?: string;
  disabled?: boolean;
  minHeight?: number;
  compact?: boolean;
  bare?: boolean;
}

const LazyRichEditor = lazy(() => import('./RichEditorImpl').then((m) => ({ default: m.RichEditorImpl })));

/**
 * ویرایشگرِ متنِ غنی — wrapper روی CKEditor 5 با بارگذاریِ تنبل.
 *
 * بستهٔ ckeditor فقط زمانی بارگذاری می‌شود که این کامپوننت رندر شود.
 * هنگامِ بارگذاری، یک placeholder ساده نشان داده می‌شود.
 */
export function RichEditor(props: Props) {
  return (
    <Suspense fallback={
      <div style={{
        border: '1px solid var(--rule)', background: 'var(--paper-2)',
        padding: '10px 12px', minHeight: props.minHeight ?? 120,
        color: 'var(--ink-3)', fontSize: 13, fontFamily: 'var(--sans)',
      }}>
        در حالِ بارگذاریِ ویرایشگر…
      </div>
    }>
      <LazyRichEditor {...props} />
    </Suspense>
  );
}
