<?php
declare(strict_types=1);

namespace Test\Spec\Assertions;

function unsafeStringify(mixed $x): string
{
    $encoded = \json_encode($x, \JSON_PRETTY_PRINT);
    return $encoded === false ? '' : $encoded;
}
