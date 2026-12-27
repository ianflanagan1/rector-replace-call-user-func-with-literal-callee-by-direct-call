<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ClassAlias;

function shout(string $s): string
{
    return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Source\HelperAlias::shout', $s);
}

?>
