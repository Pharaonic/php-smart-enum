<?php

declare(strict_types=1);

use Pharaonic\SmartEnum\Tests\Fixtures\AmbiguousStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\IntStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\MixedCaseStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\StringStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\UnitStatus;

dataset('checks', function () {
    foreach ([UnitStatus::class, StringStatus::class, IntStatus::class] as $enum) {
        yield "{$enum}::isPending" => [$enum::Pending, 'isPending'];
        yield "{$enum}::isActive" => [$enum::Active, 'isActive'];
        yield "{$enum}::isDisabled" => [$enum::Disabled, 'isDisabled'];
    }

    yield 'PENDING' => [MixedCaseStatus::PENDING, 'isPending'];
    yield 'IN_COOKING' => [MixedCaseStatus::IN_COOKING, 'isInCooking'];
    yield 'InProgress' => [MixedCaseStatus::InProgress, 'isInProgress'];
    yield 'onHold' => [MixedCaseStatus::onHold, 'isOnHold'];
    yield 'HTTPError' => [MixedCaseStatus::HTTPError, 'isHTTPError'];
    yield 'Level2' => [MixedCaseStatus::Level2, 'isLevel2'];
    yield 'beside an ambiguous check' => [AmbiguousStatus::Done, 'isDone'];
});

it('is true only for the matching case', function (UnitEnum $case, string $method) {
    foreach ($case::cases() as $candidate) {
        expect($candidate->{$method}())->toBe($candidate === $case);
    }
})->with('checks');

it('ignores the arguments passed to a check', function (UnitEnum $case, string $method) {
    expect($case->{$method}('ignored', 1))->toBeTrue();
})->with('checks');

it('throws for a method that is not a check', function (string $method) {
    expect(fn() => MixedCaseStatus::PENDING->{$method}())
        ->toThrow(Error::class, 'Call to undefined method ' . MixedCaseStatus::class . "::{$method}()");
})->with([
    'unknown case' => ['isArchived'],
    'no is prefix' => ['pending'],
    'other prefix' => ['hasPending'],
    'raw upper-case name' => ['isPENDING'],
    'raw snake-case name' => ['isIN_COOKING'],
    'lower-case first letter' => ['isonHold'],
    'title-cased acronym' => ['isHttpError'],
    'all lower case' => ['isinprogress'],
    'capital prefix' => ['IsPending'],
    'protected enum method' => ['tag'],
]);

it('throws for a check shared by two cases', function () {
    AmbiguousStatus::Done->isInProgress();
})->throws(
    BadMethodCallException::class,
    'Call to ambiguous method ' . AmbiguousStatus::class . '::isInProgress(): matches cases IN_PROGRESS, InProgress.',
);
