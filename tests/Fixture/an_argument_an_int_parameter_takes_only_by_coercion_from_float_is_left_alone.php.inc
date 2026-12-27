<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\FloatForInt;

function twice(int $n): int
{
    return $n * 2;
}

function twiceOf(int|float $either): int
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\FloatForInt\twice', $either);
}

?>
