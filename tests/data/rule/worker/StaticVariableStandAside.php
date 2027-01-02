<?php

declare(strict_types=1);

static $included = 0;

$included++;

$callback = static fn(): int => 1;
$resolver = static function (): int {
    $local = 1;

    return $local;
};
