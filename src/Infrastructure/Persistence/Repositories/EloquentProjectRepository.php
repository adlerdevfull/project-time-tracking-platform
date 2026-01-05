<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repositories;

use Domain\Project\Entities\Project;
use Domain\Project\Repositories\ProjectRepositoryInterface;
use Infrastructure\Persistence\Models\ProjectModel;
use Illuminate\Support\Facades\DB;

final class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function findById(int $id): ?Project
    {
        $model = ProjectModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array
    {
        $query = ProjectModel::query();
        if (isset($filters['status'])) $query->where('status', $filters['status']);
        if (isset($filters['client'])) $query->where('client', 'ilike', "%{$filters['client']}%");

        return $query->offset(($page - 1) * $perPage)->limit($perPage)
            ->orderBy($filters['sort'] ?? 'id', $filters['direction'] ?? 'desc')
            ->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function count(array $filters = []): int
    {
        $query = ProjectModel::query();
        if (isset($filters['status'])) $query->where('status', $filters['status']);
        return $query->count();
    }

    public function save(Project $project): Project
    {
        $model = $project->id ? ProjectModel::findOrFail($project->id) : new ProjectModel();
        $model->fill([
            'name' => $project->name,
            'client' => $project->client,
            'status' => $project->status->value,
            'budget_cents' => $project->budgetCents,
            'hourly_rate_cents' => $project->hourlyRateCents,
            'deadline' => $project->deadline,
            'description' => $project->description,
        ]);
        $model->save();
        $project->id = $model->id;
        $project->createdAt = $model->created_at ? new \DateTimeImmutable($model->created_at->toDateTimeString()) : null;
        return $project;
    }

    public function delete(int $id): void { ProjectModel::destroy($id); }

    public function findMemberIds(int $projectId): array
    {
        return DB::table('project_members')->where('project_id', $projectId)->pluck('user_id')->all();
    }

    public function addMember(int $projectId, int $userId, string $role): void
    {
        DB::table('project_members')->updateOrInsert(
            ['project_id' => $projectId, 'user_id' => $userId],
            ['role' => $role]
        );
    }

    public function removeMember(int $projectId, int $userId): void
    {
        DB::table('project_members')->where('project_id', $projectId)->where('user_id', $userId)->delete();
    }

    private function toDomain(ProjectModel $model): Project
    {
        return new Project(
            id: $model->id, name: $model->name, client: $model->client,
            status: $model->status, budgetCents: $model->budget_cents ?? 0,
            hourlyRateCents: $model->hourly_rate_cents,
            deadline: $model->deadline, description: $model->description,
            createdAt: $model->created_at ? new \DateTimeImmutable($model->created_at->toDateTimeString()) : null,
        );
    }
}
