<?php

namespace {
    final class Helper
    {
        public static function shout(string $s): string
        {
            return "global:$s";
        }
    }
}

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod {
    final class Helper
    {
        public static function shout(string $s): string
        {
            return "namespaced:$s";
        }
    }

    function shouts(string $s): array
    {
        return [
            call_user_func('IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout', $s),
            call_user_func('\\IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout', $s),
            call_user_func([Helper::class, 'shout'], $s),
            call_user_func(['IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper', 'shout'], $s),
            call_user_func(['\\IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper', 'shout'], $s),
            call_user_func('Helper::shout', $s),
            call_user_func(['Helper', 'shout'], $s),
            call_user_func([\Helper::class, 'shout'], $s),
        ];
    }
}

?>
-----
<?php

namespace {
    final class Helper
    {
        public static function shout(string $s): string
        {
            return "global:$s";
        }
    }
}

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod {
    final class Helper
    {
        public static function shout(string $s): string
        {
            return "namespaced:$s";
        }
    }

    function shouts(string $s): array
    {
        return [
            \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout($s),
            \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout($s),
            \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout($s),
            \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout($s),
            \IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\StaticMethod\Helper::shout($s),
            \Helper::shout($s),
            \Helper::shout($s),
            \Helper::shout($s),
        ];
    }
}

?>
