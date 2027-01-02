<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii2\extensions\phpstan\tests\data\rule\assignment\VisibilityHookTarget;

new VisibilityHookTarget(
    [
        'Calculated' => 4,
        'PrivateSet' => 5,
        'ProtectedSet' => 6,
        'Restricted' => 7,
    ],
);
