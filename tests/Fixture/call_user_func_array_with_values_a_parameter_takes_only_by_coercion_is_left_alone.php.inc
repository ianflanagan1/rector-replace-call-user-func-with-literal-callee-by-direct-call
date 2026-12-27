<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayNeedsCoercion;

/**
 * @param list<int|string> $mixedList
 * @param list<string> $strings
 */
function calls(array $mixedList, array $untyped, array $strings, int $n): array
{
    return [
        call_user_func_array('strlen', $mixedList),
        call_user_func_array('strlen', $untyped),
        call_user_func_array('str_repeat', $strings),
        call_user_func_array('strlen', [$n]),
    ];
}

?>
