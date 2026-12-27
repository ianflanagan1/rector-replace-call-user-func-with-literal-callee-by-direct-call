<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NoArguments;

function nothing(): mixed
{
    return call_user_func();
}

?>
