<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\PhpFunction;

function strlen(string $s): int
{
    return -1;
}

function length(string $s): int
{
    return call_user_func('strlen', $s);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\PhpFunction;

function strlen(string $s): int
{
    return -1;
}

function length(string $s): int
{
    return \strlen($s);
}

?>
