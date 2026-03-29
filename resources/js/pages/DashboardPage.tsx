import { useAuth } from '@/lib/auth';

const ROLE_LABELS: Record<string, string> = {
  owner: 'مالک میزکار',
  manager: 'مدیر',
  member: 'عضو عادی',
  guest: 'کاربر مهمان',
};

/** جانگهدارِ داشبورد — ماژول‌های بعدی روی همین پوسته ساخته می‌شوند. */
export function DashboardPage() {
  const { user, logout } = useAuth();

  return (
    <div className="ph-shell">
      <header className="ph-top">
        <span className="lg" />
        <span className="nm">میزیتو</span>
        <span className="sp" />
        <button className="btn-sm" onClick={() => void logout()}>
          خروج از حساب
        </button>
      </header>
      <div className="ph-body">
        <div className="ph-card">
          <h1>خوش آمدید، {user?.full_name}</h1>
          <p>احراز هویت با موفقیت انجام شد و نشست شما فعال است.</p>
          <div className="ph-meta">
            نقش: {user ? (ROLE_LABELS[user.role] ?? user.role) : '—'}
            <br />
            شماره همراه: {user?.mobile}
            <br />
            ماژول احراز هویت متصل شد — ماژول‌های بعدی روی همین پوسته ساخته می‌شوند.
          </div>
        </div>
      </div>
    </div>
  );
}
