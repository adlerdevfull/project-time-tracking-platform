<?php

declare(strict_types=1);

use Domain\Project\Entities\Project;
use Domain\Project\Enums\ProjectStatus;

test('project transitions', function () {
    $p = new Project(1, 'Test', 'Client', ProjectStatus::Planning);
    $p->transitionTo(ProjectStatus::Active);
    expect($p->status)->toBe(ProjectStatus::Active);
});

test('completed cannot transition', function () {
    $p = new Project(1, 'Test', 'Client', ProjectStatus::Completed);
    $p->transitionTo(ProjectStatus::Active);
})->throws(\DomainException::class);

test('detects over budget', function () {
    $p = new Project(1, 'Test', 'Client', budgetCents: 100000);
    expect($p->isOverBudget(150000))->toBeTrue();
    expect($p->isOverBudget(50000))->toBeFalse();
});

test('detects overdue', function () {
    $p = new Project(1, 'Test', 'Client', ProjectStatus::Active, deadline: new \DateTimeImmutable('-1 day'));
    expect($p->isOverdue())->toBeTrue();
});

test('completed is not overdue', function () {
    $p = new Project(1, 'Test', 'Client', ProjectStatus::Completed, deadline: new \DateTimeImmutable('-1 day'));
    expect($p->isOverdue())->toBeFalse();
});
