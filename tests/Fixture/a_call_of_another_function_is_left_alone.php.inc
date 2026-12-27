<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\OtherFunction;

/**
 * @param list<string> $a
 */
function lengths(array $a): array
{
    return array_map('strlen', $a);
}

?>
