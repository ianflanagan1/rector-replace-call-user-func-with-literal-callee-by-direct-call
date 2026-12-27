<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\TakesReferenceLater;

function append(int $value, array &$values): void
{
    $values[] = $value;
}

function calls(int $n, array $a): void
{
    call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\TakesReferenceLater\append', $n, $a);
}

?>
