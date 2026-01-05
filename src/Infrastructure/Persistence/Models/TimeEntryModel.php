<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Models;

use Domain\TimeEntry\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Model;

class TimeEntryModel extends Model
{
    protected $table = 'time_entries';
    protected $fillable = ['user_id', 'project_id', 'task_id', 'minutes', 'date', 'approval_status', 'description', 'approved_by', 'timezone'];
    protected function casts(): array { return ['approval_status' => ApprovalStatus::class, 'date' => 'immutable_date']; }
}
