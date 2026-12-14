<?php
declare(strict_types=1);

namespace Test\Spec\Assertions\String;

function _startsWith(string $subs, string $str): bool
{
    return \str_starts_with($str, $subs);
}

function _endsWith(string $subs, string $str): bool
{
    return \str_ends_with($str, $subs);
}
