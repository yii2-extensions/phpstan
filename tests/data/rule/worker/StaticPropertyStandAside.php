<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

use WeakMap;

/**
 * Declares properties that {@see \yii2\extensions\phpstan\rules\WorkerStaticPropertyRule} doesn't report.
 */
final class StaticPropertyStandAside
{
    private const array DEFAULTS = [];

    public array $instance = self::DEFAULTS;

    private static WeakMap $map;

    private static null|WeakMap $nullFirst = null;

    private static WeakMap|null $nullLast = null;
}
