<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NamedCallee;

function length(string $s): int
{
    return call_user_func(callback: 'strlen', args: $s);
}

?>
