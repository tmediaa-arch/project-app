import '@css/components/skeleton.css';

/**
 * مولفهٔ بارگذاریِ استخوانی (shimmer).
 *
 * به‌جای نشان‌دادنِ متنِ «در حال بارگذاری…» یک نمای استخوانی از محتوا
 * نمایش می‌دهد تا چیدمان پایدار بماند.
 */
export function Skeleton({ width, height, className, style }: {
  width?: number | string;
  height?: number | string;
  className?: string;
  style?: React.CSSProperties;
}) {
  return (
    <span
      className={`sk${className ? ' ' + className : ''}`}
      style={{ width, height, ...style }}
      aria-hidden="true"
    />
  );
}

/** ردیف‌های استخوانیِ متعدد — مناسبِ فهرست‌ها. */
export function SkeletonRows({ count = 4, height = 36 }: { count?: number; height?: number }) {
  return (
    <div className="sk-rows" aria-busy="true">
      {Array.from({ length: count }).map((_, i) => (
        <Skeleton key={i} className="sk-block" height={height} />
      ))}
    </div>
  );
}

/** کارت‌های استخوانیِ متعدد — مناسبِ شبکه. */
export function SkeletonCards({ count = 3 }: { count?: number }) {
  return (
    <div className="sk-cards" aria-busy="true">
      {Array.from({ length: count }).map((_, i) => (
        <div className="sk-card" key={i}>
          <Skeleton className="sk-block" height={14} style={{ width: '60%' }} />
          <Skeleton className="sk-block" height={11} style={{ width: '40%' }} />
          <Skeleton className="sk-block" height={11} style={{ width: '80%' }} />
        </div>
      ))}
    </div>
  );
}
