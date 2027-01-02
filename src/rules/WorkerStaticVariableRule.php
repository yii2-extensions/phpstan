<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Static_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{IdentifierRuleError, Rule, RuleErrorBuilder};
use yii2\extensions\phpstan\exception\Message;

use function is_string;

/**
 * Reports static variables of functions, methods and closures, whose values can survive between the requests that a
 * long-running worker process handles.
 *
 * A static variable outside a function is never reported, because PHP initializes it each time it includes the file.
 *
 * {@see Rule} for PHPStan rule contract.
 * {@see WorkerStaticPropertyRule} for static properties.
 *
 * @implements Rule<Static_>
 */
final class WorkerStaticVariableRule implements Rule
{
    /**
     * Error identifier reported by this rule.
     */
    private const string IDENTIFIER = 'yii2.worker.staticVariable';

    /**
     * Returns the node class this rule analyses.
     *
     * @return class-string<Static_>
     */
    public function getNodeType(): string
    {
        return Static_::class;
    }

    /**
     * Returns one error per variable that the `static` statement declares.
     *
     * @param Static_ $node Static variable statement to inspect.
     * @param Scope $scope Current PHPStan analysis scope.
     *
     * @return list<IdentifierRuleError> Errors reported at the line of each variable.
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($scope->getFunction() === null && $scope->isInAnonymousFunction() === false) {
            return [];
        }

        $errors = [];

        foreach ($node->vars as $variable) {
            $name = $variable->var->name;

            if (is_string($name)) {
                $errors[] = RuleErrorBuilder::message(Message::WORKER_STATIC_VARIABLE->getMessage($name))
                    ->identifier(self::IDENTIFIER)
                    ->line($variable->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }
}
