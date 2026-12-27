<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayLiteralWithKeys;

/**
 * @param list<string> $more
 */
function lengths(string $s, array $more): array
{
    return [
        call_user_func_array('strlen', ['string' => $s]),
        call_user_func_array('strlen', [&$s]),
        call_user_func_array('max', [...$more]),
        call_user_func_array('strlen', [...$more]),
    ];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayLiteralWithKeys;

/**
 * @param list<string> $more
 */
function lengths(string $s, array $more): array
{
    return [
        \strlen(...['string' => $s]),
        \strlen(...[&$s]),
        call_user_func_array('max', [...$more]),
        \strlen(...[...$more]),
    ];
}

?>
