<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat;

function half(float $x): float
{
    return $x / 2;
}

function halves(int $n, int|float $either): array
{
    return [
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat\half', $n),
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat\half', $either),
    ];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat;

function half(float $x): float
{
    return $x / 2;
}

function halves(int $n, int|float $either): array
{
    return [
        \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat\half($n),
        \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\IntForFloat\half($either),
    ];
}

?>
