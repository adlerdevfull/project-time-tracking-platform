<?php

declare(strict_types=1);

namespace Domain\Project\Entities;

use Domain\Project\Enums\ProjectStatus;

final class Project
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $client,
        public ProjectStatus $status = ProjectStatus::Planning,
        public int $budgetCents = 0,
        public ?int $hourlyRateCents = null,
        public ?\DateTimeImmutable $deadline = null,
        public ?string $description = null,
        public ?\DateTimeImmutable $createdAt = null,
    ) {}

    public function transitionTo(ProjectStatus $newStatus): void
    {
        if (!$this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(
                "Cannot transition project from {$this->status->value} to {$newStatus->value}"
            );
        }
        $this->status = $newStatus;
    }

    public function isOverBudget(int $totalCostCents): bool
    {
        return $this->budgetCents > 0 && $totalCostCents > $this->budgetCents;
    }

    public function isOverdue(): bool
    {
        return $this->deadline && $this->deadline < new \DateTimeImmutable()
            && !in_array($this->status, [ProjectStatus::Completed, ProjectStatus::Cancelled]);
    }
}
