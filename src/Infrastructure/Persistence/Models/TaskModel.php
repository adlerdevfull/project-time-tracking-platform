<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Models;

use Domain\Task\Enums\{Priority, TaskStatus};
use Illuminate\Database\Eloquent\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $fillable = ['project_id', 'title', 'status', 'priority', 'assignee_id', 'parent_task_id', 'description', 'due_date', 'estimated_minutes'];
    protected function casts(): array { return ['status' => TaskStatus::class, 'priority' => Priority::class, 'due_date' => 'immutable_datetime']; }
    public function subtasks() { return $this->hasMany(self::class, 'parent_task_id'); }
    public function project() { return $this->belongsTo(ProjectModel::class, 'project_id'); }
}
