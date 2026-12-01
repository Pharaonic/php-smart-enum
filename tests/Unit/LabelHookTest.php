<?php

declare(strict_types=1);

/**
 * Runs tests/Fixtures/label-hook-run.php in a separate PHP process and decodes what it prints.
 *
 * @return array<string, mixed>
 */
function labelsWithHook(): array
{
    $script = dirname(__DIR__) . '/Fixtures/label-hook-run.php';
    exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script), $output, $status);

    expect($status)->toBe(0);

    return json_decode(implode("\n", $output), true, 512, JSON_THROW_ON_ERROR);
}

it('uses the global smart_enum_label() hook', function () {
    expect(labelsWithHook())->toMatchArray([
        'label' => 'ACTIVE',
        'labels' => ['PENDING', 'ACTIVE', 'DISABLED'],
        'options' => ['pending' => 'PENDING', 'active' => 'ACTIVE', 'disabled' => 'DISABLED'],
        'info' => 'ACTIVE',
    ]);
});

it('falls back to the case name when the hook returns no string', function () {
    expect(labelsWithHook())->toMatchArray(['unit' => 'Active', 'int' => 'Active']);
});

it('does not define the hook outside its own process', function () {
    expect(function_exists('smart_enum_label'))->toBeFalse();
});
