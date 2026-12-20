<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\compatibility;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InPropertyHookNode;
use PHPStan\Rules\{IdentifierRuleError, Rule};

/**
 * Supplies PHPStan's assertion rule with the hook declared by a trait that redeclares an inherited property.
 *
 * PHPStan 2.4.0 can pair the trait's hook with the parent property, which has no such hook. Keep the consuming
 * class and scope so the original rule checks the assertions in the same context.
 *
 * @internal
 *
 * @implements Rule<InPropertyHookNode>
 */
final class TraitPropertyHookAssertRule implements Rule
{
    /**
     * Wraps the assertion rule that checks property hooks.
     *
     * @param Rule<InPropertyHookNode> $rule PHPStan's property hook assertion rule.
     */
    public function __construct(private readonly Rule $rule) {}

    /**
     * Identifies property hook nodes as the input for this rule.
     *
     * @return class-string<InPropertyHookNode>
     */
    public function getNodeType(): string
    {
        return InPropertyHookNode::class;
    }

    /**
     * Checks the original node unless the active trait supplies a missing hook.
     *
     * @param InPropertyHookNode $node Property hook under analysis.
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $trait = $scope->getTraitReflection();
        $property = $node->getPropertyReflection();
        $hook = $node->getHookReflection()->getPropertyHookName();

        if (
            $trait !== null
            && $hook !== null
            && !$property->hasHook($hook)
            && $trait->hasNativeProperty($property->getName())
        ) {
            $declaration = $trait->getNativeProperty($property->getName());

            if ($declaration->hasHook($hook)) {
                $node = new InPropertyHookNode(
                    $node->getClassReflection(),
                    $node->getHookReflection(),
                    $declaration,
                    $node->getOriginalNode(),
                );
            }
        }

        return $this->rule->processNode($node, $scope);
    }
}
