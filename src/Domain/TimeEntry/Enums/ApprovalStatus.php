<?php

declare(strict_types=1);

namespace Domain\TimeEntry\Enums;

enum ApprovalStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
