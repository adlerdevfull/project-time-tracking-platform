<?php

declare(strict_types=1);

namespace Domain\TimeEntry\Repositories;

use Domain\TimeEntry\Entities\TimeEntry;

interface TimeEntryRepositoryInterface
{
    public function findById(int $id): ?TimeEntry;
    /** @return TimeEntry[] */
    public function findByUserAndDate(int $userId, \DateTimeImmutable $date): array;
    public function totalMinutesForUserOnDate(int $userId, \DateTimeImmutable $date): int;
    /** @return TimeEntry[] */
    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array;
    public function count(array $filters = []): int;
    public function save(TimeEntry $entry): TimeEntry;
    public function delete(int $id): void;
    public function totalMinutesByProject(int $projectId): int;
    public function totalMinutesByUser(int $userId, ?string $from = null, ?string $to = null): int;
}
