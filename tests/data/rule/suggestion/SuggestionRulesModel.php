<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

use yii\base\Model;

/**
 * Model whose `rules()` write validator options close to a name that the created validator can assign.
 */
final class SuggestionRulesModel extends Model
{
    public string $title = '';

    public function rules(): array
    {
        return [
            ['title', 'string', 'Max' => 10],
            ['title', 'string', 'lenght' => 10],
            ['title', 'string', 'colour' => 'red'],
        ];
    }
}
