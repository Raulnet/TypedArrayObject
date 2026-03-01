<?php

namespace Raulnet\Typed;

use ArrayObject;
use InvalidArgumentException;
use TypeError;

use function get_debug_type;
use function class_exists;
use function sprintf;

/**
 * A type-safe extension of ArrayObject that enforces a single value type.
 *
 * Accepts both simple PHP types (string, int, float, bool, array, callable, iterable, object)
 * and class names. Every value added to the collection is validated against the declared type,
 * throwing a TypeError on mismatch or an InvalidArgumentException if the type itself is invalid.
 *
 * @template TKey of array-key
 * @template TValue
 * @extends ArrayObject<TKey, TValue>
 */
class TypedArrayObject extends ArrayObject
{
    /** @var string Simple type identifier for string values */
    protected const string TYPE_STRING = 'string';
    /** @var string Simple type identifier for integer values */
    protected const string TYPE_INT = 'int';
    /** @var string Simple type identifier for float values */
    protected const string TYPE_FLOAT = 'float';
    /** @var string Simple type identifier for boolean values */
    protected const string TYPE_BOOL = 'bool';
    /** @var string Simple type identifier for array values */
    protected const string TYPE_ARRAY = 'array';
    /** @var string Simple type identifier for callable values */
    protected const string TYPE_CALLABLE = 'callable';
    /** @var string Simple type identifier for iterable values */
    protected const string TYPE_ITERABLE = 'iterable';
    /** @var string Simple type identifier for object values */
    protected const string TYPE_OBJECT = 'object';

    /**
     * Lookup table of recognised simple types for O(1) membership checks.
     *
     * @var array<string, true>
     */
    private const array SIMPLE_TYPES = [
        self::TYPE_STRING => true,
        self::TYPE_INT => true,
        self::TYPE_FLOAT => true,
        self::TYPE_BOOL => true,
        self::TYPE_ARRAY => true,
        self::TYPE_CALLABLE => true,
        self::TYPE_ITERABLE => true,
        self::TYPE_OBJECT => true,
    ];

    /** @var string The enforced value type (simple type name or fully-qualified class name) */
    public readonly string $type;
    /** @var bool Whether the enforced type is a simple (built-in) PHP type */
    private readonly bool $isSimpleType;

    /**
     * @param string             $type          A simple type name or fully-qualified class name
     * @param array<mixed>       $data          Initial data to populate the collection
     * @param int                $flags         ArrayObject behaviour flags
     * @param class-string       $iteratorClass Iterator class used when traversing the collection
     *
     * @throws InvalidArgumentException If the type is neither a simple type nor an existing class
     * @throws TypeError                If any value in $data does not match the declared type
     */
    public function __construct(
        string       $type,
        array        $data = [],
        int          $flags = 0,
        string       $iteratorClass = 'ArrayIterator',
    ) {
        $this->isSimpleType = isset(self::SIMPLE_TYPES[$type]);
        if (!$this->isSimpleType && !class_exists($type)) {
            throw new InvalidArgumentException(
                sprintf("Type '%s' is not a valid simple type or existing class", $type)
            );
        }
        $this->type = $type;
        foreach ($data as $value) {
            $this->supports($value);
        }

        parent::__construct($data, $flags, $iteratorClass);
    }
    
    /**
     * Validate that the given value matches the enforced type.
     *
     * @param mixed $value The value to validate
     *
     * @throws TypeError If the value does not match the declared type
     */
    protected function supports(mixed $value): void
    {
        if ($this->isSimpleType) {
            if (match ($this->type) {
                self::TYPE_CALLABLE => is_callable($value),
                self::TYPE_ITERABLE => is_iterable($value),
                self::TYPE_OBJECT => is_object($value),
                default => get_debug_type($value) === $this->type,
            }) {
                return;
            }

            throw new TypeError(
                sprintf("Expected %s, got %s", $this->type, get_debug_type($value))
            );

        }

        if (!$value instanceof $this->type) {
            throw new TypeError(
                sprintf("Expected %s, got %s", $this->type, get_debug_type($value))
            );
        }
    }
    
    /**
     * Append a value after validating its type.
     *
     * @param mixed $value The value to append
     *
     * @throws TypeError If the value does not match the declared type
     */
    #[\Override]
    public function append(mixed $value): void
    {
        $this->supports($value);
        parent::offsetSet(null, $value);
    }

    /**
     * Set a value at the given offset after validating its type.
     *
     * @param mixed $key   The offset to assign the value to
     * @param mixed $value The value to set
     *
     * @throws TypeError If the value does not match the declared type
     */
    #[\Override]
    public function offsetSet(mixed $key, mixed $value): void
    {
        $this->supports($value);
        parent::offsetSet($key, $value);
    }
}
