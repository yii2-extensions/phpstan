<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

use Closure;

/**
 * Returns the next number from a static variable of a function.
 */
function nextNumber(): int
{
    static $number = 0;

    return ++$number;
}

/**
 * Declares the static variables that {@see \yii2\extensions\phpstan\rules\WorkerStaticVariableRule} reports in a class.
 */
final class StaticVariable
{
    public function closure(): Closure
    {
        return static function (): int {
            static $calls = 0;

            return ++$calls;
        };
    }

    public function method(): array
    {
        static $cache = [];

        return $cache;
    }

    public static function several(): array
    {
        static $first, $second = 2,
        $third = 3;

        return [$first, $second, $third];
    }
}
