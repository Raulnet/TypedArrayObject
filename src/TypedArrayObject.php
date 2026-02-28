<?php
namespace Raulnet\Typed;
use ArrayObject;
use InvalidArgumentException;
use TypeError;
use function get_debug_type;
use function class_exists;
use function sprintf;

/**
 * @template TKey of array-key
 * @template TValue
 * @extends ArrayObject<TKey, TValue>
 *     TypedArrayObject<TKey, TValue>
 */
class TypedArrayObject extends ArrayObject {
    private const array SIMPLE_SCALAR_TYPES = [
        'string' => true,
        'int' => true,
        'float' => true,
        'bool' => true,
        'array' => true,
    ];

    public readonly string $type;
    private readonly bool $isSimpleType;

    public function __construct(
        string $type,
        array|object $data = [],
        int $flags = 0,
        string $iteratorClass = 'ArrayIterator',
    ) {
        $this->isSimpleType = isset(self::SIMPLE_SCALAR_TYPES[$type]);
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

    private function supports(mixed $value): void
    {
        if ($this->isSimpleType) {
            if (get_debug_type($value) !== $this->type) {
                throw new TypeError(
                    sprintf("Expected %s, got %s", $this->type, get_debug_type($value))
                );
            }
            return;
        }

        if (!$value instanceof $this->type) {
            throw new TypeError(
                sprintf("Expected %s, got %s", $this->type, get_debug_type($value))
            );
        }
    }

    public function append(mixed $value): void {
        $this->supports($value);
        parent::offsetSet(null, $value);
    }

    public function offsetSet(mixed $key, mixed $value): void {
        $this->supports($value);
        parent::offsetSet($key, $value);
    }
}
