<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

use WeakMap;

/**
 * Declares the static properties that {@see \yii2\extensions\phpstan\rules\WorkerStaticPropertyRule} reports in a class.
 */
class StaticProperty
{
    public static $untyped;

    protected static int $counter = 0;

    private static array $cache = [];

    /**
     * @var WeakMap<object, string>
     */
    private static object $documented;

    private static self|null $instance = null;

    private static null $nothing = null;

    private static WeakMap|array $union = [];

    public function anonymous(): object
    {
        return new class {
            public static int $nested = 0;
        };
    }
}
