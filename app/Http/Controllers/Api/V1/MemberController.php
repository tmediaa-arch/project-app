<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\UserSummaryResource;
use App\Models\Tenant\Invitation;
use App\Models\Tenant\User;
use App\Services\PlanFeatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @group ۱۹) مدیریتِ اعضا
 *
 * مدیریتِ اعضای میزکار: دعوت، تغییر نقش، حذف/بازیابی و مجوزهای ریز.
 * فقط مالک و مدیرانِ میزکار به این بخش دسترسی دارند.
 *
 * @authenticated
 */
class MemberController extends ApiController
{
    /**
     * دعوتِ عضو جدید
     *
     * یک دعوت‌نامه با توکنِ یکتا می‌سازد (که با پیامک ارسال می‌شود).
     *
     * @bodyParam mobile string required شمارهٔ موبایلِ دعوت‌شونده. Example: 09120000001
     * @bodyParam type string نوعِ عضویت (member/guest). Example: member
     *
     * @response 201 {"success":true,"message":"دعوت‌نامه ساخته شد.","data":{"token":"...","mobile":"09120000001","type":"member"}}
     */
    public function invite(Request $request, PlanFeatureService $plans): JsonResponse
    {
        $this->authorizeManager();

        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'type' => ['nullable', 'in:member,guest'],
        ]);

        // مهمان نیازمندِ ویژگیِ guests در پلن است.
        if (($data['type'] ?? 'member') === 'guest' && ! $plans->hasFeature('guests')) {
            return $this->fail('پلنِ فعلیِ میزکار از کاربرِ مهمان پشتیبانی نمی‌کند.', 402);
        }

        // سقفِ کاربرِ پلن — دعوت‌های در انتظار هم شمرده می‌شوند تا از سقف عبور نکنیم.
        $pendingInvites = Invitation::where('status', 'pending')->count();
        $projected = $plans->currentUserCount() + $pendingInvites + 1;
        $limit = $plans->userLimit();
        if ($limit > 0 && $projected > $limit) {
            return response()->json([
                'success' => false,
                'message' => "سقفِ کاربرِ پلنِ فعلی ({$limit} کاربر) پر است. پیش از دعوت، پلنِ خود را ارتقا دهید.",
                'data' => [
                    'reason' => 'plan_user_limit_reached',
                    'limit' => $limit,
                    'current' => $plans->currentUserCount(),
                    'pending' => $pendingInvites,
                ],
            ], 402);
        }

        $invitation = Invitation::create([
            'mobile' => $data['mobile'],
            'type' => $data['type'] ?? 'member',
            'status' => 'pending',
            'token' => 'inv_' . Str::random(40),
            'invited_by_user_id' => auth('api')->id(),
            'expires_at' => now()->addDays(7),
        ]);

        return $this->created('دعوت‌نامه ساخته شد.', [
            'token' => $invitation->token,
            'mobile' => $invitation->mobile,
            'type' => $invitation->type,
        ]);
    }

    /**
     * تغییرِ نقشِ عضو
     *
     * @urlParam user integer required شناسهٔ کاربر. Example: 2
     * @bodyParam role string required نقشِ تازه (admin/member/guest). Example: admin
     *
     * @response 200 {"success":true,"message":"نقشِ عضو تغییر کرد."}
     */
    public function updateRole(Request $request, User $user): JsonResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['role' => ['required', 'in:admin,member,guest']]);

        abort_if($user->role === 'owner', 422, 'نقشِ مالکِ میزکار قابلِ تغییر نیست.');
        $user->update(['role' => $data['role']]);

        return $this->ok('نقشِ عضو تغییر کرد.', UserSummaryResource::make($user));
    }

    /**
     * حذفِ عضو
     *
     * دسترسیِ عضو سلب می‌شود اما مشارکت‌های گذشتهٔ او حفظ می‌ماند.
     *
     * @urlParam user integer required شناسهٔ کاربر. Example: 2
     *
     * @response 200 {"success":true,"message":"عضو حذف شد."}
     */
    public function remove(User $user): JsonResponse
    {
        $this->authorizeManager();
        abort_if($user->role === 'owner', 422, 'مالکِ میزکار قابلِ حذف نیست.');

        $user->update(['status' => 'removed', 'removed_at' => now()]);

        return $this->ok('عضو حذف شد.');
    }

    /**
     * فهرستِ اعضای حذف‌شده
     *
     * @response 200 {"success":true,"message":"اعضای حذف‌شده.","data":[{"id":2,"full_name":"سارا احمدی"}]}
     */
    public function removed(): JsonResponse
    {
        $this->authorizeManager();

        return $this->ok('اعضای حذف‌شده.', UserSummaryResource::collection(
            User::where('status', 'removed')->get(),
        ));
    }

    /**
     * بازیابیِ عضوِ حذف‌شده
     *
     * @urlParam user integer required شناسهٔ کاربر. Example: 2
     *
     * @response 200 {"success":true,"message":"عضو بازیابی شد."}
     */
    public function restore(User $user): JsonResponse
    {
        $this->authorizeManager();
        $user->update(['status' => 'active', 'removed_at' => null]);

        return $this->ok('عضو بازیابی شد.', UserSummaryResource::make($user));
    }

    /**
     * اعطای مجوزِ ریز
     *
     * @urlParam user integer required شناسهٔ کاربر. Example: 2
     * @bodyParam permission_key string required کلیدِ مجوز (crm/secretariat/monitoring/...). Example: crm
     *
     * @response 200 {"success":true,"message":"مجوز اعطا شد."}
     */
    public function grantPermission(Request $request, User $user): JsonResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['permission_key' => ['required', 'string', 'max:64']]);

        $user->permissionGrants()->firstOrCreate(
            ['permission_key' => $data['permission_key']],
            ['granted_by_user_id' => auth('api')->id()],
        );

        return $this->ok('مجوز اعطا شد.');
    }

    /**
     * سلبِ مجوزِ ریز
     *
     * @urlParam user integer required شناسهٔ کاربر. Example: 2
     * @bodyParam permission_key string required کلیدِ مجوز. Example: crm
     *
     * @response 200 {"success":true,"message":"مجوز سلب شد."}
     */
    public function revokePermission(Request $request, User $user): JsonResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['permission_key' => ['required', 'string', 'max:64']]);

        $user->permissionGrants()->where('permission_key', $data['permission_key'])->delete();

        return $this->ok('مجوز سلب شد.');
    }

    /** بررسیِ مالک/مدیر بودنِ کاربرِ جاری. */
    private function authorizeManager(): void
    {
        abort_unless(
            in_array(auth('api')->user()->role, ['owner', 'admin'], true),
            403,
            'این بخش فقط برای مالک و مدیرانِ میزکار است.',
        );
    }
}
