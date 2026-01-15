<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TimeEntryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id, 'user_id' => $this->resource->userId,
            'project_id' => $this->resource->projectId, 'task_id' => $this->resource->taskId,
            'hours' => $this->resource->duration->hours(), 'minutes' => $this->resource->duration->minutes,
            'date' => $this->resource->date->format('Y-m-d'),
            'approval_status' => $this->resource->approvalStatus->value,
            'description' => $this->resource->description,
            'approved_by' => $this->resource->approvedBy,
            'timezone' => $this->resource->timezone,
        ];
    }
}
