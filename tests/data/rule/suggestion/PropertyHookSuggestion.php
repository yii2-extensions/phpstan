<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii2\extensions\phpstan\tests\data\rule\assignment\VisibilityHookTarget;

$target = new VisibilityHookTarget(
    [
        'Hooked' => 2,
        'Input' => '3',
        'Cached' => 8,
    ],
);

return [$target->hooked, $target->plain, $target->cached];
