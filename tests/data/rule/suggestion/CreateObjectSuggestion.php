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

    public function classSelectingKey(): object
    {
        return Yii::createObject(
            [
                'class' => SuggestionClassTarget::class,
                'Class' => 'other',
            ],
        );
    }

    public function classSelectingSetter(): object
    {
        return Yii::createObject(
            [
                'class' => SuggestionSetterTarget::class,
                'clas' => 'other',
            ],
        );
    }

    public function classSelectingTypo(): object
    {
        return Yii::createObject(
            [
                '__class' => SuggestionClassTarget::class,
                'clas' => 'other',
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

    public function constructorArgumentClassKey(): object
    {
        return Yii::createObject(
            SuggestionClassTarget::class,
            [['Class' => 'a']],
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
