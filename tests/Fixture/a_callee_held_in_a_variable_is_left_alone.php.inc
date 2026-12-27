<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\CalleeInVariable;

function length(string $s): int
{
    $f = 'strlen';

    return call_user_func($f, $s);
}

?>
