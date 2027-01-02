<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\support;

use function array_map;
use function dirname;
use function sort;

/**
 * Provides the diagnostic assertion of the worker static state rule tests.
 */
trait WorkerRuleTestTrait
{
    /**
     * Asserts the lines, identifiers and messages of the diagnostics of the fixture files, sorted by line.
     *
     * @phpstan-param list<string> $files
     * @phpstan-param list<array{int, string}> $expected
     */
    private function assertDiagnostics(array $files, array $expected): void
    {
        $actual = [];

        $paths = array_map(static fn(string $file): string => dirname(__DIR__) . "/data/rule/worker/{$file}", $files);

        foreach ($this->gatherAnalyserErrors($paths) as $error) {
            $actual[] = [$error->getLine(), $error->getIdentifier(), $error->getMessage()];
        }

        sort($actual);

        self::assertSame(
            array_map(
                static fn(array $diagnostic): array => [$diagnostic[0], self::IDENTIFIER, $diagnostic[1]],
                $expected,
            ),
            $actual,
            'Lines, identifiers and messages must match.',
        );
    }
}
