<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable;

interface Shape
{
    public static function make(): self;
}

abstract class Base
{
    abstract public static function make(): self;
}

final class Helper
{
    public function instance(): string
    {
        return 'instance';
    }

    private static function hidden(): string
    {
        return 'hidden';
    }

    protected static function guarded(): string
    {
        return 'guarded';
    }

    public static function fromInside(): string
    {
        return call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable\Helper::hidden');
    }
}

function calls(): array
{
    return [
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable\Shape::make'),
        call_user_func([Base::class, 'make']),
        call_user_func([Helper::class, 'instance']),
        call_user_func([Helper::class, 'hidden']),
        call_user_func([Helper::class, 'guarded']),
    ];
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable;

interface Shape
{
    public static function make(): self;
}

abstract class Base
{
    abstract public static function make(): self;
}

final class Helper
{
    public function instance(): string
    {
        return 'instance';
    }

    private static function hidden(): string
    {
        return 'hidden';
    }

    protected static function guarded(): string
    {
        return 'guarded';
    }

    public static function fromInside(): string
    {
        return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable\Helper::hidden();
    }
}

function calls(): array
{
    return [
        call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\NotCallable\Shape::make'),
        call_user_func([Base::class, 'make']),
        call_user_func([Helper::class, 'instance']),
        call_user_func([Helper::class, 'hidden']),
        call_user_func([Helper::class, 'guarded']),
    ];
}

?>
