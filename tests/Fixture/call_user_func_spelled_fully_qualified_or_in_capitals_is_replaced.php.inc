<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\Spellings;

function lengths(string $s): array
{
    return [\call_user_func('strlen', $s), CALL_USER_FUNC('strlen', $s)];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\Spellings;

function lengths(string $s): array
{
    return [\strlen($s), \strlen($s)];
}

?>
