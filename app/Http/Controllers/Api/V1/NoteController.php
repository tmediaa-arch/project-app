<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\NoteResource;
use App\Models\Tenant\Note;
use App\Services\PlanFeatureService;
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
    /**
     * فهرستِ برچسب‌های یادداشتِ کاربرِ جاری
     *
     * @response 200 {"success":true,"message":"برچسب‌های یادداشت.","data":[{"id":1,"title":"کار","color":"#fbbf24"}]}
     */
    public function listLabels(): JsonResponse
    {
        $labels = \App\Models\Tenant\Label::query()
            ->where('owner_id', auth('api')->id())
            ->where('scope', 'note')
            ->orderBy('title')
            ->get(['id', 'title', 'color']);

        return $this->ok('برچسب‌های یادداشت.', $labels);
    }

    /**
     * ساختِ برچسبِ یادداشت
     *
     * @bodyParam title string required Example: کار
     * @bodyParam color string رنگِ HEX. Example: #fbbf24
     *
     * @response 201 {"success":true,"message":"برچسب ساخته شد."}
     */
    public function storeLabel(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:60'],
            'color' => ['nullable', 'string', 'max:9'],
        ]);

        $label = \App\Models\Tenant\Label::create([
            'owner_id' => auth('api')->id(),
            'scope' => 'note',
            'name' => $data['title'],
            'color' => $data['color'] ?? '#a3a3a3',
        ]);

        return $this->created('برچسب ساخته شد.', [
            'id' => $label->id,
            'title' => $label->title,
            'color' => $label->color,
        ]);
    }

    /**
     * حذفِ برچسبِ یادداشت
     *
     * @response 200 {"success":true,"message":"برچسب حذف شد."}
     */
    public function destroyLabel(int $label): JsonResponse
    {
        $row = \App\Models\Tenant\Label::where('owner_id', auth('api')->id())
            ->where('scope', 'note')
            ->where('id', $label)
            ->firstOrFail();

        $row->delete();

        return $this->ok('برچسب حذف شد.');
    }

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
            ->when($request->filled('label_id'), function ($q) use ($request): void {
                $q->whereHas('labels', fn ($l) => $l->where('labels.id', $request->integer('label_id')));
            })
            ->with(['checklistItems', 'labels'])
            ->latest()
            ->paginate(20);

        return $this->paginated('فهرستِ یادداشت‌ها.', $notes, NoteResource::collection($notes));
    }

    /**
     * بارگذاریِ تصویرِ یادداشت
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     * @bodyParam file file required فایلِ تصویری.
     *
     * @response 200 {"success":true,"message":"تصویر بارگذاری شد."}
     */
    public function uploadImage(Request $request, Note $note, PlanFeatureService $plans): JsonResponse
    {
        $this->authorizeOwner($note);
        $request->validate(['file' => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:5120']]);

        $file = $request->file('file');
        $size = (int) ($file?->getSize() ?: 0);
        if (! $plans->canAddBytes($size)) {
            return $this->fail('سهمیهٔ ذخیره‌سازیِ پلن پر است.', 402);
        }

        // اگر تصویرِ قبلی وجود داشت، حجمش از شمارنده کسر می‌شود تا دوبار حساب نشود.
        if ($note->image_path) {
            $previousSize = (int) \Illuminate\Support\Facades\Storage::disk('public')->size($note->image_path);
            \Illuminate\Support\Facades\Storage::disk('public')->delete($note->image_path);
            $plans->decrementStorage($previousSize);
        }

        $path = $file->store('notes', 'public');
        $plans->incrementStorage($size);
        $note->update(['image_path' => $path]);

        return $this->ok('تصویر بارگذاری شد.', NoteResource::make($note->load('checklistItems', 'labels')));
    }

    /**
     * حذفِ تصویرِ یادداشت
     *
     * @urlParam note integer required Example: 1
     *
     * @response 200 {"success":true,"message":"تصویر حذف شد."}
     */
    public function removeImage(Note $note, PlanFeatureService $plans): JsonResponse
    {
        $this->authorizeOwner($note);
        if ($note->image_path) {
            $size = (int) \Illuminate\Support\Facades\Storage::disk('public')->size($note->image_path);
            \Illuminate\Support\Facades\Storage::disk('public')->delete($note->image_path);
            $plans->decrementStorage($size);
        }
        $note->update(['image_path' => null]);

        return $this->ok('تصویر حذف شد.', NoteResource::make($note->load('checklistItems', 'labels')));
    }

    /**
     * اتصالِ برچسب به یادداشت
     *
     * @bodyParam label_id integer required Example: 5
     *
     * @response 200 {"success":true,"message":"برچسب اضافه شد."}
     */
    public function attachLabel(Request $request, Note $note): JsonResponse
    {
        $this->authorizeOwner($note);
        $data = $request->validate(['label_id' => ['required', 'integer']]);
        $note->labels()->syncWithoutDetaching([$data['label_id']]);

        return $this->ok('برچسب اضافه شد.', NoteResource::make($note->load('checklistItems', 'labels')));
    }

    /**
     * جداکردنِ برچسب از یادداشت
     *
     * @response 200 {"success":true,"message":"برچسب حذف شد."}
     */
    public function detachLabel(Note $note, int $label): JsonResponse
    {
        $this->authorizeOwner($note);
        $note->labels()->detach($label);

        return $this->ok('برچسب حذف شد.', NoteResource::make($note->load('checklistItems', 'labels')));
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
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:9'],
            'checklist_items' => ['nullable', 'array'],
            'checklist_items.*' => ['string'],
        ]);

        if (empty($data['title']) && empty($data['body']) && empty($data['checklist_items'])) {
            return $this->fail('عنوان، متن یا چک‌لیست لازم است.', 422);
        }

        $note = Note::create([
            'owner_id' => auth('api')->id(),
            'title' => $data['title'] ?? '—',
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

    /**
     * افزودنِ ردیفِ چک‌لیست
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     * @bodyParam text string required متنِ ردیف. Example: تماس با مشتری
     *
     * @response 201 {"success":true,"message":"ردیفِ چک‌لیست افزوده شد.","data":{"id":2,"text":"تماس با مشتری","is_done":false}}
     */
    public function addChecklistItem(Request $request, Note $note): JsonResponse
    {
        $this->authorizeOwner($note);
        $data = $request->validate(['text' => ['required', 'string', 'max:255']]);

        $item = $note->checklistItems()->create([
            'text' => $data['text'],
            'position' => $note->checklistItems()->count(),
        ]);

        return $this->created('ردیفِ چک‌لیست افزوده شد.', [
            'id' => $item->id, 'text' => $item->text, 'is_done' => false, 'position' => $item->position,
        ]);
    }

    /**
     * ویرایشِ ردیفِ چک‌لیست
     *
     * تیک‌زدن/برداشتنِ تیک یا ویرایشِ متنِ یک ردیف.
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     * @urlParam item integer required شناسهٔ ردیفِ چک‌لیست. Example: 2
     * @bodyParam text string متنِ تازه. Example: تماسِ پیگیری
     * @bodyParam is_done boolean وضعیتِ تیک. Example: true
     *
     * @response 200 {"success":true,"message":"ردیفِ چک‌لیست به‌روزرسانی شد."}
     */
    public function updateChecklistItem(Request $request, Note $note, int $item): JsonResponse
    {
        $this->authorizeOwner($note);
        $data = $request->validate([
            'text' => ['sometimes', 'string', 'max:255'],
            'is_done' => ['sometimes', 'boolean'],
        ]);

        $note->checklistItems()->findOrFail($item)->update($data);

        return $this->ok('ردیفِ چک‌لیست به‌روزرسانی شد.');
    }

    /**
     * حذفِ ردیفِ چک‌لیست
     *
     * @urlParam note integer required شناسهٔ یادداشت. Example: 1
     * @urlParam item integer required شناسهٔ ردیفِ چک‌لیست. Example: 2
     *
     * @response 200 {"success":true,"message":"ردیفِ چک‌لیست حذف شد."}
     */
    public function deleteChecklistItem(Note $note, int $item): JsonResponse
    {
        $this->authorizeOwner($note);
        $note->checklistItems()->findOrFail($item)->delete();

        return $this->ok('ردیفِ چک‌لیست حذف شد.');
    }

    /** بررسیِ مالکیتِ یادداشت. */
    private function authorizeOwner(Note $note): void
    {
        abort_unless($note->owner_id === auth('api')->id(), 403, 'این یادداشت متعلق به شما نیست.');
    }
}
