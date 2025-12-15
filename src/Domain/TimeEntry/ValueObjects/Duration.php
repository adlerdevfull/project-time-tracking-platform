<?php

declare(strict_types=1);

namespace Domain\TimeEntry\ValueObjects;

final readonly class Duration
{
    private const MAX_DAILY_MINUTES = 720; // 12h max per day

    public function __construct(
        public int $minutes,
    ) {
        if ($minutes < 1) {
            throw new \DomainException("Duration must be at least 1 minute");
        }
    }

    public static function fromHours(float $hours): self
    {
        return new self((int) round($hours * 60));
    }

    public function hours(): float
    {
        return round($this->minutes / 60, 2);
    }

    public function exceedsDailyLimit(int $existingMinutes): bool
    {
        return ($existingMinutes + $this->minutes) > self::MAX_DAILY_MINUTES;
    }

    public function add(self $other): self
    {
        return new self($this->minutes + $other->minutes);
    }

    public function toCost(int $hourlyRateCents): int
    {
        return (int) round(($this->minutes / 60) * $hourlyRateCents);
    }
}
