<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests;

use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use yii2\extensions\phpstan\rules\{WorkerStaticPropertyRule, WorkerStaticVariableRule};
use yii2\extensions\phpstan\tests\provider\WorkerStaticStateDiagnosticProvider;
use yii2\extensions\phpstan\tests\support\ResultCacheIntegrationTrait;

use function dirname;

use const DIRECTORY_SEPARATOR;

/**
 * Integration tests for the switch shared by {@see WorkerStaticPropertyRule} and {@see WorkerStaticVariableRule} in a
 * real PHPStan run.
 *
 * {@see WorkerStaticStateDiagnosticProvider} for test case data providers.
 */
final class WorkerStaticStateDiagnosticTest extends TestCase
{
    use ResultCacheIntegrationTrait;

    /**
     * Prefix of the temporary directory owned by each test.
     */
    private const string TEMPORARY_PREFIX = 'yii2-phpstan-worker-diagnostic-';

    /**
     * @phpstan-param list<array{string, int, string, string|null}> $expected
     */
    #[DataProviderExternal(WorkerStaticStateDiagnosticProvider::class, 'ruleSwitchProvider')]
    public function testReportStaticStateOnlyWhenEnabled(string $switch, array $expected): void
    {
        $this->writeFile(
            'project/phpstan.neon',
            <<<NEON
            includes:
                - {$this->neonPath(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'extension.neon')}

            parameters:
                level: 0
                paths:
                    - {$this->neonPath($this->path('project/src'))}
                tmpDir: {$this->neonPath($this->path('tmp'))}
                stubFiles:
                    - {$this->neonPath(self::applicationClassesStub())}
                yii2:
                    config_path: {$this->neonPath($this->path('project/config.php'))}{$switch}

            NEON,
        );

        self::assertSame(
            $expected,
            $this->analyse()['results'],
            'Lines and identifiers must match the observed diagnostics.',
        );
    }

    protected function setUp(): void
    {
        $this->createWorkDirectory();

        // params give `Module::$params` a value type, so the stub validation reports nothing
        $this->writeFile(
            'project/config.php',
            <<<'PHP'
            <?php

            declare(strict_types=1);

            return ['params' => ['mode' => 'alpha']];

            PHP,
        );

        // the dumped type keeps one native diagnostic in every run, and the `WeakMap` properties are never reported
        $this->writeFile(
            'project/src/Counter.php',
            <<<'PHP'
            <?php

            declare(strict_types=1);

            namespace Probe;

            use WeakMap as ObjectCache;

            final class Counter
            {
                public static int $total = 0;

                private static ?\WeakMap $cache = null;

                private static ObjectCache $aliased;

                private static int $first = 1, $second = 2;

                public function next(): int
                {
                    static $number = 0;

                    \PHPStan\dumpType(self::$total);

                    return ++$number;
                }
            }

            PHP,
        );
    }
}
