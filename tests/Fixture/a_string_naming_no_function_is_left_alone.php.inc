<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NoSuchFunction;

function length(string $s): int
{
    return call_user_func('no_such_function', $s);
}

?>
