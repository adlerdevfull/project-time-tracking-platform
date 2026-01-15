<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id, 'project_id' => $this->resource->projectId,
            'title' => $this->resource->title, 'status' => $this->resource->status->value,
            'priority' => $this->resource->priority->value, 'assignee_id' => $this->resource->assigneeId,
            'parent_task_id' => $this->resource->parentTaskId,
            'description' => $this->resource->description,
            'due_date' => $this->resource->dueDate?->format('Y-m-d'),
            'estimated_minutes' => $this->resource->estimatedMinutes,
            'is_subtask' => $this->resource->isSubtask(),
            'is_overdue' => $this->resource->isOverdue(),
        ];
    }
}
