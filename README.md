# rector-replace-call-user-func-with-literal-callee-by-direct-call

A Rector rule that replaces `call_user_func()` and `call_user_func_array()` with a direct call when the callee is a literal naming a function or a static method.

## Installation

```sh
composer require --dev ianflanagan1/rector-replace-call-user-func-with-literal-callee-by-direct-call
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector;

return RectorConfig::configure()
    ->withRules([ReplaceCallUserFuncWithLiteralCalleeByDirectCallRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

## What it changes

It replaces a call of PHP's `call_user_func()` whose first argument is a literal naming a function or a static method by a direct call of it, written by its fully qualified name. The literal may be a string (`'strlen'`, `'App\Helper::shout'`, each with or without one leading backslash) or a pair of a class and a method name (`[Helper::class, 'shout']`, `['App\Helper', 'shout']`):

```php
 namespace App;

-call_user_func('strlen', $s);
+\strlen($s);
-call_user_func([Helper::class, 'shout'], $s);
+\App\Helper::shout($s);
```

`call_user_func_array()` becomes a call with the array unpacked, or, for an array literal of values alone, with each value as an argument. A string key becomes a named argument either way:

```php
-call_user_func_array('strlen', $args);
+\strlen(...$args);
-call_user_func_array('str_repeat', [$s, $times]);
+\str_repeat($s, $times);
```

A string callable always names its function or class fully qualified, so the call does too: in a namespace with its own `strlen()`, `call_user_func('strlen', $s)` calls PHP's, and so does `\strlen($s)`, where `strlen($s)` would call the namespace's; and in namespace `App`, `call_user_func('Helper::shout', $s)` calls the global `\Helper::shout()`, never `App\Helper::shout()`. A static method is called on the class the literal names, even where it inherits the method, so `static` in it means the same class.

Use it in place of Rector's `CallUserFuncArrayToVariadicRector`, which writes the name relative to the namespace (`call_user_func_array('strlen', $args)` in namespace `App` becomes `strlen(...$args)`, which calls `App\strlen()` where one exists) and doesn't check what the callee takes.

It leaves alone:

- a callee that isn't a string or pair literal, such as a variable, even one PHPStan knows holds a callable string;
- a string naming no function or class PHPStan knows of, or a malformed one: with an empty part (two leading backslashes, `'::shout'`), or a method name holding `::` (`'A::b::c'`, `[A::class, 'parent::m']`);
- a class named by an alias, which PHPStan resolves to another name;
- a method that neither the class nor a parent declares (one that `__callStatic()` answers, or a `@method` tag), isn't static (through `call_user_func()` that is a `TypeError`), is abstract, or can't be called from where the call is (a private method from outside its class);
- a class named relative to the scope: `'self::m'`, `'parent::m'`, `'static::m'`, `[self::class, 'm']`, `[static::class, 'm']`, `[parent::class, 'm']`;
- a pair of an object and a method name (`[$this, 'm']`), which Rector's `CallUserFuncToMethodCallRector` replaces, and a pair with keys, references, unpacked items, or anything but a class and a method name literal;
- a named or unpacked argument, and a `call_user_func_array()` with other than two arguments;
- a `call_user_func_array()` whose arguments PHPStan doesn't know to be an array: a direct call would unpack a `Traversable` that `call_user_func_array()` refuses;
- a function with a by-reference parameter (`call_user_func()` passes it a copy, with a warning), one that returns by reference, or one marked `#[\NoDiscard]` (a direct call warns where its result is dropped);
- a function PHPStan gives several signatures, such as `max()`, since it can't say which PHP checks the arguments against;
- `compact()`, `extract()`, `func_get_arg()`, `func_get_args()`, `func_num_args()` and `get_defined_vars()`, which throw an `Error` when called through `call_user_func()`, and `assert()`, whose `AssertionError` names its condition only when called directly;
- an argument whose type PHPStan can't show its parameter's native type takes under strict types (an int may go to a float), and an unpacked array whose values not every parameter takes. An unqualified `call_user_func()` in a namespace passes its arguments as PHP's own functions do, coercing them even in a file that declares `strict_types=1`, where a direct call would throw a `TypeError`;
- a namespace's own function named `call_user_func`, and a call through a variable holding its name.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
