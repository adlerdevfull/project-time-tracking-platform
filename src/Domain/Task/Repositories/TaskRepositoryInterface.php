<?php

declare(strict_types=1);

namespace Domain\Task\Repositories;

use Domain\Task\Entities\Task;

interface TaskRepositoryInterface
{
    public function findById(int $id): ?Task;
    /** @return Task[] */
    public function findByProjectId(int $projectId, array $filters = []): array;
    /** @return Task[] */
    public function findSubtasks(int $parentId): array;
    /** @return Task[] */
    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array;
    public function count(array $filters = []): int;
    public function save(Task $task): Task;
    public function delete(int $id): void;
}
