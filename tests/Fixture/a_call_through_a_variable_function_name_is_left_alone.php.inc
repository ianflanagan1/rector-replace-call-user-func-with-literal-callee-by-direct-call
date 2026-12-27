<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\VariableFunctionName;

function length(string $s): int
{
    $call = 'call_user_func';

    return $call('strlen', $s);
}

?>
