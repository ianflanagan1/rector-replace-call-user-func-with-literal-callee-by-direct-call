<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicTakes;

function sum(int ...$numbers): int
{
    return array_sum($numbers);
}

function total(int $a, int $b): int
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicTakes\sum', $a, $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicTakes;

function sum(int ...$numbers): int
{
    return array_sum($numbers);
}

function total(int $a, int $b): int
{
    return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariadicTakes\sum($a, $b);
}

?>
