<?php

declare(strict_types=1);

use Domain\TimeEntry\Entities\TimeEntry;
use Domain\TimeEntry\Enums\ApprovalStatus;
use Domain\TimeEntry\ValueObjects\Duration;

test('approve sets status and manager', function () {
    $entry = new TimeEntry(1, 1, 1, null, new Duration(60), new \DateTimeImmutable());
    $entry->approve(5);
    expect($entry->approvalStatus)->toBe(ApprovalStatus::Approved);
    expect($entry->approvedBy)->toBe(5);
});

test('cannot approve already approved', function () {
    $entry = new TimeEntry(1, 1, 1, null, new Duration(60), new \DateTimeImmutable(), ApprovalStatus::Approved);
    $entry->approve(5);
})->throws(\DomainException::class);

test('reject sets status', function () {
    $entry = new TimeEntry(1, 1, 1, null, new Duration(60), new \DateTimeImmutable());
    $entry->reject(5);
    expect($entry->approvalStatus)->toBe(ApprovalStatus::Rejected);
});

test('calculates cost', function () {
    $entry = new TimeEntry(1, 1, 1, null, Duration::fromHours(3), new \DateTimeImmutable());
    expect($entry->cost(4000))->toBe(12000); // 3h * 40€/h
});
