<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\RelativeNames;

abstract class Base
{
    public static function make(): string
    {
        return 'base';
    }
}

final class Child extends Base
{
    public static function make(): string
    {
        return 'child';
    }

    public static function makes(): array
    {
        return [
            call_user_func('self::make'),
            call_user_func('parent::make'),
            call_user_func('static::make'),
            call_user_func([self::class, 'make']),
            call_user_func([static::class, 'make']),
            call_user_func([parent::class, 'make']),
            call_user_func([self::class, 'parent::make']),
        ];
    }
}

?>
