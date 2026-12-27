<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotAPair;

final class Helper
{
    public const string NAME = 'IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotAPair\Helper';

    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}

/**
 * @param list<string> $more
 */
function calls(string $s, string $method, Helper $helper, array $more): array
{
    $class = Helper::class;

    return [
        call_user_func([Helper::class], $s),
        call_user_func([Helper::class, 'shout', 'extra'], $s),
        call_user_func([0 => Helper::class, 1 => 'shout'], $s),
        call_user_func([Helper::class, 1 => 'shout'], $s),
        call_user_func([&$class, 'shout'], $s),
        call_user_func([Helper::class, &$method], $s),
        call_user_func([Helper::class, ...$more], $s),
        call_user_func([...$more, 'shout'], $s),
        call_user_func([Helper::class, ...'shout'], $s),
        call_user_func([$class, 'shout'], $s),
        call_user_func([Helper::class, $method], $s),
        call_user_func([Helper::NAME, 'shout'], $s),
        call_user_func([$helper, 'shout'], $s),
        call_user_func([$helper::class, 'shout'], $s),
    ];
}

?>
