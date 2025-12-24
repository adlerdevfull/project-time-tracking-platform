<?php

declare(strict_types=1);

namespace Application\Project\Queries;

use Domain\Project\Repositories\ProjectRepositoryInterface;
use Domain\Task\Repositories\TaskRepositoryInterface;
use Domain\TimeEntry\Repositories\TimeEntryRepositoryInterface;
use Illuminate\Support\Facades\Cache;

final readonly class ProjectReportHandler
{
    public function __construct(
        private ProjectRepositoryInterface $projects,
        private TaskRepositoryInterface $tasks,
        private TimeEntryRepositoryInterface $entries,
    ) {}

    public function dashboard(int $projectId): array
    {
        return Cache::remember("project_dashboard:{$projectId}", 300, function () use ($projectId) {
            $project = $this->projects->findById($projectId)
                ?? throw new \DomainException("Project not found");

            $tasks = $this->tasks->findByProjectId($projectId);
            $totalMinutes = $this->entries->totalMinutesByProject($projectId);

            $completed = count(array_filter($tasks, fn ($t) => $t->status->value === 'completed'));
            $totalTasks = count($tasks);
            $progress = $totalTasks > 0 ? round(($completed / $totalTasks) * 100, 1) : 0;

            $totalCost = $project->hourlyRateCents
                ? (int) round(($totalMinutes / 60) * $project->hourlyRateCents)
                : 0;

            $estimatedMinutes = array_sum(array_map(fn ($t) => $t->estimatedMinutes ?? 0, $tasks));
            $remainingMinutes = max(0, $estimatedMinutes - $totalMinutes);

            return [
                'project_id' => $projectId,
                'project_name' => $project->name,
                'status' => $project->status->value,
                'progress_percent' => $progress,
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completed,
                'total_hours' => round($totalMinutes / 60, 2),
                'remaining_hours' => round($remainingMinutes / 60, 2),
                'total_cost_cents' => $totalCost,
                'budget_cents' => $project->budgetCents,
                'is_over_budget' => $project->isOverBudget($totalCost),
                'is_overdue' => $project->isOverdue(),
            ];
        });
    }

    public function userReport(int $userId, string $from, string $to): array
    {
        $totalMinutes = $this->entries->totalMinutesByUser($userId, $from, $to);

        return [
            'user_id' => $userId,
            'period' => ['from' => $from, 'to' => $to],
            'total_hours' => round($totalMinutes / 60, 2),
            'total_minutes' => $totalMinutes,
        ];
    }
}
