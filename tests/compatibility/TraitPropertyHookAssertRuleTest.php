<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\compatibility;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use yii2\extensions\phpstan\compatibility\{TraitPropertyHookAssertRule, TraitPropertyHookRules};
use yii2\extensions\phpstan\tests\data\rule\traitproperty\AssertedCountObject;

use function array_values;
use function count;
use function dirname;
use function sort;

/**
 * Tests the hook assertions that {@see TraitPropertyHookRules} delegates through {@see TraitPropertyHookAssertRule}.
 *
 * @extends RuleTestCase<TraitPropertyHookAssertRule>
 */
final class TraitPropertyHookAssertRuleTest extends RuleTestCase
{
    public static function getAdditionalConfigFiles(): array
    {
        return [dirname(__DIR__) . '/support/extension-test.neon'];
    }

    public function testAcceptValidSetterFromNestedTrait(): void
    {
        $directory = dirname(__DIR__) . '/data/rule/traitproperty/';

        $this->analyse(
            [
                $directory . 'WideCountTrait.php',
                $directory . 'NestedWideCountTrait.php',
                $directory . 'NestedWideCountObject.php',
            ],
            [],
        );
    }

    public function testReportInvalidAssertionsOnTraitAndClassHooks(): void
    {
        $directory = dirname(__DIR__) . '/data/rule/traitproperty/';

        $errors = $this->gatherAnalyserErrors(
            [
                $directory . 'AssertedCountTrait.php',
                $directory . 'AssertedCountObject.php',
            ],
        );

        $diagnostics = [];

        foreach ($errors as $error) {
            self::assertStringContainsString(
                AssertedCountObject::class . '::$',
                $error->getMessage(),
                'The diagnostic must name the consuming class.',
            );

            $diagnostics[] = [$error->getIdentifier(), $error->getLine()];
        }

        sort($diagnostics);

        self::assertSame(
            [
                ['assert.nonBool', 14],
                ['assert.setHook', 16],
                ['assert.setHook', 17],
            ],
            $diagnostics,
            'Each invalid assertion must be reported once at its hook.',
        );
    }

    protected function getRule(): Rule
    {
        $container = self::getContainer();

        $collection = $container->getExtensionsCollection(Rule::class);

        self::assertInstanceOf(
            TraitPropertyHookRules::class,
            $collection,
            'The extension must decorate the rule collection.',
        );

        $registered = array_values($container->getServicesByTag('phpstan.rules.rule'));
        $rules = $collection->getAll();

        self::assertCount(
            count($registered),
            $rules,
            'The adapter must preserve the number of registered rules.',
        );

        $replacements = [];

        foreach ($rules as $index => $rule) {
            if ($rule !== ($registered[$index] ?? null)) {
                $replacements[] = $rule;
            }
        }

        self::assertCount(
            1,
            $replacements,
            'All other rules must retain their identity and position.',
        );

        $adapter = $replacements[0] ?? null;

        self::assertInstanceOf(
            TraitPropertyHookAssertRule::class,
            $adapter,
            'The hook assertion rule must be wrapped.',
        );

        return $adapter;
    }
}
