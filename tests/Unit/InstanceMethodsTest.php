<?php

declare(strict_types=1);

use Pharaonic\SmartEnum\Tests\Fixtures\CrossedStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\IntStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\MixedCaseStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\StringStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\UnitStatus;

it('labels a case with its name by default', function () {
    foreach ([UnitStatus::class, StringStatus::class, IntStatus::class, MixedCaseStatus::class] as $enum) {
        foreach ($enum::cases() as $case) {
            expect($case->label())->toBe($case->name);
        }
    }
});

it('compares cases strictly with eq()', function () {
    expect(StringStatus::Active->eq(StringStatus::Active))->toBeTrue()
        ->and(StringStatus::Active->eq(StringStatus::Disabled))->toBeFalse()
        ->and(StringStatus::Active->eq(UnitStatus::Active))->toBeFalse()
        ->and(IntStatus::Active->eq(UnitStatus::Active))->toBeFalse();
});

it('matches a case, name or value with is() and isNot()', function (UnitEnum $case, UnitEnum|int|string $value, bool $expected) {
    /** @var UnitStatus|StringStatus|IntStatus|CrossedStatus $case */
    expect($case->is($value))->toBe($expected)
        ->and($case->isNot($value))->toBe(! $expected);
})->with([
    'same case' => [StringStatus::Active, StringStatus::Active, true],
    'other case' => [StringStatus::Active, StringStatus::Disabled, false],
    'same name in another enum' => [StringStatus::Active, UnitStatus::Active, false],
    'case name' => [StringStatus::Active, 'Active', true],
    'backing value' => [StringStatus::Active, 'active', true],
    'other case name' => [StringStatus::Active, 'Disabled', false],
    'other backing value' => [StringStatus::Active, 'disabled', false],
    'upper-case value' => [StringStatus::Active, 'ACTIVE', false],
    'int value' => [IntStatus::Active, 1, true],
    'int value as string' => [IntStatus::Active, '1', false],
    'int case name' => [IntStatus::Active, 'Active', true],
    'int other value' => [IntStatus::Active, 2, false],
    'zero is not a name' => [IntStatus::Pending, 'Pending', true],
    'zero is not an empty string' => [IntStatus::Pending, '', false],
    'unit case name' => [UnitStatus::Active, 'Active', true],
    'unit lower case' => [UnitStatus::Active, 'active', false],
    'unit int' => [UnitStatus::Active, 1, false],
    'own name over other value' => [CrossedStatus::Open, 'Open', true],
    'own value over other name' => [CrossedStatus::Open, 'Closed', true],
    'other own name' => [CrossedStatus::Closed, 'Closed', true],
    'other own value' => [CrossedStatus::Closed, 'Open', true],
]);

it('matches any of the given values with in() and notIn()', function (array $values, bool $expected) {
    expect(StringStatus::Active->in($values))->toBe($expected)
        ->and(StringStatus::Active->notIn($values))->toBe(! $expected);
})->with([
    'empty list' => [[], false],
    'matching case' => [[StringStatus::Pending, StringStatus::Active], true],
    'no matching case' => [[StringStatus::Pending, StringStatus::Disabled], false],
    'matching value' => [['pending', 'active'], true],
    'matching name' => [['Pending', 'Active'], true],
    'mixed kinds' => [[StringStatus::Pending, 'Disabled', 'active'], true],
    'nothing matches' => [[StringStatus::Pending, 'Disabled', 'archived', 1], false],
    'same name in another enum' => [[UnitStatus::Active], false],
]);

it('accepts an associative array in in()', function () {
    expect(StringStatus::Active->in(['first' => 'pending', 'second' => 'active']))->toBeTrue();
});

it('describes a case with info()', function (UnitEnum $case, array $expected) {
    /** @var UnitStatus|StringStatus|IntStatus $case */
    expect($case->info())->toBe($expected);
})->with([
    'string-backed' => [StringStatus::Active, ['name' => 'Active', 'value' => 'active', 'label' => 'Active']],
    'int-backed' => [IntStatus::Pending, ['name' => 'Pending', 'value' => 0, 'label' => 'Pending']],
    'unit' => [UnitStatus::Active, ['name' => 'Active', 'value' => 'Active', 'label' => 'Active']],
]);
