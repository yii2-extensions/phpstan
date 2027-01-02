<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\rules;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use yii2\extensions\phpstan\rules\WorkerStaticVariableRule;
use yii2\extensions\phpstan\tests\provider\WorkerStaticVariableRuleProvider;
use yii2\extensions\phpstan\tests\support\WorkerRuleTestTrait;

/**
 * Unit tests for {@see WorkerStaticVariableRule}.
 *
 * {@see WorkerStaticVariableRuleProvider} for test case data providers.
 *
 * @extends RuleTestCase<WorkerStaticVariableRule>
 */
final class WorkerStaticVariableRuleTest extends RuleTestCase
{
    use WorkerRuleTestTrait;

    /**
     * Error identifier of the rule.
     */
    private const string IDENTIFIER = 'yii2.worker.staticVariable';

    /**
     * @phpstan-param list<string> $files
     * @phpstan-param list<array{int, string}> $expected
     */
    #[DataProviderExternal(WorkerStaticVariableRuleProvider::class, 'reportedProvider')]
    public function testReportStaticVariablesAtTheirLine(array $files, array $expected): void
    {
        $this->assertDiagnostics($files, $expected);
    }

    public function testStandAsideForFileScopeVariablesAndStaticClosures(): void
    {
        $this->assertDiagnostics(['StaticVariableStandAside.php'], []);
    }

    protected function getRule(): Rule
    {
        return new WorkerStaticVariableRule();
    }
}
