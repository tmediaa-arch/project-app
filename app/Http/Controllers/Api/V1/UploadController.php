<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Services\PlanFeatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @group ۱۵) بارگذاریِ فایل
 *
 * بارگذاریِ تصاویرِ متفرقه (لوگو، favicon، تصاویرِ پروفایل و سفیدبرچسب).
 * مصرفِ ذخیره‌سازی در شمارندهٔ مرکزیِ مستأجر ثبت می‌شود.
 *
 * @authenticated
 */
class UploadController extends ApiController
{
    /**
     * بارگذاریِ تصویر
     *
     * @bodyParam file file required فایلِ تصویری (PNG/JPG/SVG/WEBP).
     * @bodyParam kind string نوع — workspace_logo، favicon، avatar، attachment. Example: workspace_logo
     *
     * @response 201 {"success":true,"message":"فایل بارگذاری شد.","data":{"url":"/storage/uploads/abc.png","path":"uploads/abc.png"}}
     * @response 402 scenario="عبور از سهمیه" {"success":false,"message":"سهمیهٔ ذخیره‌سازیِ پلن پر شده است."}
     */
    public function store(Request $request, PlanFeatureService $plans): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'kind' => ['nullable', 'string', 'in:workspace_logo,favicon,avatar,attachment,note_image,whitelabel_bg'],
        ]);

        $file = $request->file('file');
        $size = (int) ($file?->getSize() ?: 0);

        if (! $plans->canAddBytes($size)) {
            return response()->json([
                'success' => false,
                'message' => 'سهمیهٔ ذخیره‌سازیِ پلنِ فعلیِ میزکار پر است. برای آپلود، فضای آزاد کنید یا پلن را ارتقا دهید.',
                'data' => [
                    'reason' => 'plan_storage_quota_exceeded',
                    'quota_bytes' => $plans->storageQuotaBytes(),
                    'used_bytes' => $plans->currentStorageBytes(),
                ],
            ], 402);
        }

        $kind = $data['kind'] ?? 'attachment';
        $folder = match ($kind) {
            'workspace_logo', 'favicon', 'whitelabel_bg' => 'workspace',
            'avatar' => 'avatars',
            'note_image' => 'notes',
            default => 'uploads',
        };

        $path = $file->store($folder, 'public');
        $plans->incrementStorage($size);

        return $this->created('فایل بارگذاری شد.', [
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
            'kind' => $kind,
            'size_bytes' => $size,
        ]);
    }
}
