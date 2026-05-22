<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\MeetingMinuteResource;
use App\Models\Tenant\MeetingMinute;
use App\Models\Tenant\MeetingParticipant;
use App\Models\Tenant\OnlineMeeting;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @group ۱۴) جلسات و صورتجلسه
 *
 * صورتجلسه‌ها (ساده و پیشرفته) و جلساتِ تصویریِ آنلاین.
 *
 * صورتجلسهٔ پیشرفته یک گردش‌کارِ سه‌مرحله‌ای دارد: پیش‌نویس ←
 * در حال تشکیل ← امضا و ارجاع. پس از ارسال برای امضا، قفلِ ویرایش
 * می‌شود و با امضای «نصف به‌علاوهٔ یک» عملیاتی شده و مصوبات به وظیفه
 * ارجاع می‌شوند (F-MEET-3).
 *
 * @authenticated
 */
class MeetingController extends ApiController
{
    /** نقش‌های مجازِ شرکت‌کننده در صورتجلسهٔ پیشرفته. */
    private const PARTICIPANT_ROLES = ['expert', 'chair', 'secretary', 'observer', 'attendee'];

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
     * @bodyParam type string required نوع (simple/advanced). Example: advanced
     * @bodyParam subject string required موضوعِ جلسه. Example: جلسهٔ هفتگیِ تیم
     * @bodyParam project_id integer شناسهٔ پروژهٔ میزبان. Example: 1
     * @bodyParam customer_file_id integer شناسهٔ پروندهٔ میزبان. Example: 2
     * @bodyParam location string مکانِ جلسه. Example: اتاق جلسات
     * @bodyParam held_at string تاریخ و زمانِ برگزاری (ISO 8601). Example: 2026-06-01T10:00:00Z
     * @bodyParam body string متنِ مشروحِ جلسه.
     * @bodyParam agenda_items string[] بندهای دستورِ جلسه. Example: ["بررسی پیشرفت","برنامهٔ هفته"]
     * @bodyParam reminder_interval_minutes integer فاصلهٔ یادآوریِ پیامکی (دقیقه). Example: 60
     * @bodyParam sms_invites_enabled boolean فعال‌بودنِ دعوتِ پیامکی. Example: true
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
            'reminder_interval_minutes' => ['nullable', 'integer', 'min:0'],
            'sms_invites_enabled' => ['nullable', 'boolean'],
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
            'reminder_interval_minutes' => $data['reminder_interval_minutes'] ?? null,
            'sms_invites_enabled' => $data['sms_invites_enabled'] ?? false,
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
     * صورتجلسهٔ پیشرفتهٔ پیش‌نویس که زمانِ شروعش گذشته باشد، خودکار به
     * مرحلهٔ «در حال تشکیل» می‌رود.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ صورتجلسه.","data":{"id":1,"subject":"جلسهٔ هفتگی"}}
     */
    public function show(MeetingMinute $meetingMinute): JsonResponse
    {
        $this->autoAdvance($meetingMinute);

        return $this->ok('جزئیاتِ صورتجلسه.', MeetingMinuteResource::make(
            $meetingMinute->load(
                'creator',
                'project',
                'agendaItems',
                'resolutions',
                'participants.user',
                'reports.author',
            ),
        ));
    }

    /**
     * ویرایشِ صورتجلسه
     *
     * صورتجلسهٔ پیشرفته پس از ارسال برای امضا قفلِ ویرایش است.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam subject string موضوع.
     * @bodyParam body string متنِ مشروح.
     *
     * @response 200 {"success":true,"message":"صورتجلسه به‌روزرسانی شد."}
     * @response 423 scenario="قفل‌شده" {"success":false,"message":"صورتجلسهٔ ارسال‌شده برای امضا قفلِ ویرایش است."}
     */
    public function update(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $this->authorizeManage($meetingMinute);
        $this->assertNotLocked($meetingMinute);

        $data = $request->validate([
            'subject' => ['sometimes', 'string', 'max:255'],
            'location' => ['sometimes', 'nullable', 'string'],
            'body' => ['sometimes', 'nullable', 'string'],
            'held_at' => ['sometimes', 'nullable', 'date'],
            'reminder_interval_minutes' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'sms_invites_enabled' => ['sometimes', 'boolean'],
            'is_template' => ['sometimes', 'boolean'],
        ]);

        $meetingMinute->update($data);

        return $this->ok('صورتجلسه به‌روزرسانی شد.', MeetingMinuteResource::make($meetingMinute));
    }

