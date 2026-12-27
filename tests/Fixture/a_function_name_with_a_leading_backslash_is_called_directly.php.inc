<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\LeadingBackslash;

function length(string $s): int
{
    return call_user_func('\strlen', $s);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\LeadingBackslash;

function length(string $s): int
{
    return \strlen($s);
}

?>
