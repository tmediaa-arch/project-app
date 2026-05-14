import { useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum } from '@/lib/format';

interface BillingSummary {
  plan?: { name: string; tier: number } | null;
  usage: { user_count: number; user_limit: number; storage_used_bytes: number; storage_quota_bytes: number };
}

interface Member { id: number; full_name: string; role: string; mobile: string }

function formatBytes(b: number): string {
  if (b < 1024 * 1024) return `${faNum((b / 1024).toFixed(0))} KB`;
  if (b < 1024 * 1024 * 1024) return `${faNum((b / 1048576).toFixed(1))} MB`;
  return `${faNum((b / 1073741824).toFixed(2))} GB`;
}

export function MWorkspacePage() {
  const t = useT();
  const [tab, setTab] = useState<'general' | 'members' | 'billing'>('general');
  const [billing, setBilling] = useState<BillingSummary | null>(null);
  const [members, setMembers] = useState<Member[] | null>(null);

  useEffect(() => {
    if (tab === 'billing' && billing === null) {
      api.get<Envelope<BillingSummary>>('/billing/summary')
        .then((r) => setBilling(r.data.data ?? null))
        .catch(() => setBilling(null));
    }
    if (tab === 'members' && members === null) {
      api.get<Envelope<Member[]>>('/workspace/members')
        .then((r) => setMembers(r.data.data ?? []))
        .catch(() => setMembers([]));
    }
  }, [tab, billing, members]);

  return (
    <>
      <div className="m-tabs anim-fade-up">
        <button className={tab === 'general' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('general')}>
          {t('workspace.tab_general')}
        </button>
        <button className={tab === 'members' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('members')}>
          {t('workspace.tab_members')}
        </button>
        <button className={tab === 'billing' ? 'm-tab on' : 'm-tab'} onClick={() => setTab('billing')}>
          {t('workspace.tab_billing')}
        </button>
      </div>

      <div className="anim-tab" key={tab}>
        {tab === 'general' ? (
          <div className="m-list">
            <div className="m-row">
              <span className="mr-ic"><Icon name="workspace" size={18} /></span>
              <div className="mr-x"><div className="mr-t">دامنه</div><div className="mr-s">{window.location.host}</div></div>
            </div>
            <div className="m-row">
              <span className="mr-ic"><Icon name="image" size={18} /></span>
              <div className="mr-x"><div className="mr-t">{t('workspace.tab_whitelabel')}</div></div>
              <Icon name="caret" size={14} />
            </div>
            <div className="m-row">
              <span className="mr-ic"><Icon name="settings" size={18} /></span>
              <div className="mr-x"><div className="mr-t">{t('workspace.tab_permissions')}</div></div>
              <Icon name="caret" size={14} />
            </div>
          </div>
        ) : null}

        {tab === 'members' ? (
          members === null ? <div style={{ padding: 14 }}><SkeletonRows count={4} height={56} /></div>
            : (
              <div className="m-list anim-stagger">
                {members.map((m) => (
                  <div className="m-row" key={m.id}>
                    <span className="mr-ic">{m.full_name.charAt(0)}</span>
                    <div className="mr-x">
                      <div className="mr-t">{m.full_name}</div>
                      <div className="mr-s">{m.mobile}</div>
                    </div>
                    <span className="mr-r">{
                      m.role === 'owner' ? t('workspace.role_owner')
                        : m.role === 'admin' ? t('workspace.role_admin')
                          : m.role === 'guest' ? t('workspace.role_guest')
                            : t('workspace.role_member')
                    }</span>
                  </div>
                ))}
              </div>
            )
        ) : null}

        {tab === 'billing' ? (
          billing === null ? <div style={{ padding: 14 }}><SkeletonRows count={3} height={56} /></div>
            : (
              <>
                <div className="m-pad anim-fade-up">
                  <div style={{ background: 'var(--accent-soft)', border: '1px solid color-mix(in oklch, var(--accent), transparent 72%)', padding: 14 }}>
                    <div style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--accent-ink)', textTransform: 'uppercase' }}>پلنِ فعلی</div>
                    <div style={{ fontSize: 18, fontWeight: 600, marginTop: 5 }}>{billing.plan?.name ?? '—'}</div>
                  </div>
                </div>

                <div className="m-section-h">{t('workspace.usage_users')}</div>
                <UsageBar used={billing.usage.user_count} total={billing.usage.user_limit} label={`${faNum(billing.usage.user_count)} از ${faNum(billing.usage.user_limit)}`} />

                <div className="m-section-h">{t('workspace.usage_storage')}</div>
                <UsageBar
                  used={billing.usage.storage_used_bytes}
                  total={billing.usage.storage_quota_bytes}
                  label={`${formatBytes(billing.usage.storage_used_bytes)} از ${formatBytes(billing.usage.storage_quota_bytes)}`}
                />
              </>
            )
        ) : null}
      </div>

      <div style={{ height: 24 }} />
    </>
  );
}

function UsageBar({ used, total, label }: { used: number; total: number; label: string }) {
  const pct = total > 0 ? Math.min(100, Math.round((used / total) * 100)) : 0;
  return (
    <div className="m-pad">
      <div style={{ fontSize: 12, color: 'var(--ink-2)', marginBottom: 6 }}>{label}</div>
      <div style={{ height: 8, background: 'var(--paper-sunk)', border: '1px solid var(--rule)', position: 'relative', overflow: 'hidden' }}>
        <div style={{
          position: 'absolute', inset: 0, insetInlineEnd: 'auto',
          width: `${pct}%`,
          background: pct > 80 ? 'var(--warn)' : 'var(--accent)',
          transition: 'width 600ms ease',
        }} />
      </div>
    </div>
  );
}
