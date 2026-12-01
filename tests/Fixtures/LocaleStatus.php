<?php

declare(strict_types=1);

namespace Pharaonic\SmartEnum\Tests\Fixtures;

use Pharaonic\SmartEnum\SmartEnum;

/**
 * Upper-case names containing I, used only by the locale test so its check map is built under that locale.
 */
enum LocaleStatus: string
{
    use SmartEnum;

    case PENDING = 'pending';
    case IN_REVIEW = 'in_review';
    case IDLE = 'idle';
}
