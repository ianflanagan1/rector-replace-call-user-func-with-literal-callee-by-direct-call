<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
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
 * Replaces a call of PHP's call_user_func() whose callee is a literal naming a function by a direct
 * call of that function, by its fully qualified name.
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
        return new RuleDefinition('Replace call_user_func() with a literal callee by a direct call', [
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
        $function = $callee === null ? null : $this->functionNamedBy($callee->value);
        $signature = $function === null ? null : self::signatureOf($function);
        $arguments = $caller === 'call_user_func' ? $arguments : self::argumentsHeldBy($arguments);

        if (
            $function === null
            || $signature === null
            || $arguments === null
            || !self::takesWithoutCoercion($signature, $arguments, $scope)
        ) {
            return null;
        }

        return new FuncCall(new FullyQualified($function->getName()), $arguments);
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
     * The signature of $function, or null where calling it directly could act otherwise than calling it
     * through call_user_func(): where PHP picks one of several, where a parameter takes a reference
     * (call_user_func() passes a copy), where it returns a reference, or where PHP warns when its result
     * is dropped (#[\NoDiscard])
     */
    private static function signatureOf(FunctionReflection $function): ?ExtendedParametersAcceptor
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
     * The function that $callee names, or null where it isn't a string naming one that PHP would call
     * the same way directly
     */
    private function functionNamedBy(Expr $callee): ?FunctionReflection
    {
        if (!$callee instanceof String_) {
            return null;
        }

        // A callable string may start with one backslash, as a fully qualified name does
        $value = str_starts_with($callee->value, '\\') ? substr($callee->value, 1) : $callee->value;

        // PHP finds no function whose name has an empty part, where PHPStan would skip it
        if (in_array('', explode('\\', $value), true)) {
            return null;
        }

        $name = new FullyQualified($value);

        if (!$this->reflectionProvider->hasFunction($name, null)) {
            return null;
        }

        $function = $this->reflectionProvider->getFunction($name, null);

        return in_array($function->getName(), self::FUNCTIONS_THAT_ACT_OTHERWISE_WHEN_CALLED_DYNAMICALLY, true)
            ? null
            : $function;
    }
}
