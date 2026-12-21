<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\BaseObject;

/**
 * Configurable target with assignable names, two of them one letter case apart, and members that Yii can't assign.
 */
final class SuggestionTarget extends BaseObject
{
    public int $id = 0;
    public string $label = '';
    public string $Mode = '';
    public string $mode = '';
    public string $REGION = '';
    public static string $shared = '';
    public static string $stamp = '';
    public string $title = '';
    public readonly string $token;

    private string $caption = '';

    public function getCaption(): string
    {
        $this->setSecret($this->caption);

        return $this->caption;
    }

    public function setCaption(string $caption): void
    {
        $this->caption = $caption;
    }

    public function setRange(int $from, int $to): void
    {
        $this->id = $from + $to;
    }

    public function setRegion(string $region): void
    {
        $this->REGION = $region;
    }

    public function setStamp(string $stamp): void
    {
        $this->caption = $stamp;
    }

    public function setToken(string $token): void
    {
        $this->caption = $token;
    }

    private function setSecret(string $secret): void
    {
        $this->caption = $secret;
    }
}
