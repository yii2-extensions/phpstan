<?php

declare(strict_types=1);

namespace yii2\extensions\phpstan\rules;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Scalar\String_;
use PhpParser\NodeFinder;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\{IdentifierRuleError, RuleErrorBuilder};
use yii\BaseYii;
use yii2\extensions\phpstan\exception\Message;

use function array_fill_keys;
use function array_unique;
use function array_values;
use function lcfirst;
use function levenshtein;
use function strcasecmp;
use function strlen;
use function strncasecmp;
use function strtolower;
use function substr;

/**
 * Represents the option name that an unknown option of a Yii object configuration most likely stands for.
 *
 * The name is offered as a tip. It is also offered as a fix when it differs from the written name only by letter case
 * and the written key is located.
 */
final readonly class UnknownOptionSuggestion
{
    /**
     * Stores the suggested name and the key that a fix renames.
     *
     * @param string $name Option name that the created class can assign.
     * @param String_|null $key Literal key to rename, or `null` when the suggestion is only a tip.
     */
    public function __construct(public string $name, public String_|null $key = null) {}

    /**
     * Returns the error of the builder, with the suggestion as a tip and, when it has a key, as a fix.
     *
     * @param RuleErrorBuilder<IdentifierRuleError> $builder Builder of the unknown option error.
     * @param self|null $suggestion Suggestion for the option, or `null` to build the error as is.
     */
    public static function build(RuleErrorBuilder $builder, self|null $suggestion): IdentifierRuleError
    {
        if ($suggestion === null) {
            return $builder->build();
        }

        $name = $suggestion->name;

        $builder = $builder->tip(Message::UNKNOWN_OPTION_SUGGESTION->getMessage($name));

        if ($suggestion->key === null) {
            return $builder->build();
        }

        return $builder
            ->fixNode($suggestion->key, static fn(): String_ => new String_($name))
            ->build();
    }

    /**
     * Returns the suggestion for an unknown option, or `null` when no single assignable name is close enough.
     *
     * A name is suggested when it is the only closest one, the configuration doesn't already set it, and its edit
     * distance, compared without letter case, is zero for a written name of up to two characters, at most one for up
     * to four and at most two for a longer one. The key is located only for a difference of letter case alone, when
     * the value of the option is an item of an array literal under the root whose keys are literal strings and name
     * the option once, whatever the letter case.
     *
     * @param list<array{string, int, mixed}> $options Name, reported line and value of each option Yii assigns.
     * @param Node $root Node that the rule analyses, which contains the written configuration.
     * @param list<string> $consumed Names that the construction API consumes before the assignment, never suggested.
     */
    public static function resolve(
        ClassReflection $classReflection,
        string $name,
        array $options,
        Node $root,
        array $consumed = [],
    ): self|null {
        $value = null;
        $written = array_fill_keys($consumed, true);

        foreach ($options as [$optionName, , $optionValue]) {
            $written[$optionName] = true;

            if ($optionName === $name) {
                $value = $optionValue;
            }
        }

        $closest = null;

        $closestDistance = match (true) {
            strlen($name) < 3 => 1,
            strlen($name) < 5 => 2,
            default => 3,
        };

        foreach (self::assignableNames($classReflection) as $candidate) {
            if (isset($written[$candidate])) {
                continue;
            }

            $distance = levenshtein(strtolower($name), strtolower($candidate));

            if ($distance < $closestDistance) {
                $closest = $candidate;
                $closestDistance = $distance;
            } elseif ($distance === $closestDistance) {
                $closest = null;
            }
        }

        if ($closest === null) {
            return null;
        }

        return new self(
            $closest,
            $closestDistance === 0 && $value instanceof Expr ? self::key($root, $value, $name) : null,
        );
    }

    /**
     * Returns the names that {@see BaseYii::configure()} can assign through a native member of the class.
     *
     * @return list<string> Names of the plain public properties and of the `set` methods that `__set()` can call with
     * one argument, which it does only when no public property has the name.
     */
    private static function assignableNames(ClassReflection $classReflection): array
    {
        $names = [];
        $public = [];

        $nativeReflection = $classReflection->getNativeReflection();

        foreach ($nativeReflection->getProperties() as $nativeProperty) {
            $name = $nativeProperty->getName();

            if ($classReflection->hasNativeProperty($name) === false) {
                continue;
            }

            $property = $classReflection->getNativeProperty($name);
            $redeclared = ObjectOptionAssignment::isRedeclaredByTrait($classReflection, $name);

            if ($redeclared || $property->isPublic()) {
                $public[$name] = true;
            }

            if (
                $redeclared === false
                && $property->isPublic()
                && $property->isStatic() === false
                && $property->isReadOnly() === false
                && $property->isHooked() === false
                && $property->isPrivateSet() === false
                && $property->isProtectedSet() === false
            ) {
                $names[] = $name;
            }
        }

        foreach ($nativeReflection->getMethods() as $method) {
            $name = $method->getName();

            if (
                strlen($name) > 3
                && isset($public[lcfirst(substr($name, 3))]) === false
                && strncasecmp($name, 'set', 3) === 0
                && $method->isPrivate() === false
                && $method->isStatic() === false
                && $method->getNumberOfParameters() > 0
                && $method->getNumberOfRequiredParameters() < 2
            ) {
                $names[] = lcfirst(substr($name, 3));
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * Returns the literal key of the array item under the root that holds the value, or `null` when the item isn't
     * found, its array has a key that isn't a literal string, or another key has the name, whatever the letter case.
     */
    private static function key(Node $root, Expr $value, string $name): String_|null
    {
        foreach ((new NodeFinder())->findInstanceOf($root, Array_::class) as $array) {
            $key = null;
            $occurrences = 0;

            foreach ($array->items as $item) {
                if ($item->key instanceof String_ === false) {
                    continue 2;
                }

                if (strcasecmp($item->key->value, $name) === 0) {
                    $occurrences++;
                }

                if ($item->value === $value) {
                    $key = $item->key;
                }
            }

            if ($key !== null) {
                return $occurrences === 1 ? $key : null;
            }
        }

        return null;
    }
}
