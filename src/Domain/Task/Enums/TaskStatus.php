<?php

declare(strict_types=1);

namespace Domain\Task\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Blocked = 'blocked';

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Pending => in_array($next, [self::InProgress, self::Blocked]),
            self::InProgress => in_array($next, [self::Completed, self::Blocked, self::Pending]),
            self::Blocked => in_array($next, [self::Pending, self::InProgress]),
            self::Completed => false,
        };
    }
}
