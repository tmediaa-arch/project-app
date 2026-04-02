<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Tenant\Pin;
use App\Models\Tenant\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «پروژه». */
class ProjectResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'color' => $this->color,
            'cover_image_path' => $this->cover_image_path,
            'type' => $this->type,
            'status' => $this->status,
            'progress_percent' => (float) $this->progress_percent,
            'advanced_settings' => $this->advanced_settings,
            'archived_at' => $this->archived_at?->toIso8601String(),
            'members_count' => $this->whenCounted('projectMembers'),
            'tasks_count' => $this->whenCounted('tasks'),
            'is_pinned' => Pin::where('user_id', auth('api')->id())
                ->where('pinnable_type', Project::class)
                ->where('pinnable_id', $this->id)
                ->exists(),
            'creator' => UserSummaryResource::make($this->whenLoaded('creator')),
            'members' => UserSummaryResource::collection($this->whenLoaded('members')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
