<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicNeedsCoercion;

function sum(int ...$numbers): int
{
    return array_sum($numbers);
}

function total(int $a, string $b): int
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicNeedsCoercion\sum', $a, $b);
}

?>
