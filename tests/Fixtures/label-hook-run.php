<?php

declare(strict_types=1);

/**
 * Prints the labels the trait produces once the global smart_enum_label() hook exists.
 *
 * Run in its own process: a global function cannot be undefined, so it must not leak into other tests.
 */

use Pharaonic\SmartEnum\Tests\Fixtures\IntStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\StringStatus;
use Pharaonic\SmartEnum\Tests\Fixtures\UnitStatus;

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/label-hook.php';

echo json_encode([
    'label' => StringStatus::Active->label(),
    'labels' => StringStatus::labels(),
    'options' => StringStatus::options(),
    'info' => StringStatus::Active->info()['label'],
    'unit' => UnitStatus::Active->label(),
    'int' => IntStatus::Active->label(),
], JSON_THROW_ON_ERROR);
