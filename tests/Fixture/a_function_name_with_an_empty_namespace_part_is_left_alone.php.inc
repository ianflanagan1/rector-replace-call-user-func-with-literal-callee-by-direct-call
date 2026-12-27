<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\EmptyNamespacePart;

function twice(int $n): int
{
    return $n * 2;
}

function four(): int
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\\\\EmptyNamespacePart\twice', 2);
}

?>
