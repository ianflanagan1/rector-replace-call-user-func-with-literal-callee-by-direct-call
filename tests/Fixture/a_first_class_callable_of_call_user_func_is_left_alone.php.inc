<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\FirstClassCallable;

function caller(): \Closure
{
    return call_user_func(...);
}

?>
