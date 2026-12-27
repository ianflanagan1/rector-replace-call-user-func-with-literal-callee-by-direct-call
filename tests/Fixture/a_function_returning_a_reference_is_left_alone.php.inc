<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ReturnsReference;

function &values(): array
{
    static $values = [];

    return $values;
}

function read(): array
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ReturnsReference\values');
}

?>
