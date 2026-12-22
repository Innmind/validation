<?php
declare(strict_types = 1);

namespace Innmind\Validation\Constraint;

use Innmind\Validation\Failure;
use Innmind\Immutable\Validation;

/**
 * @internal
 * @template-covariant T
 * @template-covariant U
 * @implements Implementation<T, U>
 * @psalm-immutable
 */
enum Primitive implements Implementation
{
    case string;
    case int;
    case float;
    case array;
    case bool;
    case null;
    case list;
    case object;

    /**
     * @param T $value
     *
     * @return Validation<Failure, U>
     */
    #[\Override]
    public function __invoke(mixed $value): Validation
    {
        /** @psalm-suppress MixedArgumentTypeCoercion */
        $result = match ($this) {
            self::string => \is_string($value),
            self::int => \is_int($value),
            self::float => \is_float($value),
            self::array => \is_array($value),
            self::bool => \is_bool($value),
            self::null => \is_null($value),
            self::list => \array_is_list($value),
            self::object => \is_object($value),
        };

        /** @var Validation<Failure, U> */
        return match ($result) {
            true => Validation::success($value),
            false => Validation::fail(Failure::of(
                "Value is not of type {$this->name}",
            )),
        };
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, string>
     */
    public static function string(): self
    {
        /** @var self<mixed, string> */
        return self::string;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, int>
     */
    public static function int(): self
    {
        /** @var self<mixed, int> */
        return self::int;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, float>
     */
    public static function float(): self
    {
        /** @var self<mixed, float> */
        return self::float;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, array>
     */
    public static function array(): self
    {
        /** @var self<mixed, array> */
        return self::array;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, bool>
     */
    public static function bool(): self
    {
        /** @var self<mixed, bool> */
        return self::bool;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, null>
     */
    public static function null(): self
    {
        /** @var self<mixed, null> */
        return self::null;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return Implementation<array, list<mixed>>
     */
    public static function list(): Implementation
    {
        /** @var self<array, list<mixed>> */
        return self::list;
    }

    /**
     * @internal
     * @psalm-pure
     *
     * @return self<mixed, object>
     */
    public static function object(): self
    {
        /** @var self<mixed, object> */
        return self::object;
    }
}
