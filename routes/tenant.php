<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BoardController;
use App\Http\Controllers\Api\V1\CalendarController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\CustomerFileController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\GanttController;
use App\Http\Controllers\Api\V1\ImportController;
use App\Http\Controllers\Api\V1\LetterController;
use App\Http\Controllers\Api\V1\MeetingController;
use App\Http\Controllers\Api\V1\MemberController;
use App\Http\Controllers\Api\V1\MentionController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\MonitoringController;
use App\Http\Controllers\Api\V1\NoteController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\PollController;
use App\Http\Controllers\Api\V1\PositionController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\ProjectGroupController;
use App\Http\Controllers\Api\V1\SecretariatController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\WorkspaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| مسیرهای مستأجر — اپلیکیشن مشتری
|--------------------------------------------------------------------------
|
| این مسیرها روی دامنهٔ هر مستأجر اجرا می‌شوند. Middlewareِ Stancl پیش از
| اجرا، مستأجر را از روی دامنه شناسایی و اتصالِ پایگاه‌داده را سوییچ می‌کند.
| APIِ نسخهٔ ۱ مصرف‌کنندهٔ فرانت‌اندِ SPA است و با JWT احراز هویت می‌شود.
|
*/

Route::prefix('api/v1')
    ->middleware([
        'api',
        InitializeTenancyByDomain::class,
        PreventAccessFromCentralDomains::class,
    ])
    ->group(function (): void {

        // ---- ترجمه‌ها — عمومی، بدونِ احراز ----
        Route::get('translations/{locale?}', [\App\Http\Controllers\Api\V1\TranslationController::class, 'show']);
        Route::get('locales', [\App\Http\Controllers\Api\V1\TranslationController::class, 'locales']);

        // ---- احراز هویت — مسیرهای عمومی ----
        Route::prefix('auth')->group(function (): void {
            Route::post('login', [AuthController::class, 'login']);
            Route::post('two-factor', [AuthController::class, 'twoFactor']);
            Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
            Route::post('reset-password', [AuthController::class, 'resetPassword']);
            Route::post('resend-otp', [AuthController::class, 'resendOtp']);
            Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
            Route::post('signup/start', [AuthController::class, 'signupStart']);
            Route::post('signup/verify', [AuthController::class, 'signupVerify']);
            Route::post('signup/complete', [AuthController::class, 'signupComplete']);
            Route::post('signup/invite-coworkers', [AuthController::class, 'signupInviteCoworkers']);
            Route::post('impersonate', [AuthController::class, 'impersonate']);
            Route::get('invitations/{token}', [AuthController::class, 'showInvitation']);
            Route::post('invitations/{token}/accept', [AuthController::class, 'acceptInvitation']);
        });

        // ---- مسیرهای محافظت‌شده — نیازمندِ توکنِ معتبرِ همین مستأجر ----
        Route::middleware(['auth:api', 'tenant.token'])->group(function (): void {

            // احراز هویت — مسیرهای محافظت‌شده
            Route::prefix('auth')->group(function (): void {
                Route::get('me', [AuthController::class, 'me']);
                Route::post('refresh', [AuthController::class, 'refresh']);
                Route::post('logout', [AuthController::class, 'logout']);
            });

            // احرازِ کانال‌های WebSocket (چتِ بی‌درنگ) — با JWT و در بسترِ مستأجر.
            Route::post('broadcasting/auth', fn (Request $request) => Broadcast::auth($request));

            // پروفایل و اکانت
            Route::prefix('profile')->group(function (): void {
                Route::get('/', [ProfileController::class, 'show']);
                Route::put('/', [ProfileController::class, 'update']);
                Route::put('password', [ProfileController::class, 'changePassword']);
                Route::post('avatar', [ProfileController::class, 'updateAvatar']);
                Route::delete('avatar', [ProfileController::class, 'deleteAvatar']);
                Route::put('two-factor', [ProfileController::class, 'toggleTwoFactor']);
                Route::get('login-history', [ProfileController::class, 'loginHistory']);
                Route::get('sessions', [ProfileController::class, 'sessions']);
                Route::delete('sessions/{session}', [ProfileController::class, 'destroySession']);
                Route::post('mobile/request', [ProfileController::class, 'requestMobileChange']);
                Route::post('mobile/confirm', [ProfileController::class, 'confirmMobileChange']);
            });

            // میزکار
            Route::prefix('workspace')->group(function (): void {
                Route::get('/', [WorkspaceController::class, 'show']);
                Route::put('/', [WorkspaceController::class, 'update']);
                Route::post('transfer-ownership', [WorkspaceController::class, 'transferOwnership']);
                Route::delete('/', [WorkspaceController::class, 'delete']);
                Route::post('substitution', [WorkspaceController::class, 'substitution']);
                Route::get('members', [WorkspaceController::class, 'members']);
                Route::get('positions', [WorkspaceController::class, 'positions']);
                Route::get('plan', [WorkspaceController::class, 'plan']);
            });

            // میزکارهای کاربر — چند-میزکاری (#1)
            Route::get('workspaces/mine', [\App\Http\Controllers\Api\V1\WorkspaceSwitcherController::class, 'mine']);
            Route::post('workspaces/switch', [\App\Http\Controllers\Api\V1\WorkspaceSwitcherController::class, 'switch']);

            // صورت‌حسابِ میزکار — فقط مالک.
            Route::prefix('billing')->group(function (): void {
                Route::get('summary', [\App\Http\Controllers\Api\V1\BillingController::class, 'summary']);
                Route::get('invoices', [\App\Http\Controllers\Api\V1\BillingController::class, 'invoices']);
                Route::get('payments', [\App\Http\Controllers\Api\V1\BillingController::class, 'payments']);
                Route::post('upgrade-request', [\App\Http\Controllers\Api\V1\BillingController::class, 'requestUpgrade']);
            });

            // بارگذاریِ تصاویرِ متفرقه (لوگو، favicon، آواتار)
            Route::post('uploads', [\App\Http\Controllers\Api\V1\UploadController::class, 'store']);

            // مدیریتِ اعضا
            Route::prefix('members')->group(function (): void {
                Route::post('invite', [MemberController::class, 'invite']);
                Route::get('removed', [MemberController::class, 'removed']);
                Route::put('{user}/role', [MemberController::class, 'updateRole']);
                Route::delete('{user}', [MemberController::class, 'remove']);
                Route::post('{user}/restore', [MemberController::class, 'restore']);
                Route::post('{user}/permissions', [MemberController::class, 'grantPermission']);
                Route::delete('{user}/permissions', [MemberController::class, 'revokePermission']);
            });

            // سمت‌های سازمانی
            Route::get('positions', [PositionController::class, 'index']);
            Route::post('positions', [PositionController::class, 'store']);
            Route::put('positions/{position}', [PositionController::class, 'update']);
            Route::delete('positions/{position}', [PositionController::class, 'destroy']);

            // داشبورد
            Route::get('dashboard', [DashboardController::class, 'index']);
            Route::get('dashboard/nav-counts', [DashboardController::class, 'navCounts']);
            Route::get('search', [\App\Http\Controllers\Api\V1\SearchController::class, 'index']);

            // پرینت PDF — فارسی RTL با dompdf
            Route::get('print/tasks/{task}', [\App\Http\Controllers\Api\V1\PrintController::class, 'task']);
            Route::get('print/daily-done', [\App\Http\Controllers\Api\V1\PrintController::class, 'dailyDone']);
            Route::get('print/letters/{letter}', [\App\Http\Controllers\Api\V1\PrintController::class, 'letter']);
            Route::get('print/meetings/{meeting}', [\App\Http\Controllers\Api\V1\PrintController::class, 'meeting']);
            Route::get('print/customer-files/{customerFile}', [\App\Http\Controllers\Api\V1\PrintController::class, 'customerFile']);
            Route::get('print/projects/{project}/monitoring', [\App\Http\Controllers\Api\V1\PrintController::class, 'projectMonitoring']);
            Route::get('print/polls/{poll}', [\App\Http\Controllers\Api\V1\PrintController::class, 'poll']);

            // تقویم — رویدادهای وظایف و صورتجلسه‌ها در بازهٔ زمانی.
            Route::get('calendar', [CalendarController::class, 'index']);
            Route::get('calendar/holidays', [CalendarController::class, 'holidays']);
            Route::post('feedback', [\App\Http\Controllers\Api\V1\FeedbackController::class, 'store']);

            // پروژه‌ها
            Route::get('projects', [ProjectController::class, 'index']);
            Route::post('projects', [ProjectController::class, 'store']);
            Route::get('projects/{project}', [ProjectController::class, 'show']);
            Route::put('projects/{project}', [ProjectController::class, 'update']);
            Route::post('projects/{project}/archive', [ProjectController::class, 'archive']);
            Route::post('projects/{project}/enable-chat', [ProjectController::class, 'enableChat']);
            Route::get('projects/{project}/files', [ProjectController::class, 'files']);
            Route::post('projects/{project}/members', [ProjectController::class, 'addMember']);
            Route::delete('projects/{project}/members/{user}', [ProjectController::class, 'removeMember']);
            Route::post('projects/{project}/copy', [ProjectController::class, 'copy']);
            Route::get('projects/{project}/members', [ProjectController::class, 'members']);
            Route::post('projects/{project}/pin', [ProjectController::class, 'pin']);
            Route::delete('projects/{project}/pin', [ProjectController::class, 'unpin']);

            // بُردِ پروژه
            Route::get('projects/{project}/board', [BoardController::class, 'show']);
            Route::post('projects/{project}/board/columns', [BoardController::class, 'storeColumn']);
            Route::post('projects/{project}/board/columns/from-template', [BoardController::class, 'storeColumnsFromTemplate']);
            Route::post('projects/{project}/board/columns/reorder', [BoardController::class, 'reorderColumns']);
            Route::put('projects/{project}/board/columns/{column}', [BoardController::class, 'updateColumn']);
            Route::delete('projects/{project}/board/columns/{column}', [BoardController::class, 'destroyColumn']);

            // گانتِ پروژه — نیازمندِ پلنِ دارای ویژگیِ gantt.
            Route::middleware('plan.feature:gantt')->group(function (): void {
                Route::get('projects/{project}/gantt', [GanttController::class, 'show']);
                Route::post('projects/{project}/gantt/phases', [GanttController::class, 'storePhase']);
                Route::post('projects/{project}/gantt/phases/reorder', [GanttController::class, 'reorderPhases']);
                Route::delete('projects/{project}/gantt/phases/{phase}', [GanttController::class, 'destroyPhase']);
                Route::put('projects/{project}/gantt/tasks/{task}', [GanttController::class, 'rescheduleTask']);
                Route::post('projects/{project}/gantt/dependencies', [GanttController::class, 'storeDependency']);
                Route::delete('projects/{project}/gantt/dependencies/{dependency}', [GanttController::class, 'destroyDependency']);
            });

            // گروه‌بندیِ پروژه‌ها
            Route::get('project-groups', [ProjectGroupController::class, 'index']);
            Route::post('project-groups', [ProjectGroupController::class, 'store']);
            Route::delete('project-groups/{projectGroup}', [ProjectGroupController::class, 'destroy']);
            Route::post('project-groups/{projectGroup}/projects', [ProjectGroupController::class, 'attach']);
            Route::delete('project-groups/{projectGroup}/projects/{project}', [ProjectGroupController::class, 'detach']);

            // وظایف
            Route::get('tasks', [TaskController::class, 'index']);
            Route::post('tasks', [TaskController::class, 'store']);
            Route::get('tasks/{task}', [TaskController::class, 'show']);
            Route::put('tasks/{task}', [TaskController::class, 'update']);
            Route::delete('tasks/{task}', [TaskController::class, 'destroy']);
            Route::post('tasks/{task}/complete', [TaskController::class, 'complete']);
            Route::post('tasks/{task}/assignees', [TaskController::class, 'assign']);
            Route::delete('tasks/{task}/assignees/{user}', [TaskController::class, 'unassign']);
            Route::post('tasks/{task}/reopen', [TaskController::class, 'reopen']);
            Route::post('tasks/{task}/save-as-template', [TaskController::class, 'saveAsTemplate']);
            Route::get('tasks/{task}/history', [TaskController::class, 'history']);
            Route::get('task-templates', [TaskController::class, 'templates']);
            Route::get('tasks/{task}/reports', [TaskController::class, 'reports']);
            Route::post('tasks/{task}/reports', [TaskController::class, 'addReport']);
            Route::get('tasks/{task}/checklist', [TaskController::class, 'checklist']);
            Route::post('tasks/{task}/checklist', [TaskController::class, 'addChecklistItem']);
            Route::put('tasks/{task}/checklist/{item}', [TaskController::class, 'toggleChecklistItem']);
            Route::post('tasks/{task}/recurrence', [TaskController::class, 'setRecurrence']);
            Route::delete('tasks/{task}/recurrence', [TaskController::class, 'clearRecurrence']);

            // گفتگوها و پیام‌ها
            Route::get('conversations', [ConversationController::class, 'index']);
            Route::post('conversations', [ConversationController::class, 'store']);
            Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
            Route::put('conversations/{conversation}', [ConversationController::class, 'update']);
            Route::get('conversations/{conversation}/attachments', [ConversationController::class, 'attachments']);
            Route::put('conversations/{conversation}/notifications', [ConversationController::class, 'setNotifications']);
            Route::post('conversations/{conversation}/members', [ConversationController::class, 'addMember']);
            Route::put('conversations/{conversation}/members/{user}/role', [ConversationController::class, 'setMemberRole']);
            Route::delete('conversations/{conversation}/members/{user}', [ConversationController::class, 'removeMember']);
            Route::post('conversations/{conversation}/call', [ConversationController::class, 'call']);
            Route::get('conversations/{conversation}/messages', [MessageController::class, 'index']);
            Route::post('conversations/{conversation}/messages', [MessageController::class, 'store']);
            Route::post('conversations/{conversation}/voice', [MessageController::class, 'storeVoice']);
            Route::post('conversations/{conversation}/attachments', [MessageController::class, 'storeAttachment']);
            Route::put('conversations/{conversation}/messages/{message}', [MessageController::class, 'update']);
            Route::delete('conversations/{conversation}/messages/{message}', [MessageController::class, 'destroy']);
            Route::post('conversations/{conversation}/messages/{message}/read', [MessageController::class, 'markRead']);
            Route::post('conversations/{conversation}/messages/{message}/pin', [MessageController::class, 'pin']);
            Route::delete('conversations/{conversation}/pin', [MessageController::class, 'unpin']);
            Route::post('conversations/{conversation}/messages/{message}/to-task', [MessageController::class, 'toTask']);

            // نظرسنجی
            Route::get('polls', [PollController::class, 'index']);
            Route::post('polls', [PollController::class, 'store']);
            Route::get('polls/{poll}', [PollController::class, 'show']);
            Route::post('polls/{poll}/vote', [PollController::class, 'vote']);
            Route::post('polls/{poll}/close', [PollController::class, 'close']);

            // جلسات و صورتجلسه
            Route::get('meetings', [MeetingController::class, 'index']);
            Route::post('meetings', [MeetingController::class, 'store']);
            Route::get('meetings/{meetingMinute}', [MeetingController::class, 'show']);
            Route::put('meetings/{meetingMinute}', [MeetingController::class, 'update']);
            Route::post('meetings/{meetingMinute}/resolutions', [MeetingController::class, 'addResolution']);
            Route::post('meetings/{meetingMinute}/reports', [MeetingController::class, 'addReport']);
            Route::post('meetings/{meetingMinute}/participants', [MeetingController::class, 'addParticipant']);
            Route::delete('meetings/{meetingMinute}/participants/{participant}', [MeetingController::class, 'removeParticipant']);
            Route::put('meetings/{meetingMinute}/participants/{participant}/attendance', [MeetingController::class, 'setAttendance']);
            Route::post('meetings/{meetingMinute}/participants/{participant}/sign', [MeetingController::class, 'sign']);
            Route::post('meetings/{meetingMinute}/send-for-signature', [MeetingController::class, 'sendForSignature']);
            Route::post('meetings/{meetingMinute}/sms', [MeetingController::class, 'sendSms']);
            // جلسهٔ آنلاین — نیازمندِ پلنِ دارای ویژگیِ online_meeting.
            Route::middleware('plan.feature:online_meeting')->group(function (): void {
                Route::post('online-meetings', [MeetingController::class, 'startOnline']);
                Route::delete('online-meetings/{onlineMeeting}', [MeetingController::class, 'cancelOnline']);
            });

            // نامه‌ها و مکاتبات — مهمان به این بخش دسترسی ندارد (§۶.۶).
            Route::middleware('not-guest')->group(function (): void {
                Route::get('letters', [LetterController::class, 'index']);
                Route::post('letters', [LetterController::class, 'store']);
                Route::get('letters/{letter}', [LetterController::class, 'show']);
                Route::post('letters/{letter}/reply', [LetterController::class, 'reply']);
                Route::post('letters/{letter}/forward', [LetterController::class, 'forward']);
                Route::post('letters/{letter}/paraphs', [LetterController::class, 'addParaph']);
                Route::post('letters/{letter}/archive', [LetterController::class, 'archive']);

                // ضمیمه‌ها (فایل + وظیفهٔ پیگیری) — F-LET-1
                Route::get('letters/{letter}/attachments', [LetterController::class, 'attachments']);
                Route::post('letters/{letter}/attachments', [LetterController::class, 'storeAttachment']);
                Route::post('letters/{letter}/link-task', [LetterController::class, 'linkTask']);
                Route::delete('letters/{letter}/attachments/{attachment}', [LetterController::class, 'destroyAttachment']);

                // دبیرخانه — ثبت و شماره‌گذاریِ نامه‌ها (نیازمندِ ویژگیِ secretariat).
                Route::middleware('plan.feature:secretariat')->group(function (): void {
                    Route::get('secretariat', [SecretariatController::class, 'index']);
                    Route::get('secretariat/stats', [SecretariatController::class, 'stats']);
                    Route::get('secretariat/series', [SecretariatController::class, 'series']);
                    Route::post('secretariat/series', [SecretariatController::class, 'storeSeries']);
                    Route::post('secretariat/register', [SecretariatController::class, 'register']);
                });
            });

            // یادداشت‌ها
            Route::get('notes', [NoteController::class, 'index']);
            Route::post('notes', [NoteController::class, 'store']);
            Route::get('notes/{note}', [NoteController::class, 'show']);
            Route::put('notes/{note}', [NoteController::class, 'update']);
            Route::delete('notes/{note}', [NoteController::class, 'destroy']);
            Route::post('notes/{note}/archive', [NoteController::class, 'archive']);
            Route::post('notes/{note}/restore', [NoteController::class, 'restore']);
            Route::post('notes/{note}/checklist', [NoteController::class, 'addChecklistItem']);
            Route::put('notes/{note}/checklist/{item}', [NoteController::class, 'updateChecklistItem']);
            Route::delete('notes/{note}/checklist/{item}', [NoteController::class, 'deleteChecklistItem']);
            Route::post('notes/{note}/image', [NoteController::class, 'uploadImage']);
            Route::delete('notes/{note}/image', [NoteController::class, 'removeImage']);
            Route::post('notes/{note}/labels', [NoteController::class, 'attachLabel']);
            Route::delete('notes/{note}/labels/{label}', [NoteController::class, 'detachLabel']);
            Route::get('note-labels', [NoteController::class, 'listLabels']);
            Route::post('note-labels', [NoteController::class, 'storeLabel']);
            Route::delete('note-labels/{label}', [NoteController::class, 'destroyLabel']);

            // پروندهٔ مشتریان (CRM)
            // پروندهٔ مشتری — مهمان به CRM دسترسی ندارد (§۶.۶).
            Route::middleware('not-guest')->group(function (): void {
                // برچسب‌های پرونده (سراسری در میزکار) — پیش از مسیرهای پرونده تا با
                // {customerFile} اشتباه نشود.
                Route::get('customer-files-labels', [CustomerFileController::class, 'labels']);
                Route::post('customer-files-labels', [CustomerFileController::class, 'storeLabel']);
                Route::put('customer-files-labels/{label}', [CustomerFileController::class, 'updateLabel']);
                Route::delete('customer-files-labels/{label}', [CustomerFileController::class, 'destroyLabel']);

                Route::get('customer-files', [CustomerFileController::class, 'index']);
                Route::post('customer-files', [CustomerFileController::class, 'store']);
                Route::get('customer-files/{customerFile}', [CustomerFileController::class, 'show']);
                Route::put('customer-files/{customerFile}', [CustomerFileController::class, 'update']);
                Route::delete('customer-files/{customerFile}', [CustomerFileController::class, 'destroy']);
                Route::get('customer-files/{customerFile}/call-reports', [CustomerFileController::class, 'callReports']);
                Route::post('customer-files/{customerFile}/call-reports', [CustomerFileController::class, 'storeCallReport']);
                Route::post('customer-files/{customerFile}/call-reports/{callId}/to-task', [CustomerFileController::class, 'callToTask']);
                Route::post('customer-files/{customerFile}/opportunities/{opportunityId}/attachments', [CustomerFileController::class, 'attachToOpportunity']);
                Route::post('customer-files/{customerFile}/financial-documents/{documentId}/attachments', [CustomerFileController::class, 'attachToFinancialDocument']);
                Route::post('customer-files/{customerFile}/financial-documents/{documentId}/void', [CustomerFileController::class, 'voidFinancialDocument']);
                Route::post('customer-files/{customerFile}/tasks/{taskId}/copy', [CustomerFileController::class, 'copyTask']);
                Route::get('crm/overdue-financial', [CustomerFileController::class, 'overdueFinancialDocs']);
                Route::get('crm/financial-yearly', [CustomerFileController::class, 'financialYearly']);
                Route::get('crm/income-forecast', [CustomerFileController::class, 'incomeForecast']);
                Route::get('customer-files/{customerFile}/opportunities', [CustomerFileController::class, 'opportunities']);
                Route::post('customer-files/{customerFile}/opportunities', [CustomerFileController::class, 'storeOpportunity']);
                // ماژولِ مالیِ CRM — نیازمندِ ویژگیِ crm_finance.
                Route::middleware('plan.feature:crm_finance')->group(function (): void {
                    Route::get('customer-files/{customerFile}/financial-documents', [CustomerFileController::class, 'financialDocuments']);
                    Route::post('customer-files/{customerFile}/financial-documents', [CustomerFileController::class, 'storeFinancialDocument']);
                });
                Route::post('customer-files/{customerFile}/phone-numbers', [CustomerFileController::class, 'addPhone']);
                Route::delete('customer-files/{customerFile}/phone-numbers/{phone}', [CustomerFileController::class, 'deletePhone']);
                Route::post('customer-files/{customerFile}/representatives', [CustomerFileController::class, 'addRepresentative']);
                Route::delete('customer-files/{customerFile}/representatives/{representative}', [CustomerFileController::class, 'deleteRepresentative']);
                Route::post('customer-files/{customerFile}/labels', [CustomerFileController::class, 'attachLabel']);
                Route::delete('customer-files/{customerFile}/labels/{label}', [CustomerFileController::class, 'detachLabel']);
            });

            // ورود داده
            // ورود داده — مهمان دسترسی ندارد.
            Route::middleware('not-guest')->group(function (): void {
                Route::get('imports', [ImportController::class, 'index']);
                Route::post('imports', [ImportController::class, 'store']);
                Route::get('imports/{importJob}', [ImportController::class, 'show']);
            });

            // مانیتورینگ تیم — مهمان دسترسی ندارد و پلن باید ویژگیِ monitoring را داشته باشد.
            Route::prefix('monitoring')->middleware(['not-guest', 'plan.feature:monitoring'])->group(function (): void {
                Route::get('overview', [MonitoringController::class, 'overview']);
                Route::get('members', [MonitoringController::class, 'members']);
                Route::get('members/{user}', [MonitoringController::class, 'memberDetail']);
                Route::get('projects', [MonitoringController::class, 'projects']);
                Route::get('tasks', [MonitoringController::class, 'tasks']);
                Route::get('customers', [MonitoringController::class, 'customers']);
                Route::get('meetings', [MonitoringController::class, 'meetings']);
                Route::get('chart', [MonitoringController::class, 'chart']);
                Route::get('tasks-donut', [MonitoringController::class, 'tasksDonut']);
                Route::get('projects-by-group', [MonitoringController::class, 'projectsByGroup']);

                // تحلیلگر (Analyzer) — F-MON-7..10
                Route::get('analyzer/drill-down', [MonitoringController::class, 'analyzerDrillDown']);
                Route::get('analyzer/work-progress', [MonitoringController::class, 'analyzerWorkProgress']);
                Route::get('analyzer/deadlines', [MonitoringController::class, 'analyzerDeadlines']);
                Route::get('analyzer/time-to-resolve', [MonitoringController::class, 'analyzerTimeToResolve']);
            });

            // دستیار و منشن‌ها
            Route::get('mentions', [MentionController::class, 'index']);
            Route::get('mentions/unseen-count', [MentionController::class, 'unseenCount']);
            Route::post('mentions/{mention}/seen', [MentionController::class, 'markSeen']);
            Route::post('mentions/{mention}/unseen', [MentionController::class, 'markUnseen']);

            // اعلان‌ها
            Route::get('notifications', [NotificationController::class, 'index']);
            Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
            Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
            Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        });
    });

