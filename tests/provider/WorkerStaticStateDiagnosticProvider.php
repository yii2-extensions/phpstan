<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\provider;

/**
 * Data provider for {@see \yii2\extensions\phpstan\tests\WorkerStaticStateDiagnosticTest} test cases.
 */
final class WorkerStaticStateDiagnosticProvider
{
    /**
     * @phpstan-return iterable<string, array{string, list<array{string, int, string, string|null}>}>
     */
    public static function ruleSwitchProvider(): iterable
    {
        $native = ['src/Counter.php', 23, 'phpstan.dumpType', 'int'];

        yield 'disabled by default' => [
            '',
            [$native],
        ];
        yield 'enabled' => [
            "\n        rules:\n            workerStaticState: true",
            [
                ['src/Counter.php', 11, 'yii2.worker.staticProperty', null],
                ['src/Counter.php', 17, 'yii2.worker.staticProperty', null],
                ['src/Counter.php', 17, 'yii2.worker.staticProperty', null],
                ['src/Counter.php', 21, 'yii2.worker.staticVariable', null],
                $native,
            ],
        ];
    }
}
