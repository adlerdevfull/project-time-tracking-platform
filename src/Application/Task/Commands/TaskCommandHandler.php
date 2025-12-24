<?php

declare(strict_types=1);

namespace Application\Task\Commands;

use Domain\Task\Entities\Task;
use Domain\Task\Enums\Priority;
use Domain\Task\Enums\TaskStatus;
use Domain\Task\Repositories\TaskRepositoryInterface;

final readonly class TaskCommandHandler
{
    public function __construct(
        private TaskRepositoryInterface $tasks,
    ) {}

    public function create(array $data): Task
    {
        $task = new Task(
            id: null,
            projectId: $data['project_id'],
            title: $data['title'],
            priority: Priority::from($data['priority'] ?? 'medium'),
            assigneeId: $data['assignee_id'] ?? null,
            parentTaskId: $data['parent_task_id'] ?? null,
            description: $data['description'] ?? null,
            dueDate: isset($data['due_date']) ? new \DateTimeImmutable($data['due_date']) : null,
            estimatedMinutes: $data['estimated_minutes'] ?? null,
        );

        return $this->tasks->save($task);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->tasks->findById($id)
            ?? throw new \DomainException("Task not found");

        if (isset($data['title'])) $task->title = $data['title'];
        if (isset($data['description'])) $task->description = $data['description'];
        if (isset($data['priority'])) $task->priority = Priority::from($data['priority']);
        if (isset($data['assignee_id'])) $task->assign($data['assignee_id']);
        if (isset($data['due_date'])) $task->dueDate = new \DateTimeImmutable($data['due_date']);
        if (isset($data['estimated_minutes'])) $task->estimatedMinutes = $data['estimated_minutes'];

        return $this->tasks->save($task);
    }

    public function transition(int $id, TaskStatus $status): Task
    {
        $task = $this->tasks->findById($id)
            ?? throw new \DomainException("Task not found");

        $task->transitionTo($status);
        return $this->tasks->save($task);
    }

    public function delete(int $id): void
    {
        $this->tasks->findById($id)
            ?? throw new \DomainException("Task not found");
        $this->tasks->delete($id);
    }
}
