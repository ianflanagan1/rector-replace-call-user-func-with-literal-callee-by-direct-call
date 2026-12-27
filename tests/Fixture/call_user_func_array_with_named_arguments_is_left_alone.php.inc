<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayNamed;

/**
 * @param list<string> $args
 */
function length(array $args): int
{
    return call_user_func_array(callback: 'strlen', args: $args);
}

?>
