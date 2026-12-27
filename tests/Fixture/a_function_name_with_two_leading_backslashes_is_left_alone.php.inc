<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\TwoLeadingBackslashes;

function length(string $s): int
{
    return call_user_func('\\\\strlen', $s);
}

?>
