<?php

declare(strict_types=1);

namespace Domain\TimeEntry\Entities;

use Domain\TimeEntry\Enums\ApprovalStatus;
use Domain\TimeEntry\ValueObjects\Duration;

final class TimeEntry
{
    public function __construct(
        public ?int $id,
        public int $userId,
        public int $projectId,
        public ?int $taskId,
        public Duration $duration,
        public \DateTimeImmutable $date,
        public ApprovalStatus $approvalStatus = ApprovalStatus::Pending,
        public ?string $description = null,
        public ?int $approvedBy = null,
        public ?string $timezone = 'Europe/Madrid',
    ) {}

    public function approve(int $managerId): void
    {
        if ($this->approvalStatus !== ApprovalStatus::Pending) {
            throw new \DomainException("Only pending entries can be approved");
        }
        $this->approvalStatus = ApprovalStatus::Approved;
        $this->approvedBy = $managerId;
    }

    public function reject(int $managerId): void
    {
        if ($this->approvalStatus !== ApprovalStatus::Pending) {
            throw new \DomainException("Only pending entries can be rejected");
        }
        $this->approvalStatus = ApprovalStatus::Rejected;
        $this->approvedBy = $managerId;
    }

    public function cost(int $hourlyRateCents): int
    {
        return $this->duration->toCost($hourlyRateCents);
    }
}
