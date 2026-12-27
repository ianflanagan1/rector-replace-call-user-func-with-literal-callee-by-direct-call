<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayUnpacked;

function strlen(string $s): int
{
    return -1;
}

/**
 * @param list<string> $args
 */
function length(array $args): int
{
    return call_user_func_array('strlen', $args);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ArrayUnpacked;

function strlen(string $s): int
{
    return -1;
}

/**
 * @param list<string> $args
 */
function length(array $args): int
{
    return \strlen(...$args);
}

?>
