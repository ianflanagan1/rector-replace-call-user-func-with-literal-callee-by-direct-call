<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\FloatTakesPart;

function half(float $x): float
{
    return $x / 2;
}

function halfOf(int|string $either): float
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\FloatTakesPart\half', $either);
}

?>