// ---- سرویس‌دهیِ فایل‌های اختصاصیِ مستأجر روی مسیرِ /storage/* ----
// نمادینکِ public/storage به storage/app/public ثابت اشاره می‌کند و از مستأجر
// خبر ندارد. این مسیر فایل را از مسیرِ پسوند‌خوردهٔ مستأجر (storage/tenant{id}/
// app/public/...) سرو می‌کند تا URLهای https://{tenant}.../storage/... کار کنند.
Route::middleware([
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->get('/storage/{path}', function (string $path) {
    $full = storage_path('app/public/' . $path);
    $allowedRoot = realpath(storage_path('app/public'));
    $real = realpath($full);

    abort_if($allowedRoot === false || $real === false, 404);
    abort_unless(str_starts_with($real, $allowedRoot), 404);

    return response()->file($real);
})->where('path', '.+');

// ---- پوستهٔ SPA — مسیرهای وبِ دامنهٔ مستأجر ----
// مسیرهای api/v1 بالاتر تعریف شده‌اند و زودتر تطبیق می‌خورند؛ این مسیرِ
// catch-all پوستهٔ React را برمی‌گرداند تا ناوبریِ سمتِ کلاینت کار کند.
Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function (): void {
    Route::get('/{path?}', fn () => view('app'))
        ->where('path', '^(?!api/?).*$');
});
