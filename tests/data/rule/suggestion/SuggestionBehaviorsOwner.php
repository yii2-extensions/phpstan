<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\Component;
use yii2\extensions\phpstan\tests\support\behavior\OptionBehavior;

/**
 * Component whose `behaviors()` returns configurations with options close to a name that the behavior can assign.
 */
final class SuggestionBehaviorsOwner extends Component
{
    /**
     * @return array<array-key, mixed>
     */
    public function behaviors(): array
    {
        return [
            'caseOnly' => [
                'class' => OptionBehavior::class,
                'Label' => 1,
            ],
            'typo' => [
                'class' => OptionBehavior::class,
                'writeable' => 1,
            ],
        ];
    }
}
