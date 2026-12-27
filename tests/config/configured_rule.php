<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector::class]);
