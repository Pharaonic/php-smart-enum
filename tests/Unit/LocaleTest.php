<?php

declare(strict_types=1);

use Pharaonic\SmartEnum\CaseMethods;
use Pharaonic\SmartEnum\Tests\Fixtures\LocaleStatus;

/**
 * On PHP 8.1, strtoupper(), strtolower() and ucfirst() follow LC_CTYPE, and a Turkish locale maps I to a dotless i.
 */
function withTurkishLocale(callable $callback): void
{
    $previous = setlocale(LC_CTYPE, '0');
    $locale = setlocale(LC_CTYPE, 'tr_TR.UTF-8', 'tr_TR.utf8', 'tr_TR.ISO-8859-9', 'tr_TR', 'Turkish_Turkey.1254');

    if ($locale === false) {
        test()->markTestSkipped('No Turkish locale is installed.');
    }

    try {
        $callback();
    } finally {
        setlocale(LC_CTYPE, $previous === false ? 'C' : $previous);
    }
}

it('builds check names from ASCII letters only', function (string $case, string $method) {
    expect(CaseMethods::methodName($case))->toBe($method);
})->with([
    'upper-case word' => ['PENDING', 'isPending'],
    'upper-case words' => ['IN_REVIEW', 'isInReview'],
    'only I' => ['I', 'isI'],
    'leading I' => ['IDLE', 'isIdle'],
    'acronym word kept' => ['HTTPError', 'isHTTPError'],
    'lower-case first letter' => ['onHold', 'isOnHold'],
    'digits' => ['LEVEL_2', 'isLevel2'],
    'non-ASCII bytes kept' => ['ÉTÉ', 'isÉtÉ'],
]);

it('builds check names the same way under a Turkish locale', function () {
    withTurkishLocale(function () {
        expect(CaseMethods::methodName('PENDING'))->toBe('isPending')
            ->and(CaseMethods::methodName('IN_REVIEW'))->toBe('isInReview')
            ->and(LocaleStatus::PENDING->isPending())->toBeTrue()
            ->and(LocaleStatus::IN_REVIEW->isInReview())->toBeTrue()
            ->and(LocaleStatus::IDLE->isPending())->toBeFalse()
            ->and(LocaleStatus::IDLE->isIdle())->toBeTrue();
    });
});
