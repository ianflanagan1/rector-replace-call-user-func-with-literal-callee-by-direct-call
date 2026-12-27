<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\MethodGuards;

final class Counter
{
    public static function increment(int &$n): void
    {
        $n++;
    }

    public static function twice(int $n): int
    {
        return $n * 2;
    }
}

function calls(int $n, string $s): void
{
    call_user_func([Counter::class, 'increment'], $n);
    call_user_func([Counter::class, 'twice'], $s);
}

?>
