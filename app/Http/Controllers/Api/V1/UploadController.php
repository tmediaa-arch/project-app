<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @group ۱۵) بارگذاریِ فایل
 *
 * بارگذاریِ تصاویرِ متفرقه (لوگو، favicon، تصاویرِ پروفایل و سفیدبرچسب).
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
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'kind' => ['nullable', 'string', 'in:workspace_logo,favicon,avatar,attachment,note_image,whitelabel_bg'],
        ]);

        $kind = $data['kind'] ?? 'attachment';
        $folder = match ($kind) {
            'workspace_logo', 'favicon', 'whitelabel_bg' => 'workspace',
            'avatar' => 'avatars',
            'note_image' => 'notes',
            default => 'uploads',
        };

        $path = $request->file('file')->store($folder, 'public');

        return $this->created('فایل بارگذاری شد.', [
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
            'kind' => $kind,
        ]);
    }
}
