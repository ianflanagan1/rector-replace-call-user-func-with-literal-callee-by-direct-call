<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Source;

/**
 * A class the tests' bootstrap gives an alias, as class_alias() does at runtime, so that PHPStan knows it
 * by both names.
 */
final class AliasedHelper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}
