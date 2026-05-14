import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface ImportJob {
  id: number;
  type: 'trello' | 'excel_tasks' | 'csv_tasks' | 'excel_customers';
  status: 'pending' | 'processing' | 'done' | 'failed';
  rows_total?: number;
  rows_imported?: number;
  created_at: string | null;
}

const TYPE_LABEL: Record<ImportJob['type'], string> = {
  trello: 'Trello',
  excel_tasks: 'وظایف (Excel)',
  csv_tasks: 'وظایف (CSV)',
  excel_customers: 'مشتریان (Excel)',
};

export function MImportPage() {
  const t = useT();
  const [jobs, setJobs] = useState<ImportJob[] | null>(null);

  const load = useCallback(() => {
    setJobs(null);
    api.get<Envelope<ImportJob[]>>('/imports')
      .then((r) => setJobs(r.data.data ?? []))
      .catch(() => setJobs([]));
  }, []);

  useEffect(load, [load]);

  return (
    <>
      <div className="m-pad anim-fade-up">
        <div style={{ background: 'var(--accent-soft)', border: '1px solid color-mix(in oklch, var(--accent), transparent 72%)', padding: 14, fontSize: 12, lineHeight: 1.75, color: 'var(--accent-ink)' }}>
          <Icon name="info" size={14} /> برای آپلودِ فایل و wizard ورودِ داده، از نسخهٔ دکستاپ استفاده کنید.
        </div>
      </div>

      <div className="m-section-h">جریان‌های ورود</div>
      {jobs === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={3} height={56} /></div>
      ) : jobs.length === 0 ? (
        <div className="m-empty"><span className="ie"><Icon name="import" size={22} /></span>{t('common.empty')}</div>
      ) : (
        <div className="m-list anim-stagger">
          {jobs.map((j) => (
            <div className="m-row" key={j.id}>
              <span className="mr-ic"><Icon name="import" size={18} /></span>
              <div className="mr-x">
                <div className="mr-t">{TYPE_LABEL[j.type]}</div>
                <div className="mr-s">{faRelative(j.created_at)}</div>
              </div>
              <span className="m-chip" style={{
                background: j.status === 'done' ? 'var(--ok-soft)' : j.status === 'failed' ? 'var(--warn-soft)' : 'var(--paper-2)',
                color: j.status === 'done' ? 'oklch(0.40 0.10 150)' : j.status === 'failed' ? 'var(--warn)' : 'var(--ink-3)',
                fontSize: 10, padding: '2px 8px',
              }}>
                {j.status === 'done' ? 'تمام' : j.status === 'failed' ? 'خطا' : j.status === 'processing' ? 'در حالِ اجرا' : 'در انتظار'}
              </span>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 24 }} />
    </>
  );
}
