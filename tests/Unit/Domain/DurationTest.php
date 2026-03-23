<?php

declare(strict_types=1);

use Domain\TimeEntry\ValueObjects\Duration;

test('creates from hours', function () {
    $d = Duration::fromHours(2.5);
    expect($d->minutes)->toBe(150);
    expect($d->hours())->toBe(2.5);
});

test('rejects zero minutes', function () {
    new Duration(0);
})->throws(\DomainException::class);

test('exceeds daily limit', function () {
    $d = Duration::fromHours(4);
    expect($d->exceedsDailyLimit(540))->toBeTrue(); // 9h + 4h > 12h
    expect($d->exceedsDailyLimit(300))->toBeFalse(); // 5h + 4h < 12h
});

test('calculates cost', function () {
    $d = Duration::fromHours(2);
    expect($d->toCost(5000))->toBe(10000); // 2h * 50€/h = 100€
});

test('adds durations', function () {
    $a = new Duration(60);
    $b = new Duration(90);
    expect($a->add($b)->minutes)->toBe(150);
});
