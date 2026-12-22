<?php
declare(strict_types = 1);

namespace Innmind\Validation;

use Innmind\Validation\Constraint\Provider;
use Innmind\Immutable\{
    Maybe,
    Map,
};

/**
 * @psalm-immutable
 * @psalm-suppress ReservedWord
 */
final class Is
{
    private function __construct()
    {
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::string() instead
     */
    #[\NoDiscard]
    public static function string(): Provider\Str
    {
        return Type::string();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::int() instead
     */
    #[\NoDiscard]
    public static function int(): Provider\Integer
    {
        return Type::int();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::float() instead
     *
     * @return Constraint<mixed, float>
     */
    #[\NoDiscard]
    public static function float(): Constraint
    {
        return Type::float();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::array() instead
     */
    #[\NoDiscard]
    public static function array(): Provider\Arr
    {
        return Type::array();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::bool() instead
     *
     * @return Constraint<mixed, bool>
     */
    #[\NoDiscard]
    public static function bool(): Constraint
    {
        return Type::bool();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::null() instead
     *
     * @return Constraint<mixed, null>
     */
    #[\NoDiscard]
    public static function null(): Constraint
    {
        return Type::null();
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::list() instead
     *
     * @template E
     *
     * @param Provider<mixed, E>|Constraint<mixed, E>|null $each
     *
     * @return Constraint<mixed, list<E>>
     */
    #[\NoDiscard]
    public static function list(Provider|Constraint|null $each = null): Constraint
    {
        return Type::array()->list($each);
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::shape() instead
     *
     * @param non-empty-string $key
     * @param Provider<*, *>|Constraint<*, *> $constraint
     */
    #[\NoDiscard]
    public static function shape(string $key, Provider|Constraint $constraint): Provider\Arr\Shape
    {
        return Type::shape($key, $constraint);
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::associativeArray() instead
     * @template K of array-key
     * @template V
     *
     * @param Provider<mixed, K>|Constraint<mixed, K> $key
     * @param Provider<mixed, V>|Constraint<mixed, V> $value
     *
     * @return Constraint<mixed, Map<K, V>>
     */
    #[\NoDiscard]
    public static function associativeArray(
        Provider|Constraint $key,
        Provider|Constraint $value,
    ): Constraint {
        return Type::associativeArray($key, $value);
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::just() instead
     * @template V
     *
     * @param ?non-empty-string $message
     *
     * @return Constraint<Maybe<V>, V>
     */
    #[\NoDiscard]
    public static function just(?string $message = null): Constraint
    {
        return Type::just($message);
    }

    /**
     * @psalm-pure
     * @deprecated Use Type::value() instead
     * @template V
     *
     * @param V $value
     * @param ?non-empty-string $message
     *
     * @return Constraint<mixed, V>
     */
    #[\NoDiscard]
    public static function value(mixed $value, ?string $message = null): Constraint
    {
        return Type::value($value, $message);
    }
}
