<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\Letter;
use App\Models\Tenant\LetterRegistry;
use App\Models\Tenant\RegistrySeries;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * @group ۱۷) دبیرخانه
 *
 * ثبت و شماره‌گذاریِ مکاتباتِ رسمیِ نامه‌ها — وارده/صادره/داخلی.
 * هر ثبت با یک شمارهٔ یکتا از یک سری شماره‌گذاری انجام می‌شود.
 *
 * @authenticated
 */
class SecretariatController extends ApiController
{
    /**
     * فهرستِ ثبت‌های دبیرخانه با فیلتر
     *
     * @queryParam search string جستجو بر اساس شماره/موضوع. Example: ۲۲۹
     * @queryParam type string فیلترِ نوع (inbound/outbound/internal/all). Example: inbound
     * @queryParam status string فیلتر (registered/pending/all). Example: pending
     * @queryParam from string تاریخِ ابتدا (ISO). Example: 2025-04-01
     * @queryParam to string تاریخِ انتها (ISO).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorizeSecretariat();

        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        if ($status === 'pending') {
            // نامه‌های بدونِ ثبت — منتظرِ ثبتِ رسمی.
            $letters = Letter::query()
                ->whereDoesntHave('registry')
                ->where('is_archived', false)
                ->with(['author', 'recipients.user'])
                ->when($search !== '', fn ($q) => $q->where('subject', 'like', "%{$search}%"))
                ->latest()
                ->limit(80)
                ->get();

            return $this->ok('فهرستِ منتظرِ ثبت.', $letters->map(fn ($l): array => $this->mapPendingLetter($l))->all());
        }

        $registries = LetterRegistry::query()
            ->with(['letter.author', 'letter.recipients.user', 'series', 'registeredBy'])
            ->when($type !== '' && $type !== 'all', fn ($q) => $q->where('type', $type))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%{$search}%")
                ->orWhereHas('letter', fn ($l) => $l->where('subject', 'like', "%{$search}%"))))
            ->when($from !== '', fn ($q) => $q->where('registered_at', '>=', Carbon::parse($from)))
            ->when($to !== '', fn ($q) => $q->where('registered_at', '<=', Carbon::parse($to)))
            ->latest('registered_at')
            ->limit(80)
            ->get();

        return $this->ok('فهرستِ دبیرخانه.', $registries->map(fn ($r): array => $this->mapRegistry($r))->all());
    }

    /**
     * شمارگرهای دبیرخانه برای نوارِ آمار
     *
     * @response 200 {"success":true,"message":"آمار دبیرخانه.","data":{"next_number":"1404/232","this_month":48,"inbound":28,"outbound":20,"pending":6}}
     */
    public function stats(): JsonResponse
    {
        $this->authorizeSecretariat();

        $monthStart = Carbon::now()->startOfMonth();
        $thisMonth = LetterRegistry::where('registered_at', '>=', $monthStart)->count();
        $inbound = LetterRegistry::where('type', 'inbound')->count();
        $outbound = LetterRegistry::where('type', 'outbound')->count();
        $pending = Letter::whereDoesntHave('registry')->where('is_archived', false)->count();

        $next = RegistrySeries::query()->latest('id')->first();
        $nextNumber = $next ? ($next->prefix ?? '') . $next->next_number . ($next->suffix ?? '') : '—';

        return $this->ok('آمار دبیرخانه.', [
            'next_number' => $nextNumber,
            'this_month' => $thisMonth,
            'inbound' => $inbound,
            'outbound' => $outbound,
            'pending' => $pending,
        ]);
    }

    /**
     * فهرستِ سری‌های شماره‌گذاری
     */
    public function series(): JsonResponse
    {
        $this->authorizeSecretariat();

        $series = RegistrySeries::query()
            ->withCount('registries')
            ->orderBy('title')
            ->get();

        return $this->ok('سری‌های شماره‌گذاری.', $series);
    }

