<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PollResource;
use App\Models\Tenant\Conversation;
use App\Models\Tenant\Poll;
use App\Models\Tenant\PollOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۷) نظرسنجی
 *
 * نظرسنجی درونِ گفتگوها — موتورِ نظرسنجیِ مشترک.
 *
 * @authenticated
 */
class PollController extends ApiController
{
    /**
     * فهرستِ نظرسنجی‌های یک گفتگو
     *
     * @queryParam conversation_id integer required شناسهٔ گفتگو. Example: 1
     *
     * @response 200 {"success":true,"message":"فهرستِ نظرسنجی‌ها.","data":[{"id":1,"title":"زمانِ جلسه","state":"started"}]}
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate(['conversation_id' => ['required', 'integer']]);
        $conversation = Conversation::findOrFail($request->integer('conversation_id'));
        $this->authorizeMember($conversation);

        $polls = $conversation->polls()->with('questions.options')->latest()->get();

        return $this->ok('فهرستِ نظرسنجی‌ها.', PollResource::collection($polls));
    }

    /**
     * ساختِ نظرسنجی
     *
     * @bodyParam conversation_id integer required شناسهٔ گفتگوی میزبان. Example: 1
     * @bodyParam title string required عنوانِ نظرسنجی. Example: زمانِ مناسبِ جلسه
     * @bodyParam mode string حالت (normal/secret/multi/quiz/survey/quiz_survey). Example: normal
     * @bodyParam questions object[] required سؤال‌ها؛ هر سؤال شاملِ text و options است.
     *
     * @response 201 {"success":true,"message":"نظرسنجی ساخته شد.","data":{"id":1,"title":"زمانِ مناسبِ جلسه"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'mode' => ['nullable', 'in:normal,secret,multi,quiz,survey,quiz_survey'],
            'is_quiz' => ['nullable', 'boolean'],
            'results_visibility' => ['nullable', 'in:participants,creator_only,all'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.text' => ['required', 'string'],
            'questions.*.multi_answer' => ['nullable', 'boolean'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            // گزینه می‌تواند رشته باشد یا {text, is_correct} برای حالتِ آزمون
            'questions.*.options.*' => ['required'],
        ]);

        $conversation = Conversation::findOrFail($data['conversation_id']);
        $this->authorizeMember($conversation);

        $poll = $conversation->polls()->create([
            'creator_id' => auth('api')->id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'mode' => $data['mode'] ?? 'normal',
            'is_quiz' => (bool) ($data['is_quiz'] ?? false),
            'results_visibility' => $data['results_visibility'] ?? 'participants',
            'state' => 'started',
            'started_at' => now(),
        ]);

        foreach ($data['questions'] as $qIndex => $question) {
            $pollQuestion = $poll->questions()->create([
                'text' => $question['text'],
                'position' => $qIndex,
                'multi_answer' => (bool) ($question['multi_answer'] ?? false),
            ]);
            foreach ($question['options'] as $oIndex => $opt) {
                if (is_array($opt)) {
                    $pollQuestion->options()->create([
                        'text' => (string) ($opt['text'] ?? ''),
                        'position' => $oIndex,
                        'is_correct' => (bool) ($opt['is_correct'] ?? false),
                    ]);
                } else {
                    $pollQuestion->options()->create([
                        'text' => (string) $opt,
                        'position' => $oIndex,
                        'is_correct' => false,
                    ]);
                }
            }
        }

        return $this->created('نظرسنجی ساخته شد.', PollResource::make($poll->load('questions.options')));
    }

    /**
     * نمایشِ نظرسنجی
     *
     * @urlParam poll integer required شناسهٔ نظرسنجی. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ نظرسنجی.","data":{"id":1,"title":"زمانِ مناسبِ جلسه"}}
     */
    public function show(Poll $poll): JsonResponse
    {
        $this->authorizeMember($poll->conversation);

        return $this->ok('جزئیاتِ نظرسنجی.', PollResource::make($poll->load('questions.options')));
    }

    /**
     * ثبتِ رأی
     *
     * @urlParam poll integer required شناسهٔ نظرسنجی. Example: 1
     * @bodyParam option_ids integer[] required شناسهٔ گزینه‌های انتخاب‌شده. Example: [3]
     *
     * @response 200 {"success":true,"message":"رأیِ شما ثبت شد."}
     * @response 422 scenario="نظرسنجیِ بسته" {"success":false,"message":"این نظرسنجی فعال نیست."}
     */
    public function vote(Request $request, Poll $poll): JsonResponse
    {
        $this->authorizeMember($poll->conversation);

        if ($poll->state !== 'started') {
            return $this->fail('این نظرسنجی فعال نیست.', 422);
        }

        $data = $request->validate([
            'option_ids' => ['required', 'array', 'min:1'],
            'option_ids.*' => ['integer'],
        ]);

        $userId = auth('api')->id();
        // گروه‌بندیِ رأی‌ها بر اساسِ پرسش — تا چندپاسخی را پشتیبانی کنیم (آیتم #94)
        $byQuestion = [];
        foreach ($data['option_ids'] as $optionId) {
            $option = PollOption::whereHas('question', fn ($q) => $q->where('poll_id', $poll->id))
                ->findOrFail($optionId);
            $byQuestion[$option->poll_question_id][] = $option;
        }

        foreach ($byQuestion as $qid => $options) {
            $question = $options[0]->question;
            $multi = (bool) ($question->multi_answer ?? false);

            if (! $multi) {
                // تک‌پاسخی — رأی‌های قبلیِ کاربر روی این پرسش را حذف می‌کنیم
                \App\Models\Tenant\PollVote::where('poll_question_id', $qid)
                    ->where('user_id', $userId)
                    ->delete();
                $toInsert = [end($options)];
            } else {
                $toInsert = $options;
            }

            foreach ($toInsert as $opt) {
                $opt->votes()->firstOrCreate([
                    'poll_question_id' => $qid,
                    'user_id' => $userId,
                ], ['voted_at' => now()]);
            }
        }

        return $this->ok('رأیِ شما ثبت شد.');
    }

    /**
     * پایانِ نظرسنجی
     *
     * @urlParam poll integer required شناسهٔ نظرسنجی. Example: 1
     *
     * @response 200 {"success":true,"message":"نظرسنجی پایان یافت.","data":{"id":1,"state":"ended"}}
     */
    public function close(Poll $poll): JsonResponse
    {
        abort_unless($poll->creator_id === auth('api')->id(), 403, 'فقط سازندهٔ نظرسنجی می‌تواند آن را ببندد.');

        $poll->update(['state' => 'ended', 'ended_at' => now()]);

        return $this->ok('نظرسنجی پایان یافت.', PollResource::make($poll));
    }

    /** بررسیِ عضویتِ کاربرِ جاری در گفتگو. */
    private function authorizeMember(Conversation $conversation): void
    {
        abort_unless(
            $conversation->members()->whereKey(auth('api')->id())->exists(),
            403,
            'به این گفتگو دسترسی ندارید.',
        );
    }
}
