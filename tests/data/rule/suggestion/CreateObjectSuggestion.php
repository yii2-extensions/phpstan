<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use Yii;

/**
 * `Yii::createObject()` calls whose unknown option is close to a name that the created class can assign.
 */
final class CreateObjectSuggestion
{
    public function caseOnly(): object
    {
        return Yii::createObject(
            [
                'class' => SuggestionTarget::class,
                'Label' => 'a',
            ],
        );
    }

    public function constructorArgument(): object
    {
        return Yii::createObject(
            SuggestionTarget::class,
            [['Label' => 'a']],
        );
    }

    public function typo(): object
    {
        return Yii::createObject(
            [
                'class' => SuggestionTarget::class,
                'tittle' => 'a',
            ],
        );
    }
}
