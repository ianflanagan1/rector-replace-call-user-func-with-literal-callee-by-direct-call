<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NoDiscard;

#[\NoDiscard]
function next(int $n): int
{
    return $n + 1;
}

function step(int $n): void
{
    call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NoDiscard\next', $n);
}

?>
