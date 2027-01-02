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
            'property hooks' => [
                NewObjectUnknownOptionRule::class,
                'PropertyHookSuggestion.php',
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

        yield 'unwritable properties' => [
            NewObjectUnknownOptionRule::class,
            'UnwritableProperties.php',
            'UnwritableProperties.php',
        ];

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
        yield 'property hooks' => [
            NewObjectUnknownOptionRule::class,
            'PropertyHookSuggestion.php',
            [
                [11, self::tip('hooked')],
                [12, self::tip('input')],
                [13, self::tip('cached')],
            ],
        ];
        yield 'unwritable properties' => [
            NewObjectUnknownOptionRule::class,
            'UnwritableProperties.php',
            [
                [11, null],
                [12, null],
                [13, null],
                [14, null],
            ],
        ];
        yield 'new' => [
            NewObjectUnknownOptionRule::class,
            'NewObjectSuggestion.php',
            [
                // the configuration already sets `label`
                [16, null],
                // two keys that differ by letter case are suggested but not renamed
                [23, self::tip('label')],
                [24, self::tip('label')],
                [31, self::tip('label')],
                [36, self::tip('id')],
                // `class` is an ordinary property of a direct construction
                [41, self::tip('class')],
                [46, self::tip('label')],
                [51, null],
                // a repeated key is suggested but not renamed
                [56, self::tip('label')],
                [61, self::tip('title')],
                // a private setter isn't assignable, nor a read-only property that has a setter
                [66, null],
                [71, null],
                [76, self::tip('caption')],
                // `CAPTION` already calls the setter
                [81, null],
                // two edits are too many for four characters
                [86, null],
                // a static property isn't assignable, and doesn't keep `__set()` from calling a setter
                [91, null],
                [96, self::tip('stamp')],
                // `Mode` and `mode` are equally close
                [101, null],
                // one edit is too many for two characters
                [106, null],
                // a setter with two required parameters isn't assignable
                [111, null],
                [116, self::tip('title')],
                [123, self::tip('label')],
                // the property `REGION` takes the assignment, so the setter isn't called yet
                [128, self::tip('region')],
                // property names are case-sensitive, so `Mode` leaves `mode` free
                [133, self::tip('mode')],
            ],
        ];
        yield 'createObject' => [
            CreateObjectUnknownOptionRule::class,
            'CreateObjectSuggestion.php',
            [
                [19, self::tip('label')],
                // `class` and `__class` select the class, so they are never suggested
                [29, null],
                // the consumed `class` never reaches the setter that `cLASS` calls
                [39, self::tip('cLASS')],
                [49, null],
                [58, self::tip('label')],
                // a constructor argument assigns `class` like any other option
                [66, self::tip('class')],
                [75, self::tip('title')],
            ],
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
