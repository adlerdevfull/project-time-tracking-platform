<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repositories;

use Domain\TimeEntry\Entities\TimeEntry;
use Domain\TimeEntry\Repositories\TimeEntryRepositoryInterface;
use Domain\TimeEntry\ValueObjects\Duration;
use Infrastructure\Persistence\Models\TimeEntryModel;

final class EloquentTimeEntryRepository implements TimeEntryRepositoryInterface
{
    public function findById(int $id): ?TimeEntry
    {
        $model = TimeEntryModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUserAndDate(int $userId, \DateTimeImmutable $date): array
    {
        return TimeEntryModel::where('user_id', $userId)->where('date', $date->format('Y-m-d'))
            ->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function totalMinutesForUserOnDate(int $userId, \DateTimeImmutable $date): int
    {
        return (int) TimeEntryModel::where('user_id', $userId)->where('date', $date->format('Y-m-d'))->sum('minutes');
    }

    public function totalMinutesByProject(int $projectId): int
    {
        return (int) TimeEntryModel::where('project_id', $projectId)->where('approval_status', 'approved')->sum('minutes');
    }

    public function totalMinutesByUser(int $userId, ?string $from = null, ?string $to = null): int
    {
        $query = TimeEntryModel::where('user_id', $userId)->where('approval_status', 'approved');
        if ($from) $query->where('date', '>=', $from);
        if ($to) $query->where('date', '<=', $to);
        return (int) $query->sum('minutes');
    }

    public function paginate(int $page = 1, int $perPage = 15, array $filters = []): array
    {
        $query = TimeEntryModel::query();
        if (isset($filters['user_id'])) $query->where('user_id', $filters['user_id']);
        if (isset($filters['project_id'])) $query->where('project_id', $filters['project_id']);
        if (isset($filters['approval_status'])) $query->where('approval_status', $filters['approval_status']);
        if (isset($filters['from'])) $query->where('date', '>=', $filters['from']);
        if (isset($filters['to'])) $query->where('date', '<=', $filters['to']);

        return $query->offset(($page - 1) * $perPage)->limit($perPage)
            ->orderBy('date', 'desc')->get()
            ->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function count(array $filters = []): int
    {
        $query = TimeEntryModel::query();
        if (isset($filters['user_id'])) $query->where('user_id', $filters['user_id']);
        if (isset($filters['project_id'])) $query->where('project_id', $filters['project_id']);
        return $query->count();
    }

    public function save(TimeEntry $entry): TimeEntry
    {
        $model = $entry->id ? TimeEntryModel::findOrFail($entry->id) : new TimeEntryModel();
        $model->fill([
            'user_id' => $entry->userId, 'project_id' => $entry->projectId,
            'task_id' => $entry->taskId, 'minutes' => $entry->duration->minutes,
            'date' => $entry->date->format('Y-m-d'), 'approval_status' => $entry->approvalStatus->value,
            'description' => $entry->description, 'approved_by' => $entry->approvedBy,
            'timezone' => $entry->timezone,
        ]);
        $model->save();
        $entry->id = $model->id;
        return $entry;
    }

    public function delete(int $id): void { TimeEntryModel::destroy($id); }

    private function toDomain(TimeEntryModel $model): TimeEntry
    {
        return new TimeEntry(
            id: $model->id, userId: $model->user_id, projectId: $model->project_id,
            taskId: $model->task_id, duration: new Duration($model->minutes),
            date: $model->date, approvalStatus: $model->approval_status,
            description: $model->description, approvedBy: $model->approved_by,
            timezone: $model->timezone,
        );
    }
}
