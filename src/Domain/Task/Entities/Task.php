<?php

declare(strict_types=1);

namespace Domain\Task\Entities;

use Domain\Task\Enums\Priority;
use Domain\Task\Enums\TaskStatus;

final class Task
{
    public function __construct(
        public ?int $id,
        public int $projectId,
        public string $title,
        public TaskStatus $status = TaskStatus::Pending,
        public Priority $priority = Priority::Medium,
        public ?int $assigneeId = null,
        public ?int $parentTaskId = null,
        public ?string $description = null,
        public ?\DateTimeImmutable $dueDate = null,
        public ?int $estimatedMinutes = null,
    ) {}

    public function transitionTo(TaskStatus $newStatus): void
    {
        if (!$this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(
                "Cannot transition task from {$this->status->value} to {$newStatus->value}"
            );
        }
        $this->status = $newStatus;
    }

    public function isSubtask(): bool
    {
        return $this->parentTaskId !== null;
    }

    public function isOverdue(): bool
    {
        return $this->dueDate && $this->dueDate < new \DateTimeImmutable()
            && $this->status !== TaskStatus::Completed;
    }

    public function assign(int $userId): void
    {
        $this->assigneeId = $userId;
    }
}
