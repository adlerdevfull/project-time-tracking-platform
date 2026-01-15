<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id, 'name' => $this->resource->name,
            'client' => $this->resource->client, 'status' => $this->resource->status->value,
            'budget' => $this->resource->budgetCents / 100,
            'hourly_rate' => $this->resource->hourlyRateCents ? $this->resource->hourlyRateCents / 100 : null,
            'deadline' => $this->resource->deadline?->format('Y-m-d'),
            'description' => $this->resource->description,
            'is_overdue' => $this->resource->isOverdue(),
        ];
    }
}
