<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\BaseObject;

/**
 * Configurable target whose public properties have the names of the keys that select the class.
 */
final class SuggestionClassTarget extends BaseObject
{
    public string $__class = '';
    public string $class = '';
}
