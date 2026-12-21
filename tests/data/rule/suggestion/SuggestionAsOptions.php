<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use Yii;
use yii2\extensions\phpstan\tests\support\behavior\{BehaviorOwner, OptionBehavior};

/**
 * `Yii::createObject()` calls whose `as` options set options close to a name that the behavior can assign.
 */
final class SuggestionAsOptions
{
    public function caseOnly(): object
    {
        return Yii::createObject(
            [
                'class' => BehaviorOwner::class,
                'as caseOnly' => [
                    'class' => OptionBehavior::class,
                    'Label' => 1,
                ],
            ],
        );
    }

    public function typo(): object
    {
        return Yii::createObject(
            [
                'class' => BehaviorOwner::class,
                'as typo' => [
                    'class' => OptionBehavior::class,
                    'writeable' => 1,
                ],
            ],
        );
    }
}
