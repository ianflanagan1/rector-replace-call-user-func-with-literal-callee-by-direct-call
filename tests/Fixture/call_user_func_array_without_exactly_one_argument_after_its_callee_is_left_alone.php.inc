<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayArgumentCount;

/**
 * @param list<string> $args
 */
function calls(array $args): array
{
    return [call_user_func_array('time'), call_user_func_array('strlen', $args, $args)];
}

?>
