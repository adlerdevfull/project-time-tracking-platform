<?php

declare(strict_types=1);

namespace Domain\Project\Enums;

enum ProjectStatus: string
{
    case Planning = 'planning';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Planning => in_array($next, [self::Active, self::Cancelled]),
            self::Active => in_array($next, [self::OnHold, self::Completed, self::Cancelled]),
            self::OnHold => in_array($next, [self::Active, self::Cancelled]),
            self::Completed, self::Cancelled => false,
        };
    }
}
