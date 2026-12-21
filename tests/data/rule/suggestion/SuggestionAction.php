<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\Action;

/**
 * Action that declares the capitalized option name another action rejects.
 */
final class SuggestionAction extends Action
{
    public string $Name = '';

    public function run(): string
    {
        return $this->Name;
    }
}
