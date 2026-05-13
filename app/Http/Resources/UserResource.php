<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ کاملِ API برای «کاربر» — پروفایل و اطلاعاتِ اکانت. */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mobile' => $this->mobile,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => trim($this->first_name . ' ' . $this->last_name),
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'locale' => $this->locale ?? null,
            'avatar_path' => $this->avatar_path,
            'birthday' => $this->birthday?->toDateString(),
            'two_factor_enabled' => (bool) $this->two_factor_enabled,
            'activity_hidden' => (bool) $this->activity_hidden,
            'presence_status' => $this->presence_status,
            'status_message' => $this->status_message,
            'background_preference' => $this->background_preference,
            'position' => OrganizationalPositionResource::make($this->whenLoaded('organizationalPosition')),
            'last_seen_at' => $this->last_seen_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
