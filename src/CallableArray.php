<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts callable values.
 *
 * Every value added to this collection is validated to ensure it is callable,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, callable>
 */
final class CallableArray extends TypedArrayObject
{
    /**
     * @param array<callable> $data          Initial callable values to populate the collection
     * @param int             $flags         ArrayObject behaviour flags
     * @param class-string    $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not callable
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_CALLABLE, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is callable.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not callable
     */
    protected function supports(mixed $value): void
    {
        if (!is_callable($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid callable", get_debug_type($value)));
        }
    }
}
