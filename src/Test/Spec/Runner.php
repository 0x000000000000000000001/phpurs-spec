<?php
declare(strict_types=1);

namespace Test\Spec\Runner;

#[\PhpursExport('exit')]
function exitProcess(int $code): void
{
    exit($code);
}
