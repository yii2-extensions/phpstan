<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii2\extensions\phpstan\tests\support\widget\TargetWidget;

/**
 * `widget()` and `begin()` calls whose unknown option is close to a name that the created widget can assign.
 */
final class WidgetSuggestion
{
    public function caseOnly(): string
    {
        return TargetWidget::widget(['Name' => 'a']);
    }

    public function caseOnlyBegin(): object
    {
        return TargetWidget::begin(['Count' => 1]);
    }

    public function typo(): string
    {
        return TargetWidget::widget(['coutn' => 1]);
    }
}
