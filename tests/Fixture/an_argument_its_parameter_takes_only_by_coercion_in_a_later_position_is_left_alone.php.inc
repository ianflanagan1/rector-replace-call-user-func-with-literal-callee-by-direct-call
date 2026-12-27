<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NeedsCoercionLater;

function repeat(string $s, int $times): string
{
    return call_user_func('str_repeat', $s, (string) $times);
}

?>
