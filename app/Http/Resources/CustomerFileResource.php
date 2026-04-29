<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «پروندهٔ مشتری». */
class CustomerFileResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customer_name,
            'business_name' => $this->business_name,
            'photo_path' => $this->photo_path,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'website' => $this->website,
            'email' => $this->email,
            'fax' => $this->fax,
            'economic_code' => $this->economic_code,
            'description' => $this->description,
            'status' => $this->status,
            'phone_numbers' => $this->whenLoaded('phoneNumbers', fn () => $this->phoneNumbers->map(fn ($p): array => [
                'id' => $p->id, 'number' => $p->number, 'label' => $p->label,
            ])),
            'representatives' => $this->whenLoaded('representatives', fn () => $this->representatives->map(fn ($r): array => [
                'id' => $r->id, 'name' => $r->name, 'phone' => $r->phone, 'role' => $r->role,
            ])),
            'labels' => $this->whenLoaded('labels', fn () => $this->labels->map(fn ($l): array => [
                'id' => $l->id, 'name' => $l->name, 'color' => $l->color,
            ])->values()),
            'members' => $this->whenLoaded('members', fn () => $this->members->map(fn ($u): array => [
                'id' => $u->id,
                'full_name' => trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? '')),
                'role' => $u->pivot->role ?? null,
            ])->values()),
            'creator' => $this->whenLoaded('creator', fn (): ?array => $this->creator ? [
                'id' => $this->creator->id,
                'full_name' => trim(($this->creator->first_name ?? '') . ' ' . ($this->creator->last_name ?? '')),
            ] : null),
            'conversation_id' => $this->whenLoaded('conversation', fn () => $this->conversation?->id),
            'phone_numbers_count' => $this->whenCounted('phoneNumbers'),
            'call_reports_count' => $this->whenCounted('callReports'),
            'sales_opportunities_count' => $this->whenCounted('salesOpportunities'),
            'financial_documents_count' => $this->whenCounted('financialDocuments'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
