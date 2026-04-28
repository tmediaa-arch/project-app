import { useCallback, useEffect, useState, type FormEvent } from 'react';
import { api, apiError, type Envelope } from '@/lib/api';
import { Icon } from '@/components/Icon';
import { SkeletonRows } from '@/components/Skeleton';
import { faNum, faRelative } from '@/lib/format';

interface ImportJob {
  id: number;
  type: string;
  status: 'pending' | 'processing' | 'completed' | 'failed';
  target_project_id: number | null;
  total_rows: number;
  processed_rows: number;
  success_count: number;
  error_count: number;
  errors: unknown;
  created_at: string | null;
}
interface ProjectOpt { id: number; title: string }

const TYPE_LABEL: Record<string, string> = {
  trello: 'بُرد ترلو', excel_tasks: 'وظایف از اکسل', csv_tasks: 'وظایف از CSV',
  excel_customers: 'مشتریان از اکسل',
};
const STATUS_LABEL: Record<string, string> = {
  pending: 'در صف', processing: 'در حال پردازش', completed: 'تکمیل‌شده', failed: 'ناموفق',
};
const TASK_TYPES = ['trello', 'excel_tasks', 'csv_tasks'];

export function ImportPage() {
  const [jobs, setJobs] = useState<ImportJob[] | null>(null);
  const [createOpen, setCreateOpen] = useState(false);
  const [denied, setDenied] = useState(false);
  const [toast, setToast] = useState('');

  function flash(text: string): void {
    setToast(text);
    window.setTimeout(() => setToast(''), 3000);
  }

  const load = useCallback(() => {
    api
      .get<Envelope<ImportJob[]>>('/imports')
      .then((r) => { setJobs(r.data.data ?? []); setDenied(false); })
      .catch((err) => {
        if (err?.response?.status === 403) setDenied(true);
        setJobs([]);
      });
  }, []);

  useEffect(load, [load]);

  return (
    <div className="pg">
      <div className="pg-head">
        <h1>ورود داده</h1>
        <div className="sub">مهاجرتِ داده از ترلو، اکسل و CSV — فقط برای مدیرِ میزکار</div>
      </div>

      {denied ? (
        <div className="anotice warn">ورودِ داده فقط برای مدیرِ میزکار در دسترس است.</div>
      ) : (
        <>
          <div className="pg-foot" style={{ marginBottom: 14 }}>
            <button className="btn" onClick={load}><Icon name="restore" size={12} /> بروزرسانی</button>
            <button className="btn primary" onClick={() => setCreateOpen(true)}>
              <Icon name="import" size={12} /> ورودِ جدید
            </button>
          </div>

          {jobs === null ? (
            <SkeletonRows count={4} height={46} />
          ) : jobs.length === 0 ? (
            <div className="dcard-empty">هنوز کارِ ورودی ثبت نشده است.</div>
          ) : (
            <div className="dtable">
              <div className="dth" style={{ gridTemplateColumns: '1fr 110px 1fr 130px' }}>
                <span>نوع</span><span>وضعیت</span><span>نتیجه</span><span>زمان</span>
              </div>
              {jobs.map((j) => (
                <div className="dtr" key={j.id} style={{ gridTemplateColumns: '1fr 110px 1fr 130px' }}>
                  <span>{TYPE_LABEL[j.type] ?? j.type}</span>
                  <span><span className={`crm-status ${j.status}`}>{STATUS_LABEL[j.status] ?? j.status}</span></span>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 10.5, color: 'var(--ink-3)' }}>
                    {j.total_rows > 0
                      ? `${faNum(j.processed_rows)}/${faNum(j.total_rows)} ردیف · ${faNum(j.success_count)} موفق · ${faNum(j.error_count)} خطا`
                      : '—'}
                  </span>
                  <span style={{ fontFamily: 'var(--mono)', fontSize: 10, color: 'var(--ink-3)' }}>
                    {faRelative(j.created_at)}
                  </span>
                </div>
              ))}
            </div>
          )}
        </>
      )}

      {createOpen ? (
        <NewImportModal
          onClose={() => setCreateOpen(false)}
          onCreated={() => { setCreateOpen(false); load(); flash('کارِ ورود ثبت شد و در صفِ پردازش است.'); }}
        />
      ) : null}
      {toast ? <div className="toast">{toast}</div> : null}
    </div>
  );
}

function NewImportModal({ onClose, onCreated }: { onClose: () => void; onCreated: () => void }) {
  const [type, setType] = useState('excel_tasks');
  const [file, setFile] = useState<File | null>(null);
  const [projects, setProjects] = useState<ProjectOpt[]>([]);
  const [projectId, setProjectId] = useState<number | ''>('');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  const needsProject = TASK_TYPES.includes(type);

  useEffect(() => {
    api.get<Envelope<ProjectOpt[]>>('/projects')
      .then((r) => setProjects(r.data.data ?? []))
      .catch(() => setProjects([]));
  }, []);

  async function submit(e: FormEvent): Promise<void> {
    e.preventDefault();
    setError('');
    if (!file) { setError('یک فایل انتخاب کنید.'); return; }
    setBusy(true);
    try {
      const fd = new FormData();
      fd.append('type', type);
      fd.append('file', file);
      if (needsProject && projectId) fd.append('target_project_id', String(projectId));
      await api.post('/imports', fd);
      onCreated();
    } catch (err) {
      setError(apiError(err));
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="mov" onClick={onClose}>
      <form className="mbox" style={{ width: 460 }} onClick={(e) => e.stopPropagation()} onSubmit={submit}>
        <div className="mbox-h"><h3>ورودِ دادهٔ جدید</h3></div>
        <div className="mbox-b">
          {error ? <div className="anotice warn">{error}</div> : null}
          <div className="fld"><label>نوع ورود</label>
            <select
              value={type}
              onChange={(e) => setType(e.target.value)}
              style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontFamily: 'var(--sans)', fontSize: 13 }}
            >
              <option value="trello">بُرد ترلو (JSON)</option>
              <option value="excel_tasks">وظایف از اکسل (XLSX)</option>
              <option value="csv_tasks">وظایف از CSV</option>
              <option value="excel_customers">مشتریان از اکسل (XLSX)</option>
            </select>
          </div>
          {needsProject ? (
            <div className="fld"><label>پروژهٔ مقصد</label>
              <select
                value={projectId}
                onChange={(e) => setProjectId(e.target.value ? Number(e.target.value) : '')}
                style={{ width: '100%', border: '1px solid var(--rule)', padding: '8px 10px', fontFamily: 'var(--sans)', fontSize: 13 }}
              >
                <option value="">— انتخاب پروژه —</option>
                {projects.map((p) => <option key={p.id} value={p.id}>{p.title}</option>)}
              </select>
            </div>
          ) : null}
          <div className="fld" style={{ marginBottom: 0 }}><label>فایلِ ورودی</label>
            <input
              type="file"
              accept=".json,.xlsx,.csv"
              onChange={(e) => setFile(e.target.files?.[0] ?? null)}
              style={{ width: '100%', fontFamily: 'var(--sans)', fontSize: 12 }}
            />
            <div className="hint">حداکثرِ حجمِ فایل ۱۰ مگابایت. تاریخ‌ها میلادی با جداکنندهٔ «-».</div>
          </div>
        </div>
        <div className="mbox-f">
          <button type="button" className="btn" onClick={onClose}>انصراف</button>
          <button type="submit" className="btn primary" disabled={busy || !file}>
            {busy ? 'در حال آپلود…' : 'ثبت و پردازش'}
          </button>
        </div>
      </form>
    </div>
  );
}
