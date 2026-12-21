<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\provider;

use PHPStan\Rules\Rule;
use yii2\extensions\phpstan\rules\{
    AttachBehaviorUnknownOptionRule,
    BehaviorsUnknownOptionRule,
    CreateObjectBehaviorUnknownOptionRule,
    CreateObjectUnknownOptionRule,
    ExternalActionUnknownOptionRule,
    NewObjectUnknownOptionRule,
    ValidatorUnknownOptionRule,
    WidgetUnknownOptionRule,
};

/**
 * Data provider for {@see \yii2\extensions\phpstan\tests\rules\UnknownOptionSuggestionTest} test cases.
 */
final class UnknownOptionSuggestionProvider
{
    /**
     * @phpstan-return iterable<string, array{class-string<Rule<covariant \PhpParser\Node>>, string, string}>
     */
    public static function fixProvider(): iterable
    {
        $fixtures = [
            'new' => [
                NewObjectUnknownOptionRule::class,
                'NewObjectSuggestion.php',
            ],
            'createObject' => [
                CreateObjectUnknownOptionRule::class,
                'CreateObjectSuggestion.php',
            ],
            'widget' => [
                WidgetUnknownOptionRule::class,
                'WidgetSuggestion.php',
            ],
            'external action' => [
                ExternalActionUnknownOptionRule::class,
                'SuggestionActionController.php',
            ],
            'behaviors' => [
                BehaviorsUnknownOptionRule::class,
                'SuggestionBehaviorsOwner.php',
            ],
            'attach calls' => [
                AttachBehaviorUnknownOptionRule::class,
                'SuggestionAttachCalls.php',
            ],
            'as options' => [
                CreateObjectBehaviorUnknownOptionRule::class,
                'SuggestionAsOptions.php',
            ],
        ];

        foreach ($fixtures as $name => [$rule, $fixture]) {
            yield $name => [
                $rule,
                $fixture,
                "{$fixture}.fixed",
            ];
        }

        // rule options are located only as types, so the file stays as written
        yield 'validator' => [
            ValidatorUnknownOptionRule::class,
            'SuggestionRulesModel.php',
            'SuggestionRulesModel.php',
        ];
    }

    /**
     * @phpstan-return iterable<
     *   string,
     *   array{class-string<Rule<covariant \PhpParser\Node>>, string, list<array{int, string|null}>},
     * >
     */
    public static function tipProvider(): iterable
    {
        yield 'new' => [
            NewObjectUnknownOptionRule::class,
            'NewObjectSuggestion.php',
            [
                // the configuration already sets `label`
                [16, null],
                [21, self::tip('label')],
                [26, self::tip('id')],
                [31, self::tip('label')],
                [36, null],
                // a repeated key is suggested but not renamed
                [41, self::tip('label')],
                [46, self::tip('title')],
                // a private setter and a read-only property aren't assignable
                [51, null],
                [56, null],
                [61, self::tip('caption')],
                // two edits are too many for four characters
                [66, null],
                // a static property isn't assignable
                [71, null],
                // `Mode` and `mode` are equally close
                [76, null],
                // one edit is too many for two characters
                [81, null],
                // a setter with two required parameters isn't assignable
                [86, null],
                [91, self::tip('title')],
                [98, self::tip('label')],
            ],
        ];
        yield 'createObject' => [
            CreateObjectUnknownOptionRule::class,
            'CreateObjectSuggestion.php',
            [[19, self::tip('label')], [28, self::tip('label')], [37, self::tip('title')]],
        ];
        yield 'widget' => [
            WidgetUnknownOptionRule::class,
            'WidgetSuggestion.php',
            [[16, self::tip('name')], [21, self::tip('count')], [26, self::tip('count')]],
        ];
        yield 'external action' => [
            ExternalActionUnknownOptionRule::class,
            'SuggestionActionController.php',
            [[24, self::tip('name')], [28, self::tip('count')]],
        ];
        yield 'behaviors' => [
            BehaviorsUnknownOptionRule::class,
            'SuggestionBehaviorsOwner.php',
            [[23, self::tip('label')], [27, self::tip('writable')]],
        ];
        yield 'attach calls' => [
            AttachBehaviorUnknownOptionRule::class,
            'SuggestionAttachCalls.php',
            [
                [22, self::tip('label')],
                [33, self::tip('label')],
                [45, self::tip('writable')],
                // the array of the name argument has the same key and isn't the configuration
                [56, self::tip('label')],
            ],
        ];
        yield 'as options' => [
            CreateObjectBehaviorUnknownOptionRule::class,
            'SuggestionAsOptions.php',
            [[22, self::tip('label')], [35, self::tip('writable')]],
        ];
        yield 'validator' => [
            ValidatorUnknownOptionRule::class,
            'SuggestionRulesModel.php',
            [[19, self::tip('max')], [20, self::tip('length')], [21, null]],
        ];
    }

    private static function tip(string $name): string
    {
        return "Did you mean '{$name}'?";
    }
}
