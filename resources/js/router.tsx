import { lazy, Suspense, type ReactNode } from 'react';
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { useAuth } from '@/lib/auth';
import { AppShell } from '@/components/AppShell';
import { LoginPage } from '@/pages/auth/LoginPage';
import { TwoFactorPage } from '@/pages/auth/TwoFactorPage';
import { ForgotPasswordPage } from '@/pages/auth/ForgotPasswordPage';
import { AcceptInvitationPage } from '@/pages/auth/AcceptInvitationPage';
import { SignupPage } from '@/pages/auth/SignupPage';
import { ImpersonatePage } from '@/pages/auth/ImpersonatePage';
import { DashboardPage } from '@/pages/DashboardPage';
import { ProfilePage } from '@/pages/ProfilePage';
import { WorkspacePage } from '@/pages/WorkspacePage';
import { ProjectsListPage } from '@/pages/ProjectsListPage';
import { ProjectBoardPage } from '@/pages/ProjectBoardPage';
import { TasksPage } from '@/pages/TasksPage';
import { ChatPage } from '@/pages/ChatPage';
import { NotesPage } from '@/pages/NotesPage';
import { LettersPage } from '@/pages/LettersPage';
import { SecretariatPage } from '@/pages/SecretariatPage';
import { MeetingsPage } from '@/pages/MeetingsPage';
import { CrmPage } from '@/pages/CrmPage';
import { MonitoringPage } from '@/pages/MonitoringPage';
import { ImportPage } from '@/pages/ImportPage';
import { OnboardingPage } from '@/pages/OnboardingPage';

// تقویم با FullCalendar سنگین است؛ به‌صورتِ Lazy بارگذاری می‌شود.
const CalendarPage = lazy(() =>
  import('@/pages/CalendarPage').then((m) => ({ default: m.CalendarPage })),
);

function Loading() {
  return (
    <div className="screen-center">
      <div className="spinner" />
    </div>
  );
}

/** مسیرِ محافظت‌شده — تنها برای کاربرِ احرازشده. */
function RequireAuth({ children }: { children: ReactNode }) {
  const { status } = useAuth();
  if (status === 'loading') return <Loading />;
  if (status === 'guest') return <Navigate to="/login" replace />;
  return <>{children}</>;
}

/** مسیرِ مهمان — کاربرِ احرازشده به داشبورد هدایت می‌شود. */
function GuestOnly({ children }: { children: ReactNode }) {
  const { status } = useAuth();
  if (status === 'loading') return <Loading />;
  if (status === 'authed') return <Navigate to="/" replace />;
  return <>{children}</>;
}

export function AppRouter() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/login" element={<GuestOnly><LoginPage /></GuestOnly>} />
        <Route path="/two-factor" element={<GuestOnly><TwoFactorPage /></GuestOnly>} />
        <Route path="/forgot-password" element={<GuestOnly><ForgotPasswordPage /></GuestOnly>} />
        <Route path="/signup" element={<GuestOnly><SignupPage /></GuestOnly>} />
        <Route path="/invitations/:token" element={<AcceptInvitationPage />} />
        <Route path="/impersonate" element={<ImpersonatePage />} />

        <Route path="/onboarding" element={<RequireAuth><OnboardingPage /></RequireAuth>} />

        <Route element={<RequireAuth><AppShell /></RequireAuth>}>
          <Route index element={<DashboardPage />} />
          <Route path="profile" element={<ProfilePage />} />
          <Route path="chat" element={<ChatPage />} />
          <Route path="projects" element={<ProjectsListPage />} />
          <Route path="projects/:id" element={<ProjectBoardPage />} />
          <Route path="tasks" element={<TasksPage />} />
          <Route
            path="calendar"
            element={<Suspense fallback={<Loading />}><CalendarPage /></Suspense>}
          />
          <Route path="letters" element={<LettersPage />} />
          <Route path="secretariat" element={<SecretariatPage />} />
          <Route path="meetings" element={<MeetingsPage />} />
          <Route path="notes" element={<NotesPage />} />
          <Route path="crm" element={<CrmPage />} />
          <Route path="monitoring" element={<MonitoringPage />} />
          <Route path="import" element={<ImportPage />} />
          <Route path="settings" element={<WorkspacePage />} />
        </Route>

        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
