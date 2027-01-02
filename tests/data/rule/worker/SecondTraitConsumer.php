<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\worker;

/**
 * Uses {@see StaticPropertyTrait}, which declares the static state.
 */
final class SecondTraitConsumer
{
    use StaticPropertyTrait;
}
