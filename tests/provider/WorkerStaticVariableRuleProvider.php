<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\provider;

/**
 * Data provider for {@see \yii2\extensions\phpstan\tests\rules\WorkerStaticVariableRuleTest} test cases.
 */
final class WorkerStaticVariableRuleProvider
{
    /**
     * @phpstan-return iterable<string, array{list<string>, list<array{int, string}>}>
     */
    public static function reportedProvider(): iterable
    {
        yield 'enum method' => [
            ['StaticVariableEnum.php'],
            [[16, self::message('labels')]],
        ];
        yield 'function, closure and methods' => [
            ['StaticVariable.php'],
            [
                [14, self::message('number')],
                [27, self::message('calls')],
                [35, self::message('cache')],
                [42, self::message('first')],
                [42, self::message('second')],
                [43, self::message('third')],
            ],
        ];
        yield 'trait method, once per using class' => [
            ['StaticPropertyTrait.php', 'FirstTraitConsumer.php', 'SecondTraitConsumer.php'],
            [
                [16, self::message('number')],
                [16, self::message('number')],
            ],
        ];
    }

    /**
     * Returns the diagnostic message for a static variable.
     */
    private static function message(string $variable): string
    {
        return "Static variable \${$variable} can keep its value between requests in a worker process.";
    }
}
