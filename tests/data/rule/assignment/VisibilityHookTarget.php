<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\assignment;

use yii\base\BaseObject;

/**
 * Configurable target with backed and virtual hooks, asymmetric visibility and a plain property.
 */
final class VisibilityHookTarget extends BaseObject
{
    public int $cached = 0 {
        get => $this->cached + 1;
    }
    public int $calculated {
        get => $this->plain + 1;
    }
    public int $hooked = 0 {
        set {
            $this->hooked = $value;
        }
    }
    public int $input {
        set(int|string $value) {
            $this->plain = (int) $value;
        }
    }
    public int $plain = 0;
    public private(set) int $privateSet = 0;
    public protected(set) int $protectedSet = 0;
    public private(set) int $restricted = 0 {
        set => $value;
    }
}
