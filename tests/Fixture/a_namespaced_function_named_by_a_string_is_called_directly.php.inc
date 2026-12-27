<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NamespacedFunction;

function twice(int $n): int
{
    return $n * 2;
}

function four(): int
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NamespacedFunction\twice', 2);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NamespacedFunction;

function twice(int $n): int
{
    return $n * 2;
}

function four(): int
{
    return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NamespacedFunction\twice(2);
}

?>
