<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\OrganizationalPositionResource;
use App\Models\Tenant\OrganizationalPosition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۲۰) سمت‌های سازمانی
 *
 * مدیریتِ عناوینِ شغلیِ قابلِ تخصیص به اعضای میزکار.
 *
 * @authenticated
 */
class PositionController extends ApiController
{
    /**
     * فهرستِ سمت‌ها
     *
     * @response 200 {"success":true,"message":"سمت‌های سازمانی.","data":[{"id":1,"title":"مدیر فروش"}]}
     */
    public function index(): JsonResponse
    {
        return $this->ok(
            'سمت‌های سازمانی.',
            OrganizationalPositionResource::collection(OrganizationalPosition::orderBy('title')->get()),
        );
    }

    /**
     * ساختِ سمت
     *
     * @bodyParam title string required عنوانِ سمت. Example: کارشناس پشتیبانی
     *
     * @response 201 {"success":true,"message":"سمت ساخته شد.","data":{"id":1,"title":"کارشناس پشتیبانی"}}
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['title' => ['required', 'string', 'max:255']]);

        $position = OrganizationalPosition::create($data);

        return $this->created('سمت ساخته شد.', OrganizationalPositionResource::make($position));
    }

    /**
     * ویرایشِ سمت
     *
     * @urlParam position integer required شناسهٔ سمت. Example: 1
     * @bodyParam title string required عنوانِ تازه. Example: مدیر پشتیبانی
     *
     * @response 200 {"success":true,"message":"سمت به‌روزرسانی شد."}
     */
    public function update(Request $request, OrganizationalPosition $position): JsonResponse
    {
        $this->authorizeManager();
        $data = $request->validate(['title' => ['required', 'string', 'max:255']]);
        $position->update($data);

        return $this->ok('سمت به‌روزرسانی شد.', OrganizationalPositionResource::make($position));
    }

    /**
     * حذفِ سمت
     *
     * @urlParam position integer required شناسهٔ سمت. Example: 1
     *
     * @response 200 {"success":true,"message":"سمت حذف شد."}
     */
    public function destroy(OrganizationalPosition $position): JsonResponse
    {
        $this->authorizeManager();
        $position->delete();

        return $this->ok('سمت حذف شد.');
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
