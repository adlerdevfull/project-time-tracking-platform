<?php

declare(strict_types=1);

use Domain\Task\Entities\Task;
use Domain\Task\Enums\{Priority, TaskStatus};

test('task transitions correctly', function () {
    $task = new Task(1, 1, 'Test', TaskStatus::Pending);
    $task->transitionTo(TaskStatus::InProgress);
    expect($task->status)->toBe(TaskStatus::InProgress);
});

test('completed task cannot transition', function () {
    $task = new Task(1, 1, 'Test', TaskStatus::Completed);
    $task->transitionTo(TaskStatus::Pending);
})->throws(\DomainException::class);

test('blocked can go back to pending', function () {
    $task = new Task(1, 1, 'Test', TaskStatus::Blocked);
    $task->transitionTo(TaskStatus::Pending);
    expect($task->status)->toBe(TaskStatus::Pending);
});

test('detects overdue', function () {
    $task = new Task(1, 1, 'Test', TaskStatus::Pending, Priority::High, dueDate: new \DateTimeImmutable('-1 day'));
    expect($task->isOverdue())->toBeTrue();
});

test('completed is not overdue', function () {
    $task = new Task(1, 1, 'Test', TaskStatus::Completed, Priority::High, dueDate: new \DateTimeImmutable('-1 day'));
    expect($task->isOverdue())->toBeFalse();
});

test('identifies subtask', function () {
    $task = new Task(1, 1, 'Sub', parentTaskId: 5);
    expect($task->isSubtask())->toBeTrue();
});
