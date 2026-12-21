<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii2\extensions\phpstan\tests\support\behavior\{BehaviorOwner, OptionBehavior};

use function array_key_first;

/**
 * `attachBehavior()` and `attachBehaviors()` calls with options close to a name that the behavior can assign.
 */
final class SuggestionAttachCalls
{
    public function caseOnly(BehaviorOwner $owner): void
    {
        $owner->attachBehavior(
            'caseOnly',
            [
                'class' => OptionBehavior::class,
                'Label' => 1,
            ],
        );
    }

    public function caseOnlyList(BehaviorOwner $owner): void
    {
        $owner->attachBehaviors(
            [
                'listed' => [
                    'class' => OptionBehavior::class,
                    'LABEL' => 1,
                ],
            ],
        );
    }

    public function typo(BehaviorOwner $owner): void
    {
        $owner->attachBehavior(
            'typo',
            [
                'class' => OptionBehavior::class,
                'writeable' => 1,
            ],
        );
    }

    public function unrelatedArray(BehaviorOwner $owner): void
    {
        $owner->attachBehavior(
            self::name(['Label' => 1]),
            [
                'class' => OptionBehavior::class,
                'Label' => 1,
            ],
        );
    }

    /**
     * @param array<string, int> $options
     */
    private static function name(array $options): string
    {
        return (string) array_key_first($options);
    }
}
