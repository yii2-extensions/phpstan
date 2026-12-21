<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\tests\data\rule\suggestion;

/**
 * Direct `new` constructions whose unknown option is close to a name that the constructed class can assign.
 */
final class NewObjectSuggestion
{
    private const string KEY = 'Label';

    public function alreadyWritten(): SuggestionTarget
    {
        return new SuggestionTarget(['Label' => 'a', 'label' => 'b']);
    }

    public function caseCollision(): SuggestionTarget
    {
        return new SuggestionTarget(
            [
                'Label' => 'a',
                'LABEL' => 'b',
            ],
        );
    }

    public function caseOnly(): SuggestionTarget
    {
        return new SuggestionTarget(['Label' => 'a']);
    }

    public function caseOnlyShort(): SuggestionTarget
    {
        return new SuggestionTarget(['title' => 'a', 'ID' => 1]);
    }

    public function classKeyProperty(): SuggestionClassTarget
    {
        return new SuggestionClassTarget(['Class' => 'a']);
    }

    public function constantKey(): SuggestionTarget
    {
        return new SuggestionTarget([self::KEY => 'a']);
    }

    public function distant(): SuggestionTarget
    {
        return new SuggestionTarget(['colour' => 'red']);
    }

    public function duplicateKey(): SuggestionTarget
    {
        return new SuggestionTarget(['Label' => 'a', 'Label' => 'b']);
    }

    public function nestedSameKey(): SuggestionTarget
    {
        return new SuggestionTarget(['Title' => ['Title' => 'a']]);
    }

    public function privateSetter(): SuggestionTarget
    {
        return new SuggestionTarget(['secrte' => 'a']);
    }

    public function readOnlyProperty(): SuggestionTarget
    {
        return new SuggestionTarget(['tokne' => 'a']);
    }

    public function setterTypo(): SuggestionTarget
    {
        return new SuggestionTarget(['captoin' => 'a']);
    }

    public function setterWrittenInOtherCase(): SuggestionTarget
    {
        return new SuggestionTarget(['CAPTION' => 'a', 'captoin' => 'b']);
    }

    public function shortTypo(): SuggestionTarget
    {
        return new SuggestionTarget(['lbal' => 'a']);
    }

    public function staticProperty(): SuggestionTarget
    {
        return new SuggestionTarget(['Shared' => 'a']);
    }

    public function staticPropertySetter(): SuggestionTarget
    {
        return new SuggestionTarget(['stmap' => 'a']);
    }

    public function tie(): SuggestionTarget
    {
        return new SuggestionTarget(['MODE' => 'a']);
    }

    public function twoLetters(): SuggestionTarget
    {
        return new SuggestionTarget(['ix' => 1]);
    }

    public function twoParameterSetter(): SuggestionTarget
    {
        return new SuggestionTarget(['rnage' => 1]);
    }

    public function typo(): SuggestionTarget
    {
        return new SuggestionTarget(['tittle' => 'a']);
    }

    public function variableConfiguration(): SuggestionTarget
    {
        $config = ['Label' => 'a'];

        return new SuggestionTarget($config);
    }

    public function writtenPropertyHoldsSetterName(): SuggestionTarget
    {
        return new SuggestionTarget(['REGION' => 'a', 'regoin' => 'b']);
    }

    public function writtenPropertyInOtherCase(): SuggestionTarget
    {
        return new SuggestionTarget(['Mode' => 'a', 'modee' => 'b']);
    }
}
