<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NeedsCoercion;

/**
 * @param list<mixed> $list
 */
function lengths(mixed $value, int $number, int|string $either, array $list, $untyped): array
{
    return [
        call_user_func('strlen', $value),
        call_user_func('strlen', $number),
        call_user_func('strlen', $either),
        call_user_func('strlen', $list[0]),
        call_user_func('strlen', $untyped),
    ];
}

?>
