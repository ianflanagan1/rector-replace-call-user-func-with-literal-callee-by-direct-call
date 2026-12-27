<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\TakesReference;

function increment(int &$n): void
{
    $n++;
}

/**
 * @param list<int> $a
 */
function calls(int $n, array $a): void
{
    call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\TakesReference\increment', $n);
    call_user_func('sort', $a);
}

?>
