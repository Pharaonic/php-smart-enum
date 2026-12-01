<?php

declare(strict_types=1);

use Pharaonic\SmartEnum\Tests\Fixtures\IntStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\MixedCaseStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\StringStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\UnitStatus;

dataset('enums', [
    'unit' => [UnitStatus::class, ['Pending', 'Active', 'Disabled']],
    'string-backed' => [StringStatus::class, ['pending', 'active', 'disabled']],
    'int-backed' => [IntStatus::class, [0, 1, 2]],
]);

dataset('unknown names', [
    'unknown name' => ['Archived'],
    'different case' => ['active'],
    'backing value' => ['pending'],
    'empty string' => [''],
]);

it('lists the case names', function (string $enum) {
    expect($enum::names())->toBe(['Pending', 'Active', 'Disabled']);
})->with('enums');

it('keeps case names as declared', function () {
    expect(MixedCaseStatus::names())->toBe(['PENDING', 'IN_COOKING', 'InProgress', 'onHold', 'HTTPError', 'Level2']);
});

it('lists the case labels', function (string $enum) {
    expect($enum::labels())->toBe(['Pending', 'Active', 'Disabled']);
})->with('enums');

it('lists backing values, or case names on unit enums', function (string $enum, array $values) {
    expect($enum::values())->toBe($values);
})->with('enums');

it('keys the labels by value in options()', function (string $enum, array $values) {
    expect($enum::options())->toBe(array_combine($values, ['Pending', 'Active', 'Disabled']));
})->with('enums');

it('finds a case by name', function (string $enum) {
    foreach ($enum::cases() as $case) {
        expect($enum::fromName($case->name))->toBe($case)
            ->and($enum::tryFromName($case->name))->toBe($case);
    }
})->with('enums');

it('returns null for an unknown name', function (string $name) {
    expect(StringStatus::tryFromName($name))->toBeNull()
        ->and(StringStatus::hasName($name))->toBeFalse();
})->with('unknown names');

it('throws for an unknown name', function (string $name) {
    expect(fn() => StringStatus::fromName($name))
        ->toThrow(ValueError::class, "No case with name {$name} in enum " . StringStatus::class . '.');
})->with('unknown names');

it('checks case names exactly with hasName()', function (string $enum) {
    expect($enum::hasName('Active'))->toBeTrue()
        ->and($enum::hasName('ACTIVE'))->toBeFalse()
        ->and($enum::hasName('Archived'))->toBeFalse();
})->with('enums');

it('checks values strictly with hasValue()', function (string $enum, int|string $value, bool $expected) {
    expect($enum::hasValue($value))->toBe($expected);
})->with([
    'string value' => [StringStatus::class, 'active', true],
    'string case name' => [StringStatus::class, 'Active', false],
    'string unknown' => [StringStatus::class, 'archived', false],
    'int value' => [IntStatus::class, 1, true],
    'int value as string' => [IntStatus::class, '1', false],
    'int unknown' => [IntStatus::class, 3, false],
    'unit case name' => [UnitStatus::class, 'Active', true],
    'unit lower case' => [UnitStatus::class, 'active', false],
    'unit int' => [UnitStatus::class, 1, false],
]);
