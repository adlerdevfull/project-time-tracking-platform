<?php

declare(strict_types=1);

namespace Domain\Project\Repositories;

use Domain\Project\Entities\Project;

interface ProjectRepositoryInterface
{
    public function findById(int $id): ?Project;
    /** @return Project[] */
    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array;
    public function count(array $filters = []): int;
    public function save(Project $project): Project;
    public function delete(int $id): void;
    public function findMemberIds(int $projectId): array;
    public function addMember(int $projectId, int $userId, string $role): void;
    public function removeMember(int $projectId, int $userId): void;
}
