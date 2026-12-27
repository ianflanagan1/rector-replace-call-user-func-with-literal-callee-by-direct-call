<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\UnpackedCallee;

function length(string $s): int
{
    return call_user_func(...['strlen', $s]);
}

?>
