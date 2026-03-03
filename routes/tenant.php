<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\WorkspaceController;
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

        // ---- احراز هویت — مسیرهای عمومی ----
        Route::prefix('auth')->group(function (): void {
            Route::post('login', [AuthController::class, 'login']);
            Route::post('two-factor', [AuthController::class, 'twoFactor']);
            Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
            Route::post('reset-password', [AuthController::class, 'resetPassword']);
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

            // پروفایل و اکانت
            Route::prefix('profile')->group(function (): void {
                Route::get('/', [ProfileController::class, 'show']);
                Route::put('/', [ProfileController::class, 'update']);
                Route::put('password', [ProfileController::class, 'changePassword']);
                Route::post('avatar', [ProfileController::class, 'updateAvatar']);
                Route::put('two-factor', [ProfileController::class, 'toggleTwoFactor']);
                Route::get('login-history', [ProfileController::class, 'loginHistory']);
            });

            // میزکار
            Route::prefix('workspace')->group(function (): void {
                Route::get('/', [WorkspaceController::class, 'show']);
                Route::get('members', [WorkspaceController::class, 'members']);
                Route::get('positions', [WorkspaceController::class, 'positions']);
            });

            // داشبورد
            Route::get('dashboard', [DashboardController::class, 'index']);

            // پروژه‌ها
            Route::get('projects', [ProjectController::class, 'index']);
            Route::post('projects', [ProjectController::class, 'store']);
            Route::get('projects/{project}', [ProjectController::class, 'show']);
            Route::put('projects/{project}', [ProjectController::class, 'update']);
            Route::post('projects/{project}/archive', [ProjectController::class, 'archive']);
            Route::get('projects/{project}/members', [ProjectController::class, 'members']);
            Route::post('projects/{project}/pin', [ProjectController::class, 'pin']);
            Route::delete('projects/{project}/pin', [ProjectController::class, 'unpin']);

            // وظایف
            Route::get('tasks', [TaskController::class, 'index']);
            Route::post('tasks', [TaskController::class, 'store']);
            Route::get('tasks/{task}', [TaskController::class, 'show']);
            Route::put('tasks/{task}', [TaskController::class, 'update']);
            Route::delete('tasks/{task}', [TaskController::class, 'destroy']);
            Route::post('tasks/{task}/complete', [TaskController::class, 'complete']);
            Route::post('tasks/{task}/assignees', [TaskController::class, 'assign']);
            Route::get('tasks/{task}/reports', [TaskController::class, 'reports']);
            Route::post('tasks/{task}/reports', [TaskController::class, 'addReport']);

            // گفتگوها و پیام‌ها
            Route::get('conversations', [ConversationController::class, 'index']);
            Route::post('conversations', [ConversationController::class, 'store']);
            Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
            Route::get('conversations/{conversation}/messages', [MessageController::class, 'index']);
            Route::post('conversations/{conversation}/messages', [MessageController::class, 'store']);

            // اعلان‌ها
            Route::get('notifications', [NotificationController::class, 'index']);
            Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
            Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
            Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        });
    });

// ---- مسیرِ وبِ ریشهٔ دامنهٔ مستأجر ----
Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function (): void {
    Route::get('/', fn () => redirect('/api/v1/auth/login'));
});