    /**
     * ساختِ سری شماره‌گذاریِ جدید
     */
    public function storeSeries(Request $request): JsonResponse
    {
        $this->authorizeSecretariat();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:inbound,outbound,internal'],
            'prefix' => ['nullable', 'string', 'max:32'],
            'suffix' => ['nullable', 'string', 'max:32'],
            'next_number' => ['nullable', 'integer', 'min:1'],
        ]);

        $series = RegistrySeries::create([
            'title' => $data['title'],
            'type' => $data['type'],
            'prefix' => $data['prefix'] ?? null,
            'suffix' => $data['suffix'] ?? null,
            'next_number' => $data['next_number'] ?? 1,
        ]);

        return $this->created('سری ساخته شد.', $series);
    }

    /**
     * ثبتِ رسمیِ نامه (شماره‌گذاری)
     *
     * یک LetterRegistry برای نامه‌ای می‌سازد که هنوز ثبت نشده. شمارهٔ
     * بعدیِ سری اتمیک افزایش می‌یابد.
     *
     * @bodyParam letter_id integer required شناسهٔ نامه. Example: 5
     * @bodyParam registry_series_id integer required شناسهٔ سری. Example: 1
     * @bodyParam type string required نوع (inbound/outbound/internal). Example: outbound
     * @bodyParam raw_number string شمارهٔ اصلیِ نامهٔ وارده. Example: 123/الف
     * @bodyParam registered_at string تاریخِ ثبت (ISO). Example: 2025-05-20
     */
    public function register(Request $request): JsonResponse
    {
        $this->authorizeSecretariat();

        $data = $request->validate([
            'letter_id' => ['required', 'integer'],
            'registry_series_id' => ['required', 'integer'],
            'type' => ['required', 'in:inbound,outbound,internal'],
            'raw_number' => ['nullable', 'string', 'max:64'],
            'registered_at' => ['nullable', 'date'],
        ]);

        $letter = Letter::with('registry')->findOrFail($data['letter_id']);
        abort_if($letter->registry !== null, 422, 'این نامه پیش‌تر ثبت شده است.');

        $series = RegistrySeries::lockForUpdate()->findOrFail($data['registry_series_id']);
        $number = ($series->prefix ?? '') . $series->next_number . ($series->suffix ?? '');
        $series->increment('next_number');

        $registry = LetterRegistry::create([
            'letter_id' => $letter->id,
            'registry_series_id' => $series->id,
            'type' => $data['type'],
            'number' => $number,
            'raw_number' => $data['raw_number'] ?? null,
            'registered_at' => $data['registered_at'] ?? now()->toDateString(),
            'registered_by_user_id' => auth('api')->id(),
        ]);

        return $this->created('نامه ثبتِ رسمی شد.', $this->mapRegistry($registry->load(['letter.author', 'series', 'registeredBy'])));
    }

    /** نگاشتِ یک LetterRegistry به دیتایِ سطحی. */
    private function mapRegistry(LetterRegistry $r): array
    {
        $l = $r->letter;
        $author = $l?->author;

        return [
            'id' => $r->id,
            'number' => $r->number,
            'raw_number' => $r->raw_number,
            'type' => $r->type,
            'status' => 'registered',
            'registered_at' => $r->registered_at?->toIso8601String(),
            'letter' => $l ? [
                'id' => $l->id,
                'subject' => $l->subject,
                'is_archived' => (bool) $l->is_archived,
                'kind' => $l->kind,
            ] : null,
            'from' => $author ? [
                'id' => $author->id,
                'name' => trim(($author->first_name ?? '') . ' ' . ($author->last_name ?? '')),
                'role' => $author->role,
            ] : null,
            'to' => $l?->recipients?->take(3)->map(fn ($rec): array => [
                'id' => $rec->user?->id,
                'name' => $rec->user ? trim(($rec->user->first_name ?? '') . ' ' . ($rec->user->last_name ?? '')) : '—',
            ])->values()->all() ?? [],
            'to_count' => $l?->recipients?->count() ?? 0,
            'series' => $r->series ? [
                'id' => $r->series->id,
                'title' => $r->series->title,
            ] : null,
            'registered_by' => $r->registeredBy ? [
                'id' => $r->registeredBy->id,
                'name' => trim(($r->registeredBy->first_name ?? '') . ' ' . ($r->registeredBy->last_name ?? '')),
            ] : null,
        ];
    }

    /** نگاشتِ یک Letter بدونِ ثبت برای فهرستِ منتظر. */
    private function mapPendingLetter(Letter $l): array
    {
        $author = $l->author;

        return [
            'id' => null,
            'number' => null,
            'raw_number' => null,
            'type' => null,
            'status' => 'pending',
            'registered_at' => $l->created_at?->toIso8601String(),
            'letter' => [
                'id' => $l->id,
                'subject' => $l->subject,
                'is_archived' => (bool) $l->is_archived,
                'kind' => $l->kind,
            ],
            'from' => $author ? [
                'id' => $author->id,
                'name' => trim(($author->first_name ?? '') . ' ' . ($author->last_name ?? '')),
                'role' => $author->role,
            ] : null,
            'to' => $l->recipients->take(3)->map(fn ($rec): array => [
                'id' => $rec->user?->id,
                'name' => $rec->user ? trim(($rec->user->first_name ?? '') . ' ' . ($rec->user->last_name ?? '')) : '—',
            ])->values()->all(),
            'to_count' => $l->recipients->count(),
            'series' => null,
            'registered_by' => null,
        ];
    }

    /** بررسیِ مجوزِ دسترسی به دبیرخانه. */
    private function authorizeSecretariat(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('secretariat');

        abort_unless($allowed, 403, 'برای دسترسی به دبیرخانه مجوز ندارید.');
    }
}
