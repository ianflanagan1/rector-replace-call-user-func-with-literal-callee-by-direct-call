<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\OtherFunction;

function lengths(array $a): array
{
    return array_map('strlen', $a);
}

?>
