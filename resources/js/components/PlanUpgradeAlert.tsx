import { Icon } from '@/components/Icon';

interface Props {
  /** نامِ ویژگی به‌صورت قابل‌نمایش — مثلاً «گفتگوی پروژه». */
  feature: string;
  /** سطحِ پلنِ پیشنهادی برای ارتقا. */
  requiredPlan?: 'commercial' | 'advanced';
  /** کنش هنگامِ کلیک روی «ارتقا». اگر تنظیم نشود، فقط هشدار نمایش می‌دهد. */
  onUpgrade?: () => void;
  /** نمایشِ سبک‌تر (بدون border رنگی). */
  inline?: boolean;
}

/**
 * هشدارِ نیاز به ارتقای پلن — قابل‌استفاده در هرجا که یک ویژگی به پلنِ
 * بالاتر وابسته است.
 */
export function PlanUpgradeAlert({ feature, requiredPlan = 'commercial', onUpgrade, inline = false }: Props) {
  const planLabel = requiredPlan === 'advanced' ? 'پیشرفته' : 'تجاری';

  return (
    <div
      role="alert"
      className="plan-upgrade-alert"
      style={{
        padding: inline ? '8px 12px' : 16,
        border: inline ? '1px dashed var(--rule)' : `1px solid var(--accent)`,
        background: inline ? 'var(--paper-2)' : 'color-mix(in oklab, var(--accent) 8%, transparent)',
        display: 'flex', alignItems: 'center', gap: 11, color: 'var(--ink)',
        fontFamily: 'var(--sans)', fontSize: inline ? 12 : 13,
      }}
    >
      <Icon name="info" size={inline ? 14 : 18} />
      <div style={{ flex: 1, lineHeight: 1.7 }}>
        <b>{feature}</b> در پلنِ فعلی فعال نیست.
        <span style={{ color: 'var(--ink-3)', marginInlineStart: 6 }}>
          برای فعال‌سازی، پلنِ خود را به <b style={{ color: 'var(--accent-ink)' }}>{planLabel}</b> ارتقا دهید.
        </span>
      </div>
      {onUpgrade ? (
        <button className="btn primary" onClick={onUpgrade}>
          ارتقای پلن
        </button>
      ) : null}
    </div>
  );
}
