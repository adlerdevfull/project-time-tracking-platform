<?php

declare(strict_types=1);

namespace Application\TimeEntry\Commands;

use Domain\TimeEntry\Entities\TimeEntry;
use Domain\TimeEntry\Enums\ApprovalStatus;
use Domain\TimeEntry\Repositories\TimeEntryRepositoryInterface;
use Domain\TimeEntry\ValueObjects\Duration;

final readonly class TimeEntryCommandHandler
{
    public function __construct(
        private TimeEntryRepositoryInterface $entries,
    ) {}

    public function log(array $data): TimeEntry
    {
        $date = new \DateTimeImmutable($data['date']);
        $duration = Duration::fromHours($data['hours']);

        $existingMinutes = $this->entries->totalMinutesForUserOnDate($data['user_id'], $date);

        if ($duration->exceedsDailyLimit($existingMinutes)) {
            throw new \DomainException("Daily time limit exceeded (max 12h). Already logged: " . round($existingMinutes / 60, 1) . "h");
        }

        $entry = new TimeEntry(
            id: null,
            userId: $data['user_id'],
            projectId: $data['project_id'],
            taskId: $data['task_id'] ?? null,
            duration: $duration,
            date: $date,
            description: $data['description'] ?? null,
            timezone: $data['timezone'] ?? 'Europe/Madrid',
        );

        return $this->entries->save($entry);
    }

    public function approve(int $entryId, int $managerId): TimeEntry
    {
        $entry = $this->entries->findById($entryId)
            ?? throw new \DomainException("Time entry not found");

        $entry->approve($managerId);
        return $this->entries->save($entry);
    }

    public function reject(int $entryId, int $managerId): TimeEntry
    {
        $entry = $this->entries->findById($entryId)
            ?? throw new \DomainException("Time entry not found");

        $entry->reject($managerId);
        return $this->entries->save($entry);
    }

    public function delete(int $entryId): void
    {
        $entry = $this->entries->findById($entryId)
            ?? throw new \DomainException("Time entry not found");

        if ($entry->approvalStatus === ApprovalStatus::Approved) {
            throw new \DomainException("Cannot delete approved time entries");
        }

        $this->entries->delete($entryId);
    }
}
