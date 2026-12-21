<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\BaseObject;

/**
 * Configurable target whose setter name differs only by letter case from the key that selects the class.
 */
final class SuggestionSetterTarget extends BaseObject
{
    private string $value = '';

    public function getValue(): string
    {
        return $this->value;
    }

    public function setCLASS(string $value): void
    {
        $this->value = $value;
    }
}
