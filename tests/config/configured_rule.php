<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    // Gives a class an alias, for the fixture that names a class by its alias
    ->withBootstrapFiles([__DIR__ . '/bootstrap.php'])
    ->withRules([ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector::class]);
