<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\MeetingMinuteResource;
use App\Models\Tenant\MeetingMinute;
use App\Models\Tenant\OnlineMeeting;
use App\Models\Tenant\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @group ۱۴) جلسات و صورتجلسه
 *
 * صورتجلسه‌ها (ساده و پیشرفته) و جلساتِ تصویریِ آنلاین.
 *
 * @authenticated
 */
class MeetingController extends ApiController
{
    /**
     * فهرستِ صورتجلسه‌ها
     *
     * @queryParam project_id integer فیلتر بر اساس پروژه. Example: 1
     * @queryParam customer_file_id integer فیلتر بر اساس پروندهٔ مشتری. Example: 2
     *
     * @response 200 {"success":true,"message":"فهرستِ صورتجلسه‌ها.","data":[{"id":1,"subject":"جلسهٔ هفتگی","type":"simple"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $minutes = MeetingMinute::query()
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->when($request->filled('customer_file_id'), fn ($q) => $q->where('customer_file_id', $request->integer('customer_file_id')))
            ->with('creator', 'project')
            ->latest()
            ->paginate(20);

        return $this->paginated('فهرستِ صورتجلسه‌ها.', $minutes, MeetingMinuteResource::collection($minutes));
    }

    /**
     * ساختِ صورتجلسه
     *
     * صورتجلسه فقط درونِ یک پروژه یا پروندهٔ مشتری ساخته می‌شود.
     *
     * @bodyParam type string required نوع (simple/advanced). Example: simple
     * @bodyParam subject string required موضوعِ جلسه. Example: جلسهٔ هفتگیِ تیم
     * @bodyParam project_id integer شناسهٔ پروژهٔ میزبان. Example: 1
     * @bodyParam customer_file_id integer شناسهٔ پروندهٔ میزبان. Example: 2
     * @bodyParam location string مکانِ جلسه. Example: اتاق جلسات
     * @bodyParam held_at string تاریخ و زمانِ برگزاری (ISO 8601). Example: 2026-06-01T10:00:00Z
     * @bodyParam body string متنِ مشروحِ جلسه.
     * @bodyParam agenda_items string[] بندهای دستورِ جلسه. Example: ["بررسی پیشرفت","برنامهٔ هفته"]
     *
     * @response 201 {"success":true,"message":"صورتجلسه ساخته شد.","data":{"id":1,"subject":"جلسهٔ هفتگیِ تیم"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:simple,advanced'],
            'subject' => ['required', 'string', 'max:255'],
            'project_id' => ['nullable', 'integer'],
            'customer_file_id' => ['nullable', 'integer'],
            'location' => ['nullable', 'string', 'max:255'],
            'held_at' => ['nullable', 'date'],
            'body' => ['nullable', 'string'],
            'agenda_items' => ['nullable', 'array'],
            'agenda_items.*' => ['string'],
        ]);

        abort_if(
            empty($data['project_id']) && empty($data['customer_file_id']),
            422,
            'صورتجلسه باید درونِ یک پروژه یا پروندهٔ مشتری ساخته شود.',
        );

        $minute = MeetingMinute::create([
            'type' => $data['type'],
            'state' => 'draft',
            'subject' => $data['subject'],
            'project_id' => $data['project_id'] ?? null,
            'customer_file_id' => $data['customer_file_id'] ?? null,
            'location' => $data['location'] ?? null,
            'held_at' => $data['held_at'] ?? null,
            'body' => $data['body'] ?? null,
            'creator_id' => auth('api')->id(),
        ]);

        foreach ($data['agenda_items'] ?? [] as $index => $text) {
            $minute->agendaItems()->create(['text' => $text, 'position' => $index]);
        }

        return $this->created('صورتجلسه ساخته شد.', MeetingMinuteResource::make($minute->load('creator', 'agendaItems')));
    }

    /**
     * نمایشِ صورتجلسه
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ صورتجلسه.","data":{"id":1,"subject":"جلسهٔ هفتگی"}}
     */
    public function show(MeetingMinute $meetingMinute): JsonResponse
    {
        return $this->ok('جزئیاتِ صورتجلسه.', MeetingMinuteResource::make(
            $meetingMinute->load('creator', 'project', 'agendaItems', 'resolutions', 'participants'),
        ));
    }

