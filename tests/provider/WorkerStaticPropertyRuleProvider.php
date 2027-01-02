<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\provider;

use yii2\extensions\phpstan\tests\data\rule\worker\{StaticProperty, StaticPropertyTrait};

/**
 * Data provider for {@see \yii2\extensions\phpstan\tests\rules\WorkerStaticPropertyRuleTest} test cases.
 */
final class WorkerStaticPropertyRuleProvider
{
    /**
     * @phpstan-return iterable<string, array{list<string>, list<array{int, string}>}>
     */
    public static function reportedProvider(): iterable
    {
        yield 'class and anonymous class' => [
            ['StaticProperty.php'],
            [
                [14, self::message(StaticProperty::class, 'untyped')],
                [16, self::message(StaticProperty::class, 'counter')],
                [18, self::message(StaticProperty::class, 'cache')],
                [23, self::message(StaticProperty::class, 'documented')],
                [25, self::message(StaticProperty::class, 'instance')],
                [27, self::message(StaticProperty::class, 'nothing')],
                [29, self::message(StaticProperty::class, 'union')],
                [34, self::message('class@anonymous', 'nested')],
            ],
        ];
        yield 'trait used by two classes' => [
            ['StaticPropertyTrait.php', 'FirstTraitConsumer.php', 'SecondTraitConsumer.php'],
            [[12, self::message(StaticPropertyTrait::class, 'registry')]],
        ];
        yield 'unused trait' => [
            ['StaticPropertyTrait.php'],
            [[12, self::message(StaticPropertyTrait::class, 'registry')]],
        ];
    }

    /**
     * Returns the diagnostic message for a static property of the class or trait.
     */
    private static function message(string $class, string $property): string
    {
        return "Static property {$class}::\${$property} keeps its value between requests in a worker process.";
    }
}
