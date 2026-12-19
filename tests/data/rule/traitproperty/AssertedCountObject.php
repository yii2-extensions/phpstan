<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\traitproperty;

/**
 * Combines the hooks from {@see AssertedCountTrait} with an invalid assertion on a directly declared setter.
 */
final class AssertedCountObject extends CountObject
{
    use AssertedCountTrait;

    public int $limit = 0 {
        /** @phpstan-assert int $value */
        set => $value;
    }
}
