import { lazy, Suspense, type ComponentType, type ReactNode } from 'react';
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { useAuth } from '@/lib/auth';
import { useIsMobile } from '@/lib/device';
import { AppShell } from '@/components/AppShell';
import { MobileShell } from '@/components/MobileShell';

// — Auth (مشترک desktop/mobile — صفحاتِ احراز هویت responsive هستند) —
import { LoginPage } from '@/pages/auth/LoginPage';
import { TwoFactorPage } from '@/pages/auth/TwoFactorPage';
import { ForgotPasswordPage } from '@/pages/auth/ForgotPasswordPage';
import { AcceptInvitationPage } from '@/pages/auth/AcceptInvitationPage';
import { SignupPage } from '@/pages/auth/SignupPage';
import { ImpersonatePage } from '@/pages/auth/ImpersonatePage';
import { OnboardingPage } from '@/pages/OnboardingPage';

// — Desktop pages —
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

// — Mobile pages —
import { MDashboardPage } from '@/pages/mobile/MDashboardPage';
import { MProfilePage } from '@/pages/mobile/MProfilePage';
import { MWorkspacePage } from '@/pages/mobile/MWorkspacePage';
import { MProjectsListPage } from '@/pages/mobile/MProjectsListPage';
import { MProjectBoardPage } from '@/pages/mobile/MProjectBoardPage';
import { MTasksPage } from '@/pages/mobile/MTasksPage';
import { MChatPage } from '@/pages/mobile/MChatPage';
import { MNotesPage } from '@/pages/mobile/MNotesPage';
import { MLettersPage } from '@/pages/mobile/MLettersPage';
import { MSecretariatPage } from '@/pages/mobile/MSecretariatPage';
import { MMeetingsPage } from '@/pages/mobile/MMeetingsPage';
import { MCrmPage } from '@/pages/mobile/MCrmPage';
import { MMonitoringPage } from '@/pages/mobile/MMonitoringPage';
import { MImportPage } from '@/pages/mobile/MImportPage';

// تقویم با FullCalendar سنگین است؛ به‌صورتِ Lazy بارگذاری می‌شود.
const CalendarPage = lazy(() =>
  import('@/pages/CalendarPage').then((m) => ({ default: m.CalendarPage })),
);
const MCalendarPage = lazy(() =>
  import('@/pages/mobile/MCalendarPage').then((m) => ({ default: m.MCalendarPage })),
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

/**
 * انتخابِ کامپوننتِ صفحه براساسِ کلاسِ دستگاه.
 *
 * استفاده: `<Picker desktop={DashboardPage} mobile={MDashboardPage} />`
 */
function Picker({ desktop: D, mobile: M }: {
  desktop: ComponentType;
  mobile: ComponentType;
}) {
  const isMobile = useIsMobile();
  return isMobile ? <M /> : <D />;
}

/** انتخابِ شِل — AppShell برای desktop/tablet، MobileShell برای موبایل. */
function ShellPicker() {
  const isMobile = useIsMobile();
  return isMobile ? <MobileShell /> : <AppShell />;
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

        <Route element={<RequireAuth><ShellPicker /></RequireAuth>}>
          <Route index element={<Picker desktop={DashboardPage} mobile={MDashboardPage} />} />
          <Route path="profile" element={<Picker desktop={ProfilePage} mobile={MProfilePage} />} />
          <Route path="chat" element={<Picker desktop={ChatPage} mobile={MChatPage} />} />
          <Route path="projects" element={<Picker desktop={ProjectsListPage} mobile={MProjectsListPage} />} />
          <Route path="projects/:id" element={<Picker desktop={ProjectBoardPage} mobile={MProjectBoardPage} />} />
          <Route path="tasks" element={<Picker desktop={TasksPage} mobile={MTasksPage} />} />
          <Route
            path="calendar"
            element={<Suspense fallback={<Loading />}><Picker desktop={CalendarPage} mobile={MCalendarPage} /></Suspense>}
          />
          <Route path="letters" element={<Picker desktop={LettersPage} mobile={MLettersPage} />} />
          <Route path="secretariat" element={<Picker desktop={SecretariatPage} mobile={MSecretariatPage} />} />
          <Route path="meetings" element={<Picker desktop={MeetingsPage} mobile={MMeetingsPage} />} />
          <Route path="notes" element={<Picker desktop={NotesPage} mobile={MNotesPage} />} />
          <Route path="crm" element={<Picker desktop={CrmPage} mobile={MCrmPage} />} />
          <Route path="monitoring" element={<Picker desktop={MonitoringPage} mobile={MMonitoringPage} />} />
          <Route path="import" element={<Picker desktop={ImportPage} mobile={MImportPage} />} />
          <Route path="settings" element={<Picker desktop={WorkspacePage} mobile={MWorkspacePage} />} />
        </Route>

        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
