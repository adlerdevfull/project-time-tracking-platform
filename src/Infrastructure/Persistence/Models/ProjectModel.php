<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Models;

use Domain\Project\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Model;

class ProjectModel extends Model
{
    protected $table = 'projects';
    protected $fillable = ['name', 'client', 'status', 'budget_cents', 'hourly_rate_cents', 'deadline', 'description'];
    protected function casts(): array { return ['status' => ProjectStatus::class, 'deadline' => 'immutable_datetime']; }
    public function members() { return $this->belongsToMany(\App\Models\User::class, 'project_members', 'project_id', 'user_id')->withPivot('role'); }
    public function tasks() { return $this->hasMany(TaskModel::class, 'project_id'); }
}
