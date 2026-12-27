<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Source\AliasedHelper;

// Rector loads this file once for each test, in one process
if (!class_exists('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Source\HelperAlias', false)) {
    class_alias(AliasedHelper::class, 'IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Source\HelperAlias');
}
