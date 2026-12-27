<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\Inherited;

abstract class Base
{
    public static function name(): string
    {
        return static::class;
    }
}

final class Child extends Base
{
}

function name(): string
{
    return call_user_func([Child::class, 'name']);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\Inherited;

abstract class Base
{
    public static function name(): string
    {
        return static::class;
    }
}

final class Child extends Base
{
}

function name(): string
{
    return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\Inherited\Child::name();
}

?>
