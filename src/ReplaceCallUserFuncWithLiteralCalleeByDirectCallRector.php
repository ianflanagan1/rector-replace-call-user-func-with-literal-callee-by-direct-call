<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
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
            || strtolower($this->reflectionProvider->resolveFunctionName($node->name, $scope) ?? '') !== 'call_user_func'
        ) {
            return null;
        }

        $arguments = $node->getArgs();

        foreach ($arguments as $argument) {
            if ($argument->name !== null || $argument->unpack) {
                return null;
            }
        }

        $callee = array_shift($arguments);
        $function = $callee === null ? null : $this->functionNamedBy($callee->value);
        $signature = $function === null ? null : self::signatureOf($function);

        if (
            $function === null
            || $signature === null
            || !self::acceptsWithoutCoercion($signature, array_map(
                static fn (Arg $argument): Type => $scope->getType($argument->value),
                $arguments,
            ))
        ) {
            return null;
        }

        return new FuncCall(new FullyQualified($function->getName()), $arguments);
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
     * Whether each argument, of the type in $types at its position, is one its parameter's native type
     * takes with strict types, so that no call coerces it: an unqualified call_user_func() in a namespace
     * passes its arguments as PHP's own functions do, coercing them even under strict types
     *
     * @param array<int, Type> $types the type of each argument, by position
     */
    private static function acceptsWithoutCoercion(ExtendedParametersAcceptor $signature, array $types): bool
    {
        $parameters = $signature->getParameters();
        $last = $parameters === [] ? null : $parameters[array_key_last($parameters)];
        $variadic = $last?->isVariadic() === true ? $last : null;

        foreach ($types as $position => $type) {
            $parameter = $parameters[$position] ?? $variadic;

            if ($parameter !== null && !self::takesWithStrictTypes($parameter->getNativeType(), $type)) {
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
