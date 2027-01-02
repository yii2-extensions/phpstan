<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\rules;

use PhpParser\Node;
use PhpParser\Node\{ArrayItem, Expr};
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Scalar\String_;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\{DataProviderExternal, RequiresPhp};
use yii\base\UnknownPropertyException;
use yii2\extensions\phpstan\rules\{NewObjectUnknownOptionRule, UnknownOptionSuggestion};
use yii2\extensions\phpstan\ServiceMap;
use yii2\extensions\phpstan\tests\data\rule\suggestion\SuggestionTarget;
use yii2\extensions\phpstan\tests\provider\UnknownOptionSuggestionProvider;

use function dirname;

/**
 * Unit tests for {@see UnknownOptionSuggestion} through the tips and fixes of the unknown option rules.
 *
 * {@see UnknownOptionSuggestionProvider} for test case data providers.
 *
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class UnknownOptionSuggestionTest extends RuleTestCase
{
    /**
     * Rule under analysis in the current test.
     *
     * @var class-string<Rule<covariant Node>>
     */
    private string $rule = NewObjectUnknownOptionRule::class;

    public static function getAdditionalConfigFiles(): array
    {
        return [dirname(__DIR__) . '/support/extension-create-object-test.neon'];
    }

    #[RequiresPhp('>= 8.4.0')]
    public function testAssignRenamedOptionsThroughPropertyHooks(): void
    {
        self::assertSame(
            [2, 3, 9],
            require self::fixture('PropertyHookSuggestion.php.fixed'),
            'The fixed options must reach the backed setter, virtual setter and backed getter.',
        );

        $this->expectException(UnknownPropertyException::class);

        require self::fixture('PropertyHookSuggestion.php');
    }

    public function testAssignRenamedOptionThatYiiRejectedAtRuntime(): void
    {
        self::assertSame(
            'a',
            (new SuggestionTarget(['label' => 'a']))->label,
            'Renamed option must be assigned.',
        );

        $this->expectException(UnknownPropertyException::class);
        $this->expectExceptionMessage(
            'Setting unknown property: ' . SuggestionTarget::class . '::Label',
        );

        new SuggestionTarget(['Label' => 'a']);
    }

    public function testLocateKeyPastArrayWithoutLiteralKeys(): void
    {
        $key = new String_('Label');
        $value = new String_('a');
        $root = new Array_([new ArrayItem(new Array_([new ArrayItem($value, $key)]))]);

        self::assertSame(
            $key,
            $this->resolve($value, $root)?->key,
            'Key of the item that holds the value must be located.',
        );
    }

    public function testLocateNoKeyWhenValueIsNotUnderRoot(): void
    {
        $suggestion = $this->resolve(
            new String_('a'),
            new Array_([new ArrayItem(new String_('a'), new String_('Label'))]),
        );

        self::assertSame(
            'label',
            $suggestion?->name,
            'Name must still be suggested.',
        );
        self::assertNull(
            $suggestion->key,
            'Equal item that is another node must not be renamed.',
        );
    }

    /**
     * @phpstan-param class-string<Rule<covariant Node>> $rule
     */
    #[DataProviderExternal(UnknownOptionSuggestionProvider::class, 'fixProvider')]
    public function testRenameOnlyLocatedKeysThatDifferByLetterCase(
        string $rule,
        string $fixture,
        string $expected,
    ): void {
        $this->rule = $rule;

        $this->fix(self::fixture($fixture), self::fixture($expected));
    }

    /**
     * @phpstan-param class-string<Rule<covariant Node>> $rule
     * @phpstan-param list<array{int, string|null}> $expected
     */
    #[DataProviderExternal(UnknownOptionSuggestionProvider::class, 'tipProvider')]
    public function testSuggestTheOnlyClosestAssignableName(string $rule, string $fixture, array $expected): void
    {
        $this->rule = $rule;

        $actual = [];

        foreach ($this->gatherAnalyserErrors([self::fixture($fixture)]) as $error) {
            $actual[] = [
                $error->getLine(),
                $error->getTip(),
            ];
        }

        self::assertSame(
            $expected,
            $actual,
            'Lines and tips must match.',
        );
    }

    protected function getRule(): Rule
    {
        return new ($this->rule)(
            self::createReflectionProvider(),
            self::getContainer()->getByType(ServiceMap::class),
        );
    }

    private static function fixture(string $name): string
    {
        return dirname(__DIR__) . "/data/rule/suggestion/{$name}";
    }

    private function resolve(Expr $value, Node $root): UnknownOptionSuggestion|null
    {
        return UnknownOptionSuggestion::resolve(
            self::createReflectionProvider()->getClass(SuggestionTarget::class),
            'Label',
            [['Label', 1, $value]],
            $root,
        );
    }
}
