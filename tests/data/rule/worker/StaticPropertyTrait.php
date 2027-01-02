<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

/**
 * Declares a static property and a static variable in a trait.
 */
trait StaticPropertyTrait
{
    private static array $registry = [];

    public function next(): int
    {
        static $number = 0;

        return ++$number;
    }
}
