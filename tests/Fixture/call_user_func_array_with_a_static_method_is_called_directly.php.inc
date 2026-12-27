<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayStaticMethod;

final class Helper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}

/**
 * @param list<string> $args
 */
function shout(array $args): string
{
    return call_user_func_array([Helper::class, 'shout'], $args);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayStaticMethod;

final class Helper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}

/**
 * @param list<string> $args
 */
function shout(array $args): string
{
    return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayStaticMethod\Helper::shout(...$args);
}

?>
