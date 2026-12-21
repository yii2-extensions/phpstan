<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\Controller;
use yii2\extensions\phpstan\tests\support\action\TargetAction;

/**
 * Final controller whose external action definitions name options close to a name that the action can assign.
 */
final class SuggestionActionController extends Controller
{
    public function actions(): array
    {
        return [
            'assignable' => [
                'class' => SuggestionAction::class,
                'Name' => 'a',
            ],
            'caseOnly' => [
                'class' => TargetAction::class,
                'Name' => 'a',
            ],
            'typo' => [
                'class' => TargetAction::class,
                'coutn' => 1,
            ],
        ];
    }
}
