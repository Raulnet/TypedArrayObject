<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts integer values.
 *
 * Every value added to this collection is validated to ensure it is an int,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, int>
 */
final class IntArray extends TypedArrayObject
{
    /**
     * @param array<int>   $data          Initial integer values to populate the collection
     * @param int          $flags         ArrayObject behaviour flags
     * @param class-string $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not an int
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_INT, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is an integer.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not an int
     */
    protected function supports(mixed $value): void
    {
        if (!is_int($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid int", get_debug_type($value)));
        }
    }
}
