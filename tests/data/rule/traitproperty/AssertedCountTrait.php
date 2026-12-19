<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\traitproperty;

/**
 * Redeclares the inherited count with an invalid assertion on each hook.
 */
trait AssertedCountTrait
{
    public int $count = 0 {
        /** @phpstan-assert-if-true positive-int $this->count */
        get => $this->count;

        /** @phpstan-assert int $value */
        set(int|string $value) => (int) $value;
    }
}
