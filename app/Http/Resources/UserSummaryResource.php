<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * خروجیِ سبکِ API برای «کاربر» — برای استفاده در فهرست‌ها و رابطه‌های تودرتو
 * (فرستندهٔ پیام، انجام‌دهندهٔ وظیفه و …).
 */
class UserSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => trim($this->first_name . ' ' . $this->last_name),
            'mobile' => $this->mobile,
            'avatar_path' => $this->avatar_path,
            'role' => $this->role,
            'status' => $this->status,
            'presence_status' => $this->presence_status,
            'position' => OrganizationalPositionResource::make($this->whenLoaded('organizationalPosition')),
            'permission_keys' => $this->whenLoaded(
                'permissionGrants',
                fn () => $this->permissionGrants->pluck('permission_key')->values(),
            ),
        ];
    }
}
