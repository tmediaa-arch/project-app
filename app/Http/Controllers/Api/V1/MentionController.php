<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\MentionResource;
use App\Models\Tenant\Mention;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۱) دستیار و منشن‌ها
 *
 * تحویلِ منشن‌های کاربر (چت، وظیفه، گزارش) از طریقِ دستیار.
 *
 * @authenticated
 */
class MentionController extends ApiController
{
    /**
     * فهرستِ منشن‌ها
     *
     * @queryParam filter string فیلتر (all یا unseen). Example: unseen
     *
     * @response 200 {"success":true,"message":"فهرستِ منشن‌ها.","data":[{"id":1,"mentionable_type":"Message","seen_at":null}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $mentions = Mention::query()
            ->where('mentioned_user_id', auth('api')->id())
            ->when($request->string('filter')->toString() === 'unseen', fn ($q) => $q->whereNull('seen_at'))
            ->with('mentionedBy')
            ->latest('created_at')
            ->paginate(20);

        return $this->paginated('فهرستِ منشن‌ها.', $mentions, MentionResource::collection($mentions));
    }

    /**
     * شمارِ منشن‌های دیده‌نشده
     *
     * @response 200 {"success":true,"message":"شمارِ منشن‌های دیده‌نشده.","data":{"unseen_count":4}}
     */
    public function unseenCount(): JsonResponse
    {
        return $this->ok('شمارِ منشن‌های دیده‌نشده.', [
            'unseen_count' => Mention::where('mentioned_user_id', auth('api')->id())->whereNull('seen_at')->count(),
        ]);
    }

    /**
     * علامت‌گذاریِ منشن به‌عنوان دیده‌شده
     *
     * @urlParam mention integer required شناسهٔ منشن. Example: 1
     *
     * @response 200 {"success":true,"message":"منشن دیده‌شده علامت خورد."}
     */
    public function markSeen(int $mention): JsonResponse
    {
        $this->ownMention($mention)->update(['seen_at' => now()]);

        return $this->ok('منشن دیده‌شده علامت خورد.');
    }

    /**
     * بازگرداندنِ منشن به دیده‌نشده
     *
     * @urlParam mention integer required شناسهٔ منشن. Example: 1
     *
     * @response 200 {"success":true,"message":"منشن دیده‌نشده علامت خورد."}
     */
    public function markUnseen(int $mention): JsonResponse
    {
        $this->ownMention($mention)->update(['seen_at' => null]);

        return $this->ok('منشن دیده‌نشده علامت خورد.');
    }

    /** یافتنِ منشنِ متعلق به کاربرِ جاری. */
    private function ownMention(int $id): Mention
    {
        return Mention::where('mentioned_user_id', auth('api')->id())->findOrFail($id);
    }
}
