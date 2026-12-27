<?php

namespace IanFlanagan\RectorRules\ReplaceCallUserFuncWithLiteralCalleeByDirectCall\Tests\Fixture\ActOtherwiseDynamically;

function introspect(bool $condition, array $values): array
{
    CALL_USER_FUNC('ASSERT', $condition);

    return [
        call_user_func('compact', 'condition'),
        call_user_func('extract', $values),
        call_user_func('func_get_arg', 0),
        call_user_func('func_get_args'),
        call_user_func('func_num_args'),
        call_user_func('get_defined_vars'),
    ];
}

?>
