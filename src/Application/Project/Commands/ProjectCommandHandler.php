<?php

declare(strict_types=1);

namespace Application\Project\Commands;

use Domain\Project\Entities\Project;
use Domain\Project\Enums\ProjectStatus;
use Domain\Project\Repositories\ProjectRepositoryInterface;

final readonly class ProjectCommandHandler
{
    public function __construct(
        private ProjectRepositoryInterface $projects,
    ) {}

    public function create(array $data): Project
    {
        $project = new Project(
            id: null,
            name: $data['name'],
            client: $data['client'],
            budgetCents: $data['budget_cents'] ?? 0,
            hourlyRateCents: $data['hourly_rate_cents'] ?? null,
            deadline: isset($data['deadline']) ? new \DateTimeImmutable($data['deadline']) : null,
            description: $data['description'] ?? null,
        );

        return $this->projects->save($project);
    }

    public function update(int $id, array $data): Project
    {
        $project = $this->projects->findById($id)
            ?? throw new \DomainException("Project not found");

        if (isset($data['name'])) $project->name = $data['name'];
        if (isset($data['client'])) $project->client = $data['client'];
        if (isset($data['description'])) $project->description = $data['description'];
        if (isset($data['budget_cents'])) $project->budgetCents = $data['budget_cents'];
        if (isset($data['hourly_rate_cents'])) $project->hourlyRateCents = $data['hourly_rate_cents'];
        if (isset($data['deadline'])) $project->deadline = new \DateTimeImmutable($data['deadline']);

        return $this->projects->save($project);
    }

    public function transition(int $id, ProjectStatus $status): Project
    {
        $project = $this->projects->findById($id)
            ?? throw new \DomainException("Project not found");

        $project->transitionTo($status);
        return $this->projects->save($project);
    }

    public function addMember(int $projectId, int $userId, string $role = 'member'): void
    {
        $this->projects->findById($projectId)
            ?? throw new \DomainException("Project not found");

        $this->projects->addMember($projectId, $userId, $role);
    }

    public function removeMember(int $projectId, int $userId): void
    {
        $this->projects->removeMember($projectId, $userId);
    }
}
