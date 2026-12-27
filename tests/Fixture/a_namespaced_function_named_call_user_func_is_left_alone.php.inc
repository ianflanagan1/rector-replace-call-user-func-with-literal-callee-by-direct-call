<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ShadowedCallUserFunc;

function call_user_func(string $callee, string $s): int
{
    return 0;
}

function length(string $s): int
{
    return call_user_func('strlen', $s);
}

?>
