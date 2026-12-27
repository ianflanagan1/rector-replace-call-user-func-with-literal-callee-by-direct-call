<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\SeveralSignatures;

function larger(int $a, int $b): int
{
    return call_user_func('max', $a, $b);
}

?>