    /**
     * ویرایشِ صورتجلسه
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam subject string موضوع.
     * @bodyParam body string متنِ مشروح.
     * @bodyParam state string وضعیت (draft/in_session/signing/operational). Example: in_session
     *
     * @response 200 {"success":true,"message":"صورتجلسه به‌روزرسانی شد."}
     */
    public function update(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $data = $request->validate([
            'subject' => ['sometimes', 'string', 'max:255'],
            'location' => ['sometimes', 'nullable', 'string'],
            'body' => ['sometimes', 'nullable', 'string'],
            'held_at' => ['sometimes', 'nullable', 'date'],
            'state' => ['sometimes', 'in:draft,in_session,signing,operational'],
            'is_template' => ['sometimes', 'boolean'],
        ]);

        $meetingMinute->update($data);

        return $this->ok('صورتجلسه به‌روزرسانی شد.', MeetingMinuteResource::make($meetingMinute));
    }

    /**
     * افزودنِ مصوبه
     *
     * هر مصوبه می‌تواند به‌صورتِ یک وظیفه برای فردِ مسئول ارجاع شود.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam text string required متنِ مصوبه. Example: تهیهٔ گزارشِ ماهانه
     * @bodyParam assigned_user_id integer شناسهٔ فردِ مسئول. Example: 3
     *
     * @response 201 {"success":true,"message":"مصوبه ثبت شد."}
     */
    public function addResolution(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $data = $request->validate([
            'text' => ['required', 'string'],
            'assigned_user_id' => ['nullable', 'integer'],
        ]);

        // مصوبهٔ دارای مسئول، در پروژهٔ میزبان به یک وظیفهٔ پیگیری تبدیل می‌شود.
        $taskId = null;
        if ($meetingMinute->project_id && ! empty($data['assigned_user_id'])) {
            $task = Task::create([
                'project_id' => $meetingMinute->project_id,
                'creator_id' => auth('api')->id(),
                'title' => $data['text'],
                'state' => 'active',
            ]);
            $task->taskAssignees()->create([
                'user_id' => $data['assigned_user_id'],
                'role' => 'assignee',
                'assigned_at' => now(),
            ]);
            $taskId = $task->id;
        }

        $resolution = $meetingMinute->resolutions()->create([
            'text' => $data['text'],
            'assigned_user_id' => $data['assigned_user_id'] ?? null,
            'task_id' => $taskId,
            'position' => $meetingMinute->resolutions()->count(),
        ]);

        return $this->created('مصوبه ثبت شد.', [
            'id' => $resolution->id,
            'text' => $resolution->text,
            'task_id' => $resolution->task_id,
            'assigned_user_id' => $resolution->assigned_user_id,
        ]);
    }

    /**
     * شروعِ جلسهٔ آنلاین
     *
     * @bodyParam conversation_id integer شناسهٔ گفتگوی مبدأ. Example: 1
     * @bodyParam project_id integer شناسهٔ پروژهٔ مبدأ. Example: 2
     *
     * @response 201 {"success":true,"message":"جلسهٔ آنلاین آغاز شد.","data":{"id":1,"room_token":"rm_a1b2c3","status":"active"}}
     */
    public function startOnline(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer'],
            'project_id' => ['nullable', 'integer'],
        ]);

        $meeting = OnlineMeeting::create([
            'conversation_id' => $data['conversation_id'] ?? null,
            'project_id' => $data['project_id'] ?? null,
            'starter_id' => auth('api')->id(),
            'room_token' => 'rm_' . Str::random(20),
            'status' => 'active',
            'started_at' => now(),
        ]);

        return $this->created('جلسهٔ آنلاین آغاز شد.', [
            'id' => $meeting->id,
            'room_token' => $meeting->room_token,
            'status' => $meeting->status,
        ]);
    }
}
