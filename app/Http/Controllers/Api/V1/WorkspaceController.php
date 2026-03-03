<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\OrganizationalPositionResource;
use App\Http\Resources\UserSummaryResource;
use App\Models\Tenant\OrganizationalPosition;
use App\Models\Tenant\User;
use App\Models\Tenant\WorkspaceProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۳) میزکار
 *
 * اطلاعاتِ سطح‌سازمانِ میزکار: مشخصات، اعضا و سمت‌های سازمانی.
 *
 * @authenticated
 */
class WorkspaceController extends ApiController
{
    /**
     * مشخصاتِ میزکار
     *
     * @response 200 {"success":true,"message":"مشخصاتِ میزکار.","data":{"display_name":"شرکت نمونه","default_background":"bg-1","owner_id":1}}
     */
    public function show(): JsonResponse
    {
        $profile = WorkspaceProfile::first();

        return $this->ok('مشخصاتِ میزکار.', [
            'display_name' => $profile?->display_name,
            'default_background' => $profile?->default_background,
            'settings' => $profile?->settings,
            'owner_id' => $profile?->owner_user_id,
        ]);
    }

    /**
     * فهرستِ اعضا
     *
     * فهرستِ صفحه‌بندی‌شدهٔ کاربرانِ فعالِ میزکار.
     *
     * @queryParam search string جستجو بر اساس نام. Example: علی
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"اعضای میزکار.","data":[{"id":1,"full_name":"علی رضایی","role":"owner"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function members(Request $request): JsonResponse
    {
        $members = User::query()
            ->where('status', 'active')
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $term = '%' . $request->string('search') . '%';
                $query->where(fn ($q) => $q
                    ->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term));
            })
            ->with('organizationalPosition')
            ->paginate(20);

        return $this->paginated('اعضای میزکار.', $members, UserSummaryResource::collection($members));
    }

    /**
     * فهرستِ سمت‌های سازمانی
     *
     * @response 200 {"success":true,"message":"سمت‌های سازمانی.","data":[{"id":1,"title":"مدیر فروش"}]}
     */
    public function positions(): JsonResponse
    {
        return $this->ok(
            'سمت‌های سازمانی.',
            OrganizationalPositionResource::collection(OrganizationalPosition::orderBy('title')->get()),
        );
    }
}
