<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repositories;

use Domain\Task\Entities\Task;
use Domain\Task\Repositories\TaskRepositoryInterface;
use Infrastructure\Persistence\Models\TaskModel;

final class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function findById(int $id): ?Task
    {
        $model = TaskModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByProjectId(int $projectId, array $filters = []): array
    {
        $query = TaskModel::where('project_id', $projectId);
        if (isset($filters['status'])) $query->where('status', $filters['status']);
        return $query->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function findSubtasks(int $parentId): array
    {
        return TaskModel::where('parent_task_id', $parentId)->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array
    {
        $query = TaskModel::query();
        if (isset($filters['project_id'])) $query->where('project_id', $filters['project_id']);
        if (isset($filters['status'])) $query->where('status', $filters['status']);
        if (isset($filters['assignee_id'])) $query->where('assignee_id', $filters['assignee_id']);
        if (isset($filters['priority'])) $query->where('priority', $filters['priority']);

        return $query->offset(($page - 1) * $perPage)->limit($perPage)
            ->orderBy($filters['sort'] ?? 'priority', $filters['direction'] ?? 'desc')
            ->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function count(array $filters = []): int
    {
        $query = TaskModel::query();
        if (isset($filters['project_id'])) $query->where('project_id', $filters['project_id']);
        if (isset($filters['status'])) $query->where('status', $filters['status']);
        return $query->count();
    }

    public function save(Task $task): Task
    {
        $model = $task->id ? TaskModel::findOrFail($task->id) : new TaskModel();
        $model->fill([
            'project_id' => $task->projectId, 'title' => $task->title,
            'status' => $task->status->value, 'priority' => $task->priority->value,
            'assignee_id' => $task->assigneeId, 'parent_task_id' => $task->parentTaskId,
            'description' => $task->description, 'due_date' => $task->dueDate,
            'estimated_minutes' => $task->estimatedMinutes,
        ]);
        $model->save();
        $task->id = $model->id;
        return $task;
    }

    public function delete(int $id): void { TaskModel::destroy($id); }

    private function toDomain(TaskModel $model): Task
    {
        return new Task(
            id: $model->id, projectId: $model->project_id, title: $model->title,
            status: $model->status, priority: $model->priority,
            assigneeId: $model->assignee_id, parentTaskId: $model->parent_task_id,
            description: $model->description, dueDate: $model->due_date,
            estimatedMinutes: $model->estimated_minutes,
        );
    }
}
