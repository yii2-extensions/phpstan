<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{IdentifierRuleError, Rule, RuleErrorBuilder};
use PHPStan\Type\{ObjectType, TypeCombinator};
use WeakMap;
use yii2\extensions\phpstan\exception\Message;

/**
 * Reports static properties, whose values survive between the requests that a long-running worker process handles.
 *
 * A property whose native type is {@see WeakMap}, nullable or not, is never reported: its entries disappear with the
 * objects that key them.
 *
 * {@see Rule} for PHPStan rule contract.
 * {@see WorkerStaticVariableRule} for the static variables of functions, methods and closures.
 *
 * @implements Rule<ClassLike>
 */
final class WorkerStaticPropertyRule implements Rule
{
    /**
     * Error identifier reported by this rule.
     */
    private const string IDENTIFIER = 'yii2.worker.staticProperty';

    /**
     * Returns the node class this rule analyses.
     *
     * The declaration node, unlike the property nodes, also covers unused traits and visits a used trait only once.
     *
     * @return class-string<ClassLike>
     */
    public function getNodeType(): string
    {
        return ClassLike::class;
    }

    /**
     * Returns one error per static property declared in the class or trait.
     *
     * @param ClassLike $node Class or trait declaration to inspect.
     * @param Scope $scope Current PHPStan analysis scope.
     *
     * @return list<IdentifierRuleError> Errors reported at the line of each property.
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $weakMap = new ObjectType(WeakMap::class);
        $errors = [];

        foreach ($node->getProperties() as $declaration) {
            if (
                $declaration->isStatic() === false
                || TypeCombinator::removeNull($scope->getFunctionType($declaration->type, false, false))
                    ->equals($weakMap)
            ) {
                continue;
            }

            foreach ($declaration->props as $property) {
                $errors[] = RuleErrorBuilder::message(
                    Message::WORKER_STATIC_PROPERTY->getMessage(
                        $node->namespacedName?->toString() ?? 'class@anonymous',
                        $property->name->toString(),
                    ),
                )
                    ->identifier(self::IDENTIFIER)
                    ->line($property->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }
}
