<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\LetterResource;
use App\Models\Tenant\Letter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۳) نامه‌ها و مکاتبات
 *
 * مکاتباتِ رسمیِ درون‌سازمانی — نامه، پاسخ، ارجاع، پاراف و آرشیو.
 *
 * @authenticated
 */
class LetterController extends ApiController
{
    /**
     * فهرستِ نامه‌ها
     *
     * @queryParam box string صندوق (inbox=دریافتی، sent=ارسالی، paraphs=پاراف‌ها، archived=آرشیو). Example: inbox
     * @queryParam search string جستجو در موضوع و متن. Example: جلسه
     *
     * @response 200 {"success":true,"message":"فهرستِ نامه‌ها.","data":[{"id":1,"subject":"دعوت به جلسه","kind":"original"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $userId = auth('api')->id();
        $box = $request->string('box')->toString() ?: 'inbox';

        $letters = Letter::query()
            ->when($box === 'sent', fn ($q) => $q->where('author_id', $userId))
            ->when($box === 'paraphs', fn ($q) => $q->whereHas('paraphs', fn ($p) => $p->where('author_id', $userId)))
            ->when($box === 'archived', fn ($q) => $q->where('is_archived', true)
                ->where(fn ($w) => $w->where('author_id', $userId)
                    ->orWhereHas('letterRecipients', fn ($r) => $r->where('user_id', $userId))))
            ->when($box === 'inbox', fn ($q) => $q->where('is_archived', false)
                ->whereHas('letterRecipients', fn ($r) => $r->where('user_id', $userId)))
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%' . $request->string('search') . '%';
                $q->where(fn ($w) => $w->where('subject', 'like', $term)->orWhere('body', 'like', $term));
            })
            ->with('author')
            ->withCount('letterRecipients')
            ->withCount(['letterRecipients as is_unread' => fn ($q) => $q
                ->where('user_id', $userId)->whereNull('read_at')])
            ->latest()
            ->paginate(20);

        return $this->paginated('فهرستِ نامه‌ها.', $letters, LetterResource::collection($letters));
    }

    /**
     * ساختِ نامه
     *
     * @bodyParam subject string required موضوعِ نامه. Example: دعوت به جلسهٔ هفتگی
     * @bodyParam body string required متنِ نامه. Example: با سلام، جلسه روز یکشنبه برگزار می‌شود.
     * @bodyParam recipient_ids integer[] required شناسهٔ گیرندگانِ اصلی. Example: [2,3]
     * @bodyParam cc_ids integer[] شناسهٔ گیرندگانِ رونوشت. Example: [4]
     *
     * @response 201 {"success":true,"message":"نامه ارسال شد.","data":{"id":1,"subject":"دعوت به جلسهٔ هفتگی"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'recipient_ids' => ['required', 'array', 'min:1'],
            'recipient_ids.*' => ['integer'],
            'cc_ids' => ['nullable', 'array'],
            'cc_ids.*' => ['integer'],
        ]);

        $letter = Letter::create([
            'author_id' => auth('api')->id(),
            'subject' => $data['subject'],
            'body' => $data['body'],
            'kind' => 'original',
        ]);

        $this->attachRecipients($letter, $data['recipient_ids'], $data['cc_ids'] ?? []);

        return $this->created('نامه ارسال شد.', LetterResource::make($letter->load('author', 'letterRecipients.user')));
    }

    /**
     * نمایشِ نامه
     *
     * با بازکردنِ نامه، رسیدِ خواندنِ گیرنده ثبت می‌شود.
     *
     * @urlParam letter integer required شناسهٔ نامه. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ نامه.","data":{"id":1,"subject":"دعوت به جلسه"}}
     */
    public function show(Letter $letter): JsonResponse
    {
        $this->authorizeAccess($letter);

        $letter->letterRecipients()
            ->where('user_id', auth('api')->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return $this->ok('جزئیاتِ نامه.', LetterResource::make(
            $letter->load('author', 'letterRecipients.user', 'paraphs.author'),
        ));
    }

    /**
     * پاسخ به نامه
     *
     * @urlParam letter integer required شناسهٔ نامهٔ مبدأ. Example: 1
     * @bodyParam body string required متنِ پاسخ. Example: با تشکر، حضور خواهم داشت.
     *
     * @response 201 {"success":true,"message":"پاسخ ارسال شد.","data":{"id":2,"kind":"reply"}}
     */
    public function reply(Request $request, Letter $letter): JsonResponse
    {
        $this->authorizeAccess($letter);
        $data = $request->validate(['body' => ['required', 'string']]);

        $reply = Letter::create([
            'author_id' => auth('api')->id(),
            'subject' => 'پاسخ: ' . $letter->subject,
            'body' => $data['body'],
            'kind' => 'reply',
            'parent_letter_id' => $letter->id,
        ]);

        $this->attachRecipients($reply, [$letter->author_id], []);

        return $this->created('پاسخ ارسال شد.', LetterResource::make($reply));
    }

    /**
     * ارجاعِ نامه
     *
     * ارجاعِ کلِ نامه به گیرندگانِ تازه به‌همراهِ متنِ ارجاع (F-LET-5).
     *
     * @urlParam letter integer required شناسهٔ نامهٔ مبدأ. Example: 1
     * @bodyParam body string required متنِ ارجاع. Example: لطفاً بررسی و اقدام شود.
     * @bodyParam recipient_ids integer[] required شناسهٔ گیرندگانِ ارجاع. Example: [4,5]
     *
     * @response 201 {"success":true,"message":"نامه ارجاع شد.","data":{"id":3,"kind":"forward"}}
     */
    public function forward(Request $request, Letter $letter): JsonResponse
    {
        $this->authorizeAccess($letter);
        $data = $request->validate([
            'body' => ['required', 'string'],
            'recipient_ids' => ['required', 'array', 'min:1'],
            'recipient_ids.*' => ['integer'],
        ]);

        $forward = Letter::create([
            'author_id' => auth('api')->id(),
            'subject' => 'ارجاع: ' . $letter->subject,
            'body' => $data['body'],
            'kind' => 'forward',
            'parent_letter_id' => $letter->id,
        ]);

        $this->attachRecipients($forward, $data['recipient_ids'], []);

        return $this->created('نامه ارجاع شد.', LetterResource::make($forward));
    }

    /**
     * افزودنِ پاراف
     *
     * @urlParam letter integer required شناسهٔ نامه. Example: 1
     * @bodyParam body string required متنِ پاراف. Example: لطفاً پیگیری شود.
     * @bodyParam kind string نوعِ پاراف (comment/reply/number_registration). Example: comment
     *
     * @response 201 {"success":true,"message":"پاراف ثبت شد."}
     */
    public function addParaph(Request $request, Letter $letter): JsonResponse
    {
        $this->authorizeAccess($letter);
        $data = $request->validate([
            'body' => ['required', 'string'],
            'kind' => ['nullable', 'in:comment,reply,number_registration'],
        ]);

        $letter->paraphs()->create([
            'author_id' => auth('api')->id(),
            'kind' => $data['kind'] ?? 'comment',
            'body' => $data['body'],
        ]);

        return $this->created('پاراف ثبت شد.');
    }

    /**
     * آرشیوِ نامه
     *
     * @urlParam letter integer required شناسهٔ نامه. Example: 1
     *
     * @response 200 {"success":true,"message":"نامه آرشیو شد."}
     */
    public function archive(Letter $letter): JsonResponse
    {
        $this->authorizeAccess($letter);
        $letter->update(['is_archived' => true, 'archived_at' => now()]);

        return $this->ok('نامه آرشیو شد.');
    }

    /** اتصالِ گیرندگانِ اصلی و رونوشت به نامه. */
    private function attachRecipients(Letter $letter, array $toIds, array $ccIds): void
    {
        foreach ($toIds as $id) {
            $letter->letterRecipients()->create(['user_id' => $id, 'kind' => 'to']);
        }
        foreach ($ccIds as $id) {
            $letter->letterRecipients()->create(['user_id' => $id, 'kind' => 'cc']);
        }
    }

    /** بررسیِ دسترسیِ کاربر (نویسنده یا گیرنده). */
    private function authorizeAccess(Letter $letter): void
    {
        $userId = auth('api')->id();
        $allowed = $letter->author_id === $userId
            || $letter->letterRecipients()->where('user_id', $userId)->exists();

        abort_unless($allowed, 403, 'به این نامه دسترسی ندارید.');
    }
}
