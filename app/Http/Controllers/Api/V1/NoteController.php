<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\NoteResource;
use App\Models\Tenant\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۰) یادداشت‌ها
 *
 * یادداشت‌های شخصیِ کاملاً خصوصی — فقط مالک آن‌ها را می‌بیند.
 *
 * @authenticated
 */
class NoteController extends ApiController
{
    /**
     * فهرستِ یادداشت‌ها
     *
     * @queryParam state string فیلتر بر اساس وضعیت (active/archived/deleted). Example: active
     * @queryParam search string جستجو در عنوان و متن. Example: جلسه
     *
     * @response 200 {"success":true,"message":"فهرستِ یادداشت‌ها.","data":[{"id":1,"title":"یادداشتِ نمونه","state":"active"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $state = $request->string('state')->toString() ?: 'active';

        $notes = Note::query()
            ->where('owner_id', auth('api')->id())
            ->when($state === 'deleted', fn ($q) => $q->onlyTrashed())
            ->where('state', $state)
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%' . $request->string('search') . '%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('body', 'like', $term));
            })
            ->with('checklistItems')
            ->latest()
            ->paginate(20);

        return $this->paginated('فهرستِ یادداشت‌ها.', $notes, NoteResource::collection($notes));
    }

    /**
     * ساختِ یادداشت
     *
     * @bodyParam title string required عنوان. Example: کارهای امروز
     * @bodyParam body string متنِ یادداشت. Example: تماس با مشتری
     * @bodyParam color string رنگِ HEX. Example: #fde68a
     * @bodyParam checklist_items string[] ردیف‌های چک‌لیست. Example: ["تماس","ایمیل"]
     *
     * @response 201 {"success":true,"message":"یادداشت ساخته شد.","data":{"id":1,"title":"کارهای امروز"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:9'],
            'checklist_items' => ['nullable', 'array'],
            'checklist_items.*' => ['string'],
        ]);

        $note = Note::create([
            'owner_id' => auth('api')->id(),
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'color' => $data['color'] ?? null,
            'state' => 'active',
        ]);

        foreach ($data['checklist_items'] ?? [] as $index => $text) {
            $note->checklistItems()->create(['text' => $text, 'position' => $index]);
        }

        return $this->created('یادداشت ساخته شد.', NoteResource::make($note->load('checklistItems')));
    }

    /**
     * نمایشِ یادداشت
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ یادداشت.","data":{"id":1,"title":"کارهای امروز"}}
     */
    public function show(Note $note): JsonResponse
    {
        $this->authorizeOwner($note);

        return $this->ok('جزئیاتِ یادداشت.', NoteResource::make($note->load('checklistItems')));
    }

    /**
     * ویرایشِ یادداشت
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     * @bodyParam title string عنوان. Example: عنوانِ تازه
     * @bodyParam body string متن.
     * @bodyParam color string رنگِ HEX. Example: #bfdbfe
     *
     * @response 200 {"success":true,"message":"یادداشت به‌روزرسانی شد."}
     */
    public function update(Request $request, Note $note): JsonResponse
    {
        $this->authorizeOwner($note);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'body' => ['sometimes', 'nullable', 'string'],
            'color' => ['sometimes', 'nullable', 'string', 'max:9'],
        ]);

        $note->update($data);

        return $this->ok('یادداشت به‌روزرسانی شد.', NoteResource::make($note));
    }

    /**
     * آرشیوِ یادداشت
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     *
     * @response 200 {"success":true,"message":"یادداشت آرشیو شد."}
     */
    public function archive(Note $note): JsonResponse
    {
        $this->authorizeOwner($note);
        $note->update(['state' => 'archived', 'archived_at' => now()]);

        return $this->ok('یادداشت آرشیو شد.');
    }

    /**
     * حذفِ یادداشت
     *
     * حذفِ نرم؛ یادداشتِ حذف‌شده تا ۳۰ روز قابلِ بازیابی است.
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     *
     * @response 200 {"success":true,"message":"یادداشت حذف شد."}
     */
    public function destroy(Note $note): JsonResponse
    {
        $this->authorizeOwner($note);
        $note->update(['state' => 'deleted', 'purge_after' => now()->addDays(30)]);
        $note->delete();

        return $this->ok('یادداشت حذف شد.');
    }

    /**
     * بازیابیِ یادداشت
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     *
     * @response 200 {"success":true,"message":"یادداشت بازیابی شد."}
     */
    public function restore(int $note): JsonResponse
    {
        $record = Note::withTrashed()->where('owner_id', auth('api')->id())->findOrFail($note);
        $record->restore();
        $record->update(['state' => 'active', 'archived_at' => null, 'purge_after' => null]);

        return $this->ok('یادداشت بازیابی شد.', NoteResource::make($record));
    }

    /** بررسیِ مالکیتِ یادداشت. */
    private function authorizeOwner(Note $note): void
    {
        abort_unless($note->owner_id === auth('api')->id(), 403, 'این یادداشت متعلق به شما نیست.');
    }
}
