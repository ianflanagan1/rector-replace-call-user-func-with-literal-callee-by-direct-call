<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayLiteral;

function repeat(string $s, int $times): array
{
    return [call_user_func_array('str_repeat', [$s, $times]), call_user_func_array('time', [])];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayLiteral;

function repeat(string $s, int $times): array
{
    return [\str_repeat($s, $times), \time()];
}

?>