    /**
     * افزودنِ مصوبه
     *
     * در صورتجلسهٔ ساده، مصوبهٔ دارای مسئول بی‌درنگ به وظیفه تبدیل می‌شود؛
     * در صورتجلسهٔ پیشرفته، ارجاع به وظیفه هنگامِ عملیاتی‌شدن انجام می‌شود.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam text string required متنِ مصوبه. Example: تهیهٔ گزارشِ ماهانه
     * @bodyParam assigned_user_id integer شناسهٔ فردِ مسئول. Example: 3
     *
     * @response 201 {"success":true,"message":"مصوبه ثبت شد."}
     */
    public function addResolution(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $this->authorizeManage($meetingMinute);
        $this->assertNotLocked($meetingMinute);

        $data = $request->validate([
            'text' => ['required', 'string'],
            'assigned_user_id' => ['nullable', 'integer'],
        ]);

        // در صورتجلسهٔ ساده، مصوبهٔ دارای مسئول بی‌درنگ به وظیفه تبدیل می‌شود.
        $taskId = null;
        if ($meetingMinute->type === 'simple' && $meetingMinute->project_id && ! empty($data['assigned_user_id'])) {
            $taskId = $this->createResolutionTask($meetingMinute, $data['text'], (int) $data['assigned_user_id']);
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
     * افزودنِ شرکت‌کننده به صورتجلسهٔ پیشرفته
     *
     * شرکت‌کننده می‌تواند کاربرِ داخلی (user_id) یا فردِ خارجی
     * (external_name + external_phone) باشد.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam user_id integer شناسهٔ کاربرِ داخلی. Example: 4
     * @bodyParam external_name string نامِ شرکت‌کنندهٔ خارجی. Example: مهندس رضایی
     * @bodyParam external_phone string تلفنِ شرکت‌کنندهٔ خارجی. Example: 09120000000
     * @bodyParam role string required نقش (expert/chair/secretary/observer/attendee). Example: chair
     *
     * @response 201 {"success":true,"message":"شرکت‌کننده افزوده شد."}
     */
    public function addParticipant(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $this->authorizeManage($meetingMinute);
        $this->assertNotLocked($meetingMinute);

        $data = $request->validate([
            'user_id' => ['nullable', 'integer', 'required_without:external_name'],
            'external_name' => ['nullable', 'string', 'max:255', 'required_without:user_id'],
            'external_phone' => ['nullable', 'string', 'max:32'],
            'role' => ['required', 'in:' . implode(',', self::PARTICIPANT_ROLES)],
        ]);

        $isInternal = ! empty($data['user_id']);
        $participant = $meetingMinute->participants()->create([
            'user_id' => $isInternal ? $data['user_id'] : null,
            'external_name' => $isInternal ? null : ($data['external_name'] ?? null),
            'external_phone' => $isInternal ? null : ($data['external_phone'] ?? null),
            'role' => $data['role'],
            'attendance_status' => 'pending',
            'invited_at' => $meetingMinute->sms_invites_enabled ? now() : null,
        ]);

        return $this->created('شرکت‌کننده افزوده شد.', ['id' => $participant->id]);
    }

    /**
     * حذفِ شرکت‌کننده
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @urlParam participant integer required شناسهٔ شرکت‌کننده. Example: 7
     *
     * @response 200 {"success":true,"message":"شرکت‌کننده حذف شد."}
     */
    public function removeParticipant(MeetingMinute $meetingMinute, MeetingParticipant $participant): JsonResponse
    {
        $this->authorizeManage($meetingMinute);
        $this->assertNotLocked($meetingMinute);
        $this->assertParticipantBelongs($meetingMinute, $participant);

        $participant->delete();

        return $this->ok('شرکت‌کننده حذف شد.');
    }

    /**
     * ثبتِ حضوروغیابِ شرکت‌کننده
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @urlParam participant integer required شناسهٔ شرکت‌کننده. Example: 7
     * @bodyParam attendance_status string required وضعیت (pending/present/absent). Example: present
     *
     * @response 200 {"success":true,"message":"حضوروغیاب ثبت شد."}
     */
    public function setAttendance(Request $request, MeetingMinute $meetingMinute, MeetingParticipant $participant): JsonResponse
    {
        $this->authorizeManage($meetingMinute);
        $this->assertParticipantBelongs($meetingMinute, $participant);

        $data = $request->validate([
            'attendance_status' => ['required', 'in:pending,present,absent'],
            'attendance_note' => ['nullable', 'string', 'max:255'],
        ]);

        $participant->update($data);

        return $this->ok('حضوروغیاب ثبت شد.');
    }

    /**
     * ثبتِ امضای شرکت‌کننده
     *
     * با رسیدنِ امضاها به «نصف به‌علاوهٔ یک»، صورتجلسه عملیاتی شده و
     * مصوبات به وظیفه ارجاع می‌شوند.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @urlParam participant integer required شناسهٔ شرکت‌کننده. Example: 7
     *
     * @response 200 {"success":true,"message":"امضا ثبت شد."}
     * @response 422 scenario="خارج از مرحلهٔ امضا" {"success":false,"message":"این صورتجلسه در مرحلهٔ امضا نیست."}
     */
    public function sign(MeetingMinute $meetingMinute, MeetingParticipant $participant): JsonResponse
    {
        $this->assertParticipantBelongs($meetingMinute, $participant);
        abort_unless($meetingMinute->state === 'signing', 422, 'این صورتجلسه در مرحلهٔ امضا نیست.');

        $user = auth('api')->user();
        $isSelf = $participant->user_id !== null && $participant->user_id === $user->id;
        $isSecretary = $meetingMinute->creator_id === $user->id || in_array($user->role, ['owner', 'admin'], true);
        abort_unless($isSelf || $isSecretary, 403, 'تنها خودِ شرکت‌کننده یا دبیرِ جلسه می‌تواند امضا را ثبت کند.');

        if (! $participant->signed_at) {
            $participant->update(['signed_at' => now()]);
            $this->evaluateSignatures($meetingMinute);
        }

        return $this->ok('امضا ثبت شد.', MeetingMinuteResource::make(
            $meetingMinute->load('participants.user', 'resolutions'),
        ));
    }

    /**
     * افزودنِ گزارشِ جلسه
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam body string required متنِ گزارش. Example: جلسه رأس ساعت آغاز شد.
     *
     * @response 201 {"success":true,"message":"گزارش ثبت شد."}
     */
    public function addReport(Request $request, MeetingMinute $meetingMinute): JsonResponse
    {
        $this->authorizeManage($meetingMinute);

        $data = $request->validate(['body' => ['required', 'string']]);

        $report = $meetingMinute->reports()->create([
            'author_id' => auth('api')->id(),
            'body' => $data['body'],
        ]);

        return $this->created('گزارش ثبت شد.', ['id' => $report->id, 'body' => $report->body]);
    }

    /**
     * ارسالِ صورتجلسهٔ پیشرفته برای امضا
     *
     * صورتجلسه را به مرحلهٔ «امضا و ارجاع» می‌برد و قفلِ ویرایش می‌کند.
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     *
     * @response 200 {"success":true,"message":"صورتجلسه برای امضا ارسال شد."}
     */
    public function sendForSignature(MeetingMinute $meetingMinute): JsonResponse
    {
        $this->authorizeManage($meetingMinute);

        abort_unless($meetingMinute->type === 'advanced', 422, 'فقط صورتجلسهٔ پیشرفته گردش‌کارِ امضا دارد.');
        abort_unless(in_array($meetingMinute->state, ['draft', 'in_session'], true), 422, 'این صورتجلسه پیش‌تر برای امضا ارسال شده است.');
        abort_if($meetingMinute->participants()->count() === 0, 422, 'پیش از ارسال برای امضا باید دستِ‌کم یک شرکت‌کننده تعریف شود.');

        $meetingMinute->update(['state' => 'signing']);

        return $this->ok('صورتجلسه برای امضا ارسال شد.', MeetingMinuteResource::make(
            $meetingMinute->load('participants.user', 'resolutions'),
        ));
    }

    /**
     * ارسالِ پیامکِ گروهی به اعضای جلسه
     *
     * @urlParam meeting_minute integer required شناسهٔ صورتجلسه. Example: 1
     * @bodyParam body string required متنِ پیامک. Example: با تشکر از حضور شما.
     *
     * @response 200 {"success":true,"message":"پیامک به اعضا ارسال شد.","data":{"sent":5}}
     */
    public function sendSms(Request $request, MeetingMinute $meetingMinute, \App\Services\KavenegarSmsService $sms): JsonResponse
    {
        $this->authorizeManage($meetingMinute);

        $data = $request->validate(['body' => ['required', 'string', 'max:480']]);

        $recipients = $meetingMinute->participants()
            ->with('user')
            ->get()
            ->map(fn ($p) => $p->external_phone ?: ($p->user->mobile ?? null))
            ->filter()
            ->unique()
            ->values();

        $sent = 0;
        foreach ($recipients as $mobile) {
            try {
                $sms->send((string) $mobile, $data['body']);
                $sent++;
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $this->ok('پیامک به اعضا ارسال شد.', ['sent' => $sent]);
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

    /**
     * انتقالِ خودکارِ صورتجلسهٔ پیشرفته از «پیش‌نویس» به «در حال تشکیل»
     * در صورتی که زمانِ شروعِ تعریف‌شده گذشته باشد.
     */
    private function autoAdvance(MeetingMinute $minute): void
    {
        if ($minute->type === 'advanced'
            && $minute->state === 'draft'
            && $minute->held_at !== null
            && $minute->held_at->isPast()) {
            $minute->update(['state' => 'in_session']);
        }
    }

    /** اطمینان از باز بودنِ صورتجلسه برای ویرایش. */
    private function assertNotLocked(MeetingMinute $minute): void
    {
        abort_if(
            $minute->type === 'advanced' && in_array($minute->state, ['signing', 'operational'], true),
            423,
            'صورتجلسهٔ ارسال‌شده برای امضا قفلِ ویرایش است.',
        );
    }

    /** اطمینان از تعلقِ شرکت‌کننده به همین صورتجلسه. */
    private function assertParticipantBelongs(MeetingMinute $minute, MeetingParticipant $participant): void
    {
        abort_unless($participant->meeting_minute_id === $minute->id, 404, 'شرکت‌کننده در این صورتجلسه نیست.');
    }

    /** فقط سازندهٔ صورتجلسه، مدیرِ پروژه یا مدیرِ میزکار می‌تواند آن را مدیریت کند. */
    private function authorizeManage(MeetingMinute $minute): void
    {
        $user = auth('api')->user();

        if ($minute->creator_id === $user->id || in_array($user->role, ['owner', 'admin'], true)) {
            return;
        }

        $isProjectManager = $minute->project_id !== null && Project::whereKey($minute->project_id)
            ->whereHas('members', fn ($q) => $q->whereKey($user->id)->where('project_members.role', 'manager'))
            ->exists();

        abort_unless($isProjectManager, 403, 'برای مدیریتِ این صورتجلسه دسترسی ندارید.');
    }

    /**
     * بررسیِ امضاها؛ با رسیدن به «نصف به‌علاوهٔ یک»، صورتجلسه عملیاتی
     * شده و مصوبات به وظیفه ارجاع می‌شوند.
     */
    private function evaluateSignatures(MeetingMinute $minute): void
    {
        if ($minute->state !== 'signing') {
            return;
        }

        $total = $minute->participants()->count();
        if ($total === 0) {
            return;
        }

        $signed = $minute->participants()->whereNotNull('signed_at')->count();
        if ($signed >= intdiv($total, 2) + 1) {
            $minute->update(['state' => 'operational']);
            $this->referResolutions($minute);
        }
    }

    /** ارجاعِ مصوباتِ دارای مسئول به وظیفه (هنگامِ عملیاتی‌شدن). */
    private function referResolutions(MeetingMinute $minute): void
    {
        if ($minute->project_id === null) {
            return;
        }

        $resolutions = $minute->resolutions()
            ->whereNull('task_id')
            ->whereNotNull('assigned_user_id')
            ->get();

        foreach ($resolutions as $resolution) {
            $taskId = $this->createResolutionTask($minute, $resolution->text, (int) $resolution->assigned_user_id);
            $resolution->update(['task_id' => $taskId]);
        }
    }

    /** ساختِ یک وظیفهٔ پیگیری از یک مصوبه و برگرداندنِ شناسهٔ آن. */
    private function createResolutionTask(MeetingMinute $minute, string $title, int $assigneeId): int
    {
        $task = Task::create([
            'project_id' => $minute->project_id,
            'creator_id' => $minute->creator_id,
            'title' => $title,
            'state' => 'active',
        ]);

        $task->taskAssignees()->create([
            'user_id' => $assigneeId,
            'role' => 'assignee',
            'assigned_at' => now(),
        ]);

        return $task->id;
    }

    /** لغوِ یک درخواستِ جلسهٔ آنلاین از داشبورد (آیتم #199). */
    public function cancelOnline(OnlineMeeting $onlineMeeting): JsonResponse
    {
        $userId = auth('api')->id();
        abort_unless(
            $onlineMeeting->creator_id === $userId
                || in_array(auth('api')->user()->role, ['owner', 'admin'], true),
            403,
            'فقط ایجادکننده یا مدیران می‌توانند جلسه را لغو کنند.',
        );

        $onlineMeeting->update(['state' => 'cancelled', 'ended_at' => now()]);

        return $this->ok('جلسهٔ آنلاین لغو شد.');
    }
}
