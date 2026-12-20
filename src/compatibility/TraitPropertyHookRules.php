<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\compatibility;

use PHPStan\DependencyInjection\ExtensionsCollection;
use PHPStan\Rules\PhpDoc\PropertyHookAssertRule;
use PHPStan\Rules\Rule;

/**
 * Adapts the property hook assertion rule only when PHPStan registers it for the selected analysis level.
 *
 * @internal
 *
 * @implements ExtensionsCollection<Rule<*>>
 */
final class TraitPropertyHookRules implements ExtensionsCollection
{
    /**
     * Wraps the lazy collection of rules registered by PHPStan.
     *
     * @param ExtensionsCollection<Rule<*>> $rules PHPStan's lazy collection of tagged rules.
     */
    public function __construct(private readonly ExtensionsCollection $rules) {}

    /**
     * Preserves the order and selection of native and third-party rules.
     *
     * @return list<Rule<*>>
     */
    public function getAll(): array
    {
        $rules = $this->rules->getAll();

        foreach ($rules as $index => $rule) {
            if ($rule instanceof PropertyHookAssertRule) {
                $rules[$index] = new TraitPropertyHookAssertRule($rule);
            }
        }

        return $rules;
    }
}
