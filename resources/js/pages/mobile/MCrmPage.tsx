import { useCallback, useEffect, useState } from 'react';
import { api, type Envelope } from '@/lib/api';
import { useT } from '@/lib/i18n';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faRelative } from '@/lib/format';

interface CustomerFile {
  id: number;
  title: string;
  description?: string | null;
  status?: string;
  created_at: string | null;
  members_count?: number;
}

export function MCrmPage() {
  const t = useT();
  const [list, setList] = useState<CustomerFile[] | null>(null);
  const [search, setSearch] = useState('');

  const load = useCallback(() => {
    setList(null);
    api.get<Envelope<CustomerFile[]>>('/customer-files', { params: { search: search || undefined } })
      .then((r) => setList(r.data.data ?? []))
      .catch(() => setList([]));
  }, [search]);

  useEffect(() => {
    const t = window.setTimeout(load, search ? 300 : 0);
    return () => window.clearTimeout(t);
  }, [load, search]);

  return (
    <>
      <div className="m-field anim-fade-up">
        <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder={t('common.search')} />
      </div>

      {list === null ? (
        <div style={{ padding: 14 }}><SkeletonRows count={5} height={56} /></div>
      ) : list.length === 0 ? (
        <div className="m-empty"><span className="ie"><Icon name="crm" size={22} /></span>{t('common.empty')}</div>
      ) : (
        <div className="m-list anim-stagger">
          {list.map((c) => (
            <div className="m-row" key={c.id}>
              <span className="mr-ic" style={{ background: 'var(--accent-soft)', color: 'var(--accent-ink)', borderColor: 'transparent' }}>
                <Icon name="user" size={18} />
              </span>
              <div className="mr-x">
                <div className="mr-t">{c.title}</div>
                <div className="mr-s">{c.description ?? '—'}</div>
              </div>
              <span className="mr-r">{faRelative(c.created_at)}</span>
            </div>
          ))}
        </div>
      )}

      <div style={{ height: 80 }} />
      <button className="m-fab" aria-label={t('crm.new_file')}><Icon name="plus" size={22} /></button>
    </>
  );
}
