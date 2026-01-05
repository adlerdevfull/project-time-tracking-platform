<?php

declare(strict_types=1);

namespace App\Providers;

use Domain\Project\Repositories\ProjectRepositoryInterface;
use Domain\Task\Repositories\TaskRepositoryInterface;
use Domain\TimeEntry\Repositories\TimeEntryRepositoryInterface;
use Infrastructure\Persistence\Repositories\{EloquentProjectRepository, EloquentTaskRepository, EloquentTimeEntryRepository};
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProjectRepositoryInterface::class, EloquentProjectRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, EloquentTaskRepository::class);
        $this->app->bind(TimeEntryRepositoryInterface::class, EloquentTimeEntryRepository::class);
    }
}
