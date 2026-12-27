<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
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
        $call = $callee === null ? null : $this->directCallOf($callee->value);

        if ($call === null) {
            return null;
        }

        $call->args = $arguments;

        return $call;
    }

    /**
     * The direct call, with no arguments yet, of what $callee names, or null where it names nothing
     */
    private function directCallOf(Expr $callee): ?FuncCall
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

        return new FuncCall(new FullyQualified($this->reflectionProvider->getFunction($name, null)->getName()));
    }
}
