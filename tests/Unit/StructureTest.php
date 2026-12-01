<?php

declare(strict_types=1);

use Pharaonic\SmartEnum\SmartEnum;
use Pharaonic\SmartEnum\Tests\Fixtures\IntStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\MixedCaseStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\StringStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\UnitStatus;

/**
 * Public API: method => [static, [parameter name => type], return type].
 *
 * @return array<string, array{bool, array<string, string>, string}>
 */
function smartEnumApi(): array
{
    return [
        'names' => [true, [], 'array'],
        'labels' => [true, [], 'array'],
        'values' => [true, [], 'array'],
        'options' => [true, [], 'array'],
        'fromName' => [true, ['name' => 'string'], 'static'],
        'tryFromName' => [true, ['name' => 'string'], '?static'],
        'hasName' => [true, ['name' => 'string'], 'bool'],
        'hasValue' => [true, ['value' => 'int|string'], 'bool'],
        'label' => [false, [], 'string'],
        'eq' => [false, ['enum' => 'UnitEnum'], 'bool'],
        '__call' => [false, ['name' => 'string', 'arguments' => 'array'], 'mixed'],
        'is' => [false, ['value' => 'UnitEnum|int|string'], 'bool'],
        'isNot' => [false, ['value' => 'UnitEnum|int|string'], 'bool'],
        'in' => [false, ['values' => 'array'], 'bool'],
        'notIn' => [false, ['values' => 'array'], 'bool'],
        'info' => [false, [], 'array'],
    ];
}

/**
 * Normalises a type to a string; union members are sorted (classes first) so declaration order does not matter.
 */
function describeType(?ReflectionType $type): string
{
    if ($type instanceof ReflectionUnionType) {
        $names = array_map(static fn(ReflectionType $member): string => describeType($member), $type->getTypes());
        usort($names, static fn(string $a, string $b): int => [ctype_lower($a[0]), $a] <=> [ctype_lower($b[0]), $b]);

        return implode('|', $names);
    }

    if ($type instanceof ReflectionNamedType) {
        return ($type->allowsNull() && $type->getName() !== 'mixed' ? '?' : '') . $type->getName();
    }

    return 'none';
}

it('is a trait', function () {
    expect(trait_exists(SmartEnum::class))->toBeTrue()
        ->and((new ReflectionClass(SmartEnum::class))->isTrait())->toBeTrue();
});

it('declares exactly the agreed API', function () {
    $declared = array_map(
        static fn(ReflectionMethod $method): string => $method->getName(),
        (new ReflectionClass(SmartEnum::class))->getMethods(),
    );
    $expected = array_keys(smartEnumApi());

    sort($declared);
    sort($expected);

    expect($declared)->toBe($expected);
});

it('has no state or nested traits', function () {
    $trait = new ReflectionClass(SmartEnum::class);

    expect($trait->getProperties())->toBe([])
        ->and($trait->getReflectionConstants())->toBe([])
        ->and($trait->getTraitNames())->toBe([]);
});

it('declares each method with its agreed signature', function (string $method) {
    [$static, $parameters, $return] = smartEnumApi()[$method];
    $reflection = new ReflectionMethod(SmartEnum::class, $method);

    expect($reflection->isPublic())->toBeTrue()
        ->and($reflection->isStatic())->toBe($static)
        ->and($reflection->isAbstract())->toBeFalse()
        ->and($reflection->getNumberOfParameters())->toBe(count($parameters))
        ->and($reflection->getNumberOfRequiredParameters())->toBe(count($parameters));

    foreach ($reflection->getParameters() as $index => $parameter) {
        $name = array_keys($parameters)[$index];

        expect($parameter->getName())->toBe($name)
            ->and($parameter->isVariadic())->toBeFalse()
            ->and($parameter->isPassedByReference())->toBeFalse()
            ->and(describeType($parameter->getType()))->toBe($parameters[$name]);
    }

    expect(describeType($reflection->getReturnType()))->toBe($return);
})->with(array_keys(smartEnumApi()));

it('uses no magic method besides __call()', function () {
    $trait = new ReflectionClass(SmartEnum::class);

    foreach (['__callStatic', '__get', '__set', '__isset', '__invoke'] as $magic) {
        expect($trait->hasMethod($magic))->toBeFalse();
    }
});

it('does not redefine native enum methods', function () {
    $trait = new ReflectionClass(SmartEnum::class);

    foreach (['cases', 'from', 'tryFrom'] as $native) {
        expect($trait->hasMethod($native))->toBeFalse();
    }
});

it('exposes the API on every fixture', function (string $enum) {
    $reflection = new ReflectionEnum($enum);

    expect($reflection->getTraitNames())->toContain(SmartEnum::class);

    foreach (smartEnumApi() as $method => [$static]) {
        expect($reflection->hasMethod($method))->toBeTrue()
            ->and($reflection->getMethod($method)->isStatic())->toBe($static);
    }
})->with([
    'unit' => [UnitStatus::class],
    'string-backed' => [StringStatus::class],
    'int-backed' => [IntStatus::class],
    'mixed-case' => [MixedCaseStatus::class],
]);

it('covers unit and backed enums in the fixtures', function () {
    foreach ([UnitStatus::class => null, StringStatus::class => 'string', IntStatus::class => 'int'] as $enum => $type) {
        $reflection = new ReflectionEnum($enum);

        expect($reflection->isBacked())->toBe($type !== null)
            ->and((string) $reflection->getBackingType())->toBe((string) $type)
            ->and(array_map(static fn(UnitEnum $case): string => $case->name, $enum::cases()))
            ->toBe(['Pending', 'Active', 'Disabled']);
    }
});
