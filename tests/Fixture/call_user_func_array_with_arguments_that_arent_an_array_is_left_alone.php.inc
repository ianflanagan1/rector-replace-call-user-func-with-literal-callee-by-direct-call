<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotAnArray;

/**
 * @param \ArrayIterator<int, string> $iterator
 */
function lengths(\ArrayIterator $iterator, mixed $anything): array
{
    return [call_user_func_array('strlen', $iterator), call_user_func_array('strlen', $anything)];
}

?>
