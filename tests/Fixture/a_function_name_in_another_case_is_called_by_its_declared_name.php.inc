<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\OtherCase;

function length(string $s): int
{
    return call_user_func('STRLEN', $s);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\OtherCase;

function length(string $s): int
{
    return \strlen($s);
}

?>
