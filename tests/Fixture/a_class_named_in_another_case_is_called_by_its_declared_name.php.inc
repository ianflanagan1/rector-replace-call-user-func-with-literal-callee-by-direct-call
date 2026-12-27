<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ClassOtherCase;

final class Helper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}

function shout(string $s): string
{
    return call_user_func('ianflanagan\rectorrules\replacecalluserfuncwithliteralcalleebydirectcall\tests\fixture\classothercase\HELPER::SHOUT', $s);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ClassOtherCase;

final class Helper
{
    public static function shout(string $s): string
    {
        return strtoupper($s);
    }
}

function shout(string $s): string
{
    return \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ClassOtherCase\Helper::shout($s);
}

?>
