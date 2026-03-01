<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts float values.
 *
 * Every value added to this collection is validated to ensure it is a float,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, float>
 */
final class FloatArray extends TypedArrayObject
{
    /**
     * @param array<float> $data          Initial float values to populate the collection
     * @param int          $flags         ArrayObject behaviour flags
     * @param class-string $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not a float
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_FLOAT, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is a float.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not a float
     */
    protected function supports(mixed $value): void
    {
        if (!is_float($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid float", get_debug_type($value)));
        }
    }
}
