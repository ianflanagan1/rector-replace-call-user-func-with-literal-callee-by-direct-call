<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\EmptyString;

function emptyName(): mixed
{
    return [call_user_func(''), call_user_func('\\')];
}

?>
