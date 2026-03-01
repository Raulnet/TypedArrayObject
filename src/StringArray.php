<?php

namespace Raulnet\Typed;

/**
 * A type-safe array that only accepts string values.
 *
 * Every value added to this collection is validated to ensure it is a string,
 * throwing a TypeError on mismatch.
 *
 * @extends TypedArrayObject<int, string>
 */
final class StringArray extends TypedArrayObject
{
    /**
     * @param array<string> $data          Initial string values to populate the collection
     * @param int           $flags         ArrayObject behaviour flags
     * @param class-string  $iteratorClass Iterator class used when traversing the collection
     *
     * @throws \TypeError If any value in $data is not a string
     */
    public function __construct(array $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')
    {
        parent::__construct(self::TYPE_STRING, $data, $flags, $iteratorClass);
    }

    /**
     * Validate that the given value is a string.
     *
     * @param mixed $value The value to validate
     *
     * @throws \TypeError If the value is not a string
     */
    protected function supports(mixed $value): void
    {
        if (!is_string($value)) {
            throw new \TypeError(sprintf("'%s' is not a valid string", get_debug_type($value)));
        }
    }
}
