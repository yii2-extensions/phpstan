<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\rules;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use yii2\extensions\phpstan\rules\WorkerStaticPropertyRule;
use yii2\extensions\phpstan\tests\provider\WorkerStaticPropertyRuleProvider;
use yii2\extensions\phpstan\tests\support\WorkerRuleTestTrait;

/**
 * Unit tests for {@see WorkerStaticPropertyRule}.
 *
 * {@see WorkerStaticPropertyRuleProvider} for test case data providers.
 *
 * @extends RuleTestCase<WorkerStaticPropertyRule>
 */
final class WorkerStaticPropertyRuleTest extends RuleTestCase
{
    use WorkerRuleTestTrait;

    /**
     * Error identifier of the rule.
     */
    private const string IDENTIFIER = 'yii2.worker.staticProperty';

    /**
     * @phpstan-param list<string> $files
     * @phpstan-param list<array{int, string}> $expected
     */
    #[DataProviderExternal(WorkerStaticPropertyRuleProvider::class, 'reportedProvider')]
    public function testReportStaticPropertiesAtTheirLine(array $files, array $expected): void
    {
        $this->assertDiagnostics($files, $expected);
    }

    public function testStandAsideForWeakMapAndInstanceProperties(): void
    {
        $this->assertDiagnostics(['StaticPropertyStandAside.php'], []);
    }

    protected function getRule(): Rule
    {
        return new WorkerStaticPropertyRule();
    }
}
