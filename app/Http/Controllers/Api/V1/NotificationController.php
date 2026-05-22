<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;

/**
 * @group ۹) اعلان‌ها
 *
 * خواندن و مدیریتِ اعلان‌های کاربرِ جاری.
 *
 * @authenticated
 */
class NotificationController extends ApiController
{
    /**
     * فهرستِ اعلان‌ها
     *
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"فهرستِ اعلان‌ها.","data":[{"id":"uuid","type":"App\\Notifications\\TaskAssigned","data":{},"read_at":null}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(\Illuminate\Http\Request $request): JsonResponse
    {
        // فیلترها (آیتم‌های #5، #6):
        //  - type=meeting|task|letter|chat — کلیدِ ماژول
        //  - unread=true — فقط نخوانده‌ها
        $type = (string) $request->input('type', '');
        $unreadOnly = (bool) $request->boolean('unread');

        $q = auth('api')->user()->notifications();
        if ($type !== '') {
            $q->where('type', 'like', '%' . $type . '%');
        }
        if ($unreadOnly) {
            $q->whereNull('read_at');
        }
        $notifications = $q->paginate(20);

        return $this->paginated('فهرستِ اعلان‌ها.', $notifications, NotificationResource::collection($notifications));
    }

    /**
     * شمارِ اعلان‌های نخوانده
     *
     * @response 200 {"success":true,"message":"شمارِ اعلان‌های نخوانده.","data":{"unread_count":3}}
     */
    public function unreadCount(): JsonResponse
    {
        return $this->ok('شمارِ اعلان‌های نخوانده.', [
            'unread_count' => auth('api')->user()->unreadNotifications()->count(),
        ]);
    }

    /**
     * علامت‌گذاریِ یک اعلان به‌عنوان خوانده‌شده
     *
     * @urlParam id string required شناسهٔ اعلان (UUID). Example: 9b1c...e4
     *
     * @response 200 {"success":true,"message":"اعلان خوانده شد."}
     */
    public function markAsRead(string $id): JsonResponse
    {
        $notification = auth('api')->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return $this->ok('اعلان خوانده شد.');
    }

    /**
     * علامت‌گذاریِ همهٔ اعلان‌ها به‌عنوان خوانده‌شده
     *
     * @response 200 {"success":true,"message":"همهٔ اعلان‌ها خوانده شدند."}
     */
    public function markAllAsRead(): JsonResponse
    {
        auth('api')->user()->unreadNotifications->markAsRead();

        return $this->ok('همهٔ اعلان‌ها خوانده شدند.');
    }
}
