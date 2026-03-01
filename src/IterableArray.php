<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts iterable values.
 *
 * Every value added to this collection is validated to ensure it is iterable,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, iterable<mixed>>
 */
final class IterableArray extends TypedArrayObject
{
    /**
     * @param array<iterable<mixed>> $data          Initial iterable values to populate the collection
     * @param int                    $flags         ArrayObject behaviour flags
     * @param class-string           $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not iterable
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_ITERABLE, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is iterable.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not iterable
     */
    protected function supports(mixed $value): void
    {
        if (!is_iterable($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid iterable", get_debug_type($value)));
        }
    }
}
