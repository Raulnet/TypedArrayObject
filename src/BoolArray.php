<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts boolean values.
 *
 * Every value added to this collection is validated to ensure it is a bool,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, bool>
 */
final class BoolArray extends TypedArrayObject
{
    /**
     * @param array<bool>  $data          Initial boolean values to populate the collection
     * @param int          $flags         ArrayObject behaviour flags
     * @param class-string $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not a bool
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_BOOL, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is a boolean.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not a bool
     */
    protected function supports(mixed $value): void
    {
        if (!is_bool($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid bool", get_debug_type($value)));
        }
    }
}
