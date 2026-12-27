<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Reflection\ExtendedParameterReflection;
use PHPStan\Reflection\ExtendedParametersAcceptor;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\FloatType;
use PHPStan\Type\IntegerType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Replaces a call of PHP's call_user_func() or call_user_func_array() whose callee is a literal naming a
 * function or a static method by a direct call of it, by its fully qualified name, where the direct call
 * acts the same.
 */
final class ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * PHP's functions that throw an Error when called through call_user_func() and work when called
     * directly, and assert(), whose AssertionError names its condition only when called directly
     *
     * @var list<string>
     */
    private const array FUNCTIONS_THAT_ACT_OTHERWISE_WHEN_CALLED_DYNAMICALLY = [
        'assert',
        'compact',
        'extract',
        'func_get_arg',
        'func_get_args',
        'func_num_args',
        'get_defined_vars',
    ];

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {
    }

    #[Override]
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Replace call_user_func() and call_user_func_array() with a literal callee by a direct call', [
            new CodeSample(
                <<<'CODE_SAMPLE'
                    function length(string $s): int
                    {
                        return call_user_func('strlen', $s);
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    function length(string $s): int
                    {
                        return \strlen($s);
                    }
                    CODE_SAMPLE,
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    /**
     * @param FuncCall $node
     */
    #[Override]
    public function refactor(Node $node): ?Node
    {
        $scope = $node->getAttribute(AttributeKey::SCOPE);

        if (
            !$node->name instanceof Name
            || $node->isFirstClassCallable()
            || !$scope instanceof Scope
        ) {
            return null;
        }

        $caller = strtolower($this->reflectionProvider->resolveFunctionName($node->name, $scope) ?? '');

        if ($caller !== 'call_user_func' && $caller !== 'call_user_func_array') {
            return null;
        }

        foreach ($node->getArgs() as $argument) {
            if ($argument->name !== null || $argument->unpack) {
                return null;
            }
        }

        $callee = $node->getArgs()[0] ?? null;
        $arguments = array_slice($node->getArgs(), 1);
        $target = $callee === null ? null : $this->calleeNamedBy($callee->value, $scope);
        $signature = $target === null ? null : self::signatureOf($target instanceof StaticMethod ? $target->method : $target);
        $arguments = $caller === 'call_user_func' ? $arguments : self::argumentsHeldBy($arguments);

        if (
            $target === null
            || $signature === null
            || $arguments === null
            || !self::takesWithoutCoercion($signature, $arguments, $scope)
        ) {
            return null;
        }

        return $target instanceof FunctionReflection
            ? new FuncCall(new FullyQualified($target->getName()), $arguments)
            : new StaticCall(
                new FullyQualified($target->class->getName()),
                new Identifier($target->method->getName()),
                $arguments,
            );
    }

    /**
     * The arguments of a direct call that passes what the one argument of call_user_func_array() after
     * its callee holds: each element of an array literal of values alone, else that argument unpacked
     *
     * @param array<Arg> $arguments
     *
     * @return list<Arg>|null
     */
    private static function argumentsHeldBy(array $arguments): ?array
    {
        if (count($arguments) !== 1) {
            return null;
        }

        $array = $arguments[0]->value;

        if (!$array instanceof Array_) {
            return [new Arg($array, unpack: true)];
        }

        $held = [];

        foreach ($array->items as $item) {
            if ($item->key !== null || $item->byRef || $item->unpack) {
                return [new Arg($array, unpack: true)];
            }

            $held[] = new Arg($item->value);
        }

        return $held;
    }

    /**
     * The signature of $function, a function or a method, or null where calling it directly could act otherwise than calling it
     * through call_user_func(): where PHP picks one of several, where a parameter takes a reference
     * (call_user_func() passes a copy), where it returns a reference, or where PHP warns when its result
     * is dropped (#[\NoDiscard])
     */
    private static function signatureOf(FunctionReflection|ExtendedMethodReflection $function): ?ExtendedParametersAcceptor
    {
        $variants = $function->getVariants();

        if (
            count($variants) !== 1
            || !$function->returnsByReference()->no()
            || !$function->mustUseReturnValue()->no()
        ) {
            return null;
        }

        foreach ($variants[0]->getParameters() as $parameter) {
            if (!$parameter->passedByReference()->no()) {
                return null;
            }
        }

        return $variants[0];
    }

    /**
     * Whether each of $arguments is one its parameter's native type takes under strict types, so that no
     * call coerces it: an unqualified call_user_func() in a namespace passes its arguments as PHP's own
     * functions do, coercing them even under strict types. An unpacked argument must be an array whose
     * every value each parameter takes.
     *
     * @param array<Arg> $arguments
     */
    private static function takesWithoutCoercion(ExtendedParametersAcceptor $signature, array $arguments, Scope $scope): bool
    {
        $parameters = $signature->getParameters();
        $last = $parameters === [] ? null : $parameters[array_key_last($parameters)];
        $variadic = $last?->isVariadic() === true ? $last : null;

        $position = 0;

        foreach ($arguments as $argument) {
            $type = $scope->getType($argument->value);

            if ($argument->unpack) {
                if (!self::eachTakesTheValuesOf($parameters, $type)) {
                    return false;
                }
            } else {
                $parameter = $parameters[$position++] ?? $variadic;

                if ($parameter !== null && !self::takesWithStrictTypes($parameter->getNativeType(), $type)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Whether $type is an array and each of $parameters takes every value it holds, whichever parameter
     * PHP passes it to
     *
     * @param list<ExtendedParameterReflection> $parameters
     */
    private static function eachTakesTheValuesOf(array $parameters, Type $type): bool
    {
        if (!$type->isArray()->yes()) {
            return false;
        }

        foreach ($parameters as $parameter) {
            if (!self::takesWithStrictTypes($parameter->getNativeType(), $type->getIterableValueType())) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whether a parameter of $nativeType takes every value of $type under strict types, where the only
     * conversion is of an int to a float
     */
    private static function takesWithStrictTypes(Type $nativeType, Type $type): bool
    {
        return $nativeType->isSuperTypeOf($type)->yes()
            || (
                $nativeType->isSuperTypeOf(new FloatType())->yes()
                && $nativeType->isSuperTypeOf(TypeCombinator::remove($type, new IntegerType()))->yes()
            );
    }

    /**
     * The function or static method that $callee names, or null where it isn't a literal naming one that
     * PHP would call the same way directly from $scope
     */
    private function calleeNamedBy(Expr $callee, Scope $scope): FunctionReflection|StaticMethod|null
    {
        if ($callee instanceof Array_) {
            return $this->methodNamedByPair($callee, $scope);
        }

        if (!$callee instanceof String_) {
            return null;
        }

        $value = self::withoutLeadingBackslash($callee->value);

        if (str_contains($value, '::')) {
            [$class, $method] = explode('::', $value, 2);

            return $this->staticMethodNamed($class, $method, $scope);
        }

        return $this->functionNamed($value);
    }

    /**
     * The static method that a literal pair names, such as `[Helper::class, 'shout']` or
     * `['App\Helper', 'shout']`, or null where it names none
     */
    private function methodNamedByPair(Array_ $pair, Scope $scope): ?StaticMethod
    {
        if (count($pair->items) !== 2) {
            return null;
        }

        foreach ($pair->items as $item) {
            if ($item->key !== null || $item->byRef || $item->unpack) {
                return null;
            }
        }

        $class = $this->classNamedBy($pair->items[0]->value);
        $method = $pair->items[1]->value;

        return $class === null || !$method instanceof String_
            ? null
            : $this->staticMethodNamed($class, $method->value, $scope);
    }

    /**
     * The class name that $class holds: a string, or `X::class` for a class named outright, since
     * `self::class`, `static::class` and `parent::class` name a class relative to the scope
     */
    private function classNamedBy(Expr $class): ?string
    {
        if ($class instanceof String_) {
            return self::withoutLeadingBackslash($class->value);
        }

        if (
            !$class instanceof ClassConstFetch
            || !$class->class instanceof Name
            || $class->class->isSpecialClassName()
            || !$this->isName($class->name, 'class')
        ) {
            return null;
        }

        return $this->getName($class->class);
    }

    /**
     * The static method named $method of the class named $class, or null where there is none that is
     * declared, not abstract, and callable from $scope. A non-static method named this way throws a
     * TypeError through call_user_func(), and an abstract one an Error that says otherwise.
     */
    private function staticMethodNamed(string $class, string $method, Scope $scope): ?StaticMethod
    {
        if (
            !self::isWellFormed($class)
            || !$this->reflectionProvider->hasClass($class)
        ) {
            return null;
        }

        $classReflection = $this->reflectionProvider->getClass($class);

        if (
            !self::spellsTheSame($classReflection->getName(), $class)
            || !$classReflection->hasNativeMethod($method)
        ) {
            return null;
        }

        $reflection = $classReflection->getNativeMethod($method);

        return $reflection->isStatic()
            && !$classReflection->getNativeReflection()->getMethod($method)->isAbstract()
            && $scope->canCallMethod($reflection)
            ? new StaticMethod($classReflection, $reflection)
            : null;
    }

    /**
     * The function named $name, or null where there is none that PHP would call the same way directly
     */
    private function functionNamed(string $name): ?FunctionReflection
    {
        if (!self::isWellFormed($name)) {
            return null;
        }

        $nameNode = new FullyQualified($name);

        if (!$this->reflectionProvider->hasFunction($nameNode, null)) {
            return null;
        }

        $function = $this->reflectionProvider->getFunction($nameNode, null);

        return self::spellsTheSame($function->getName(), $name)
            && !in_array($function->getName(), self::FUNCTIONS_THAT_ACT_OTHERWISE_WHEN_CALLED_DYNAMICALLY, true)
            ? $function
            : null;
    }

    /**
     * $name without the one backslash a callable string may start with, as a fully qualified name does
     */
    private static function withoutLeadingBackslash(string $name): string
    {
        return str_starts_with($name, '\\') ? substr($name, 1) : $name;
    }

    /**
     * Whether $name has no empty part: PHP finds nothing by such a name, where PHPStan would skip the part
     */
    private static function isWellFormed(string $name): bool
    {
        return !in_array('', explode('\\', $name), true);
    }

    /**
     * Whether PHPStan's $declared name is $written, ignoring case as PHP does: a class alias resolves to
     * another name, which a direct call would then spell otherwise than the literal did
     */
    private static function spellsTheSame(string $declared, string $written): bool
    {
        return strtolower($declared) === strtolower($written);
    }
}
