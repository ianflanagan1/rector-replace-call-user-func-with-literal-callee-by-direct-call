<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames;

/**
 * @method static string magic(string $s)
 */
final class Helper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }

    public static function __callStatic(string $name, array $arguments): string
    {
        return $name;
    }
}

function calls(string $s): array
{
    return [
        call_user_func('::shout', $s),
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames\Helper::', $s),
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames\Helper::shout::shout', $s),
        call_user_func('\\\\IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames\Helper::shout', $s),
        call_user_func(['\\\\IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames\Helper', 'shout'], $s),
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\\\\MalformedMethodNames\Helper::shout', $s),
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MalformedMethodNames\NoSuchClass::shout', $s),
        call_user_func([Helper::class, 'noSuchMethod'], $s),
        call_user_func([Helper::class, 'magic'], $s),
    ];
}

?>
