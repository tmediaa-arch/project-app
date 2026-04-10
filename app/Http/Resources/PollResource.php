<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Tenant\PollVote;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «نظرسنجی». */
class PollResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $myOptionIds = PollVote::whereHas('question', fn ($q) => $q->where('poll_id', $this->id))
            ->where('user_id', auth('api')->id())
            ->pluck('poll_option_id');

        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'title' => $this->title,
            'description' => $this->description,
            'mode' => $this->mode,
            'result_visibility' => $this->result_visibility,
            'state' => $this->state,
            'is_template' => (bool) $this->is_template,
            'creator_id' => $this->creator_id,
            'has_voted' => $myOptionIds->isNotEmpty(),
            'my_option_ids' => $myOptionIds,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
            'questions' => $this->whenLoaded('questions', fn () => $this->questions->map(fn ($q): array => [
                'id' => $q->id,
                'text' => $q->text,
                'position' => $q->position,
                'options' => $q->options->map(fn ($o): array => [
                    'id' => $o->id,
                    'text' => $o->text,
                    'is_correct' => (bool) $o->is_correct,
                    'votes_count' => $o->votes_count ?? $o->votes()->count(),
                ]),
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
