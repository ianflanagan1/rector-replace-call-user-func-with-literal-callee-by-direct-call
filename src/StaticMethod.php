<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall;

use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedMethodReflection;

/**
 * A static method as a literal callee names it: the class it names, which a direct call names too so that
 * `static` in the method means the same, and the method, which that class may inherit.
 */
final readonly class StaticMethod
{
    public function __construct(
        public ClassReflection $class,
        public ExtendedMethodReflection $method,
    ) {
    }
}
