<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

/**
 * Declares a static variable in an enum method, the only static state that PHP allows in an enum.
 */
enum StaticVariableEnum
{
    case Example;

    public function labels(): array
    {
        static $labels = [];

        return $labels;
    }
}
