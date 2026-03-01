# TypedArrayObject

A PHP 8.3+ library providing a type-safe `ArrayObject` implementation. It ensures that all elements in the collection match a specified type — either a scalar type (`string`, `int`, `float`, `bool`, `array`) or a class name.

## Installation

```bash
composer require raulnet/typed-array-object
```

## Requirements

- PHP >= 8.3

## Usage

### With scalar types

```php
use Raulnet\Typed\TypedArrayObject;

$strings = new TypedArrayObject('string', ['hello', 'world']);
$strings->append('foo'); // OK
$strings->append(123);   // Throws TypeError

$ints = new TypedArrayObject('int', [1, 2, 3]);
$ints[] = 4;   // OK
$ints[] = 'a'; // Throws TypeError
```

### With class types

```php
use Raulnet\Typed\TypedArrayObject;

$dates = new TypedArrayObject(\DateTimeImmutable::class);
$dates->append(new \DateTimeImmutable()); // OK
$dates->append('not a date');             // Throws TypeError
```

### Extending TypedArrayObject

You can create a dedicated typed collection by extending `TypedArrayObject`:

```php
use Raulnet\Typed\TypedArrayObject;

class Entity {
    public function __construct(
        public string $name
    ) {
    }
}

/**
 * @extends TypedArrayObject<Entity>
 */
class ArrayEntity extends TypedArrayObject
{
    public function __construct(
        array $items = [],
        int $flags = 0,
        string $iteratorClass = 'ArrayIterator',
    ) {
        parent::__construct(Entity::class, $items, $flags, $iteratorClass);
    }
}

$array = new ArrayEntity([new Entity('foo'), new Entity('bar')]);
$array[] = new Entity('baz'); // OK
$array->append('not an entity');   // Throws TypeError
```

### Extending with custom `append` behavior

You can override the `append` method to implement custom behavior, such as using a property as the array key:

```php
use Raulnet\Typed\TypedArrayObject;

class Resource {
    public function __construct(
        public int $id,
        public string $name,
    ) {
    }
}

/**
 * @extends TypedArrayObject<Resource>
 * @iterator ArrayIterator<Resource>
 */
class ArrayResource extends TypedArrayObject
{
    public function __construct(
        array $items = [],
        int $flags = 0,
        string $iteratorClass = 'ArrayIterator',
    ) {
        parent::__construct(Resource::class, $items, $flags, $iteratorClass);
    }

    /**
     * @param mixed|Resource $value
     */
    public function append(mixed $value): void
    {
        $this->offsetSet($value->id, $value);
    }
}

$array = new ArrayResource();
$array[] = new Resource(1, 'foo');
$array->append(new Resource(2, 'bar'));
$array[147] = new Resource(3, 'yolo');  
// $array[1] => Resource(id: 1, name: 'foo')
// $array[2] => Resource(id: 2, name: 'bar')
// $array[148] => Resource(id: 148, name: 'yolo')
```

### Built-in Typed Array Classes

For convenience, the library provides ready-to-use typed array classes for common types. These classes extend `TypedArrayObject` so you don't need to specify the type manually:

| Class | Accepted type |
|-------|--------------|
| `StringArray` | `string` |
| `IntArray` | `int` |
| `FloatArray` | `float` |
| `BoolArray` | `bool` |
| `CallableArray` | `callable` |
| `IterableArray` | `iterable` |

```php
use Raulnet\Typed\StringArray;
use Raulnet\Typed\IntArray;
use Raulnet\Typed\FloatArray;
use Raulnet\Typed\BoolArray;
use Raulnet\Typed\CallableArray;
use Raulnet\Typed\IterableArray;

$strings = new StringArray(['hello', 'world']);
$strings->append('foo'); // OK
$strings->append(123);   // Throws TypeError

$ints = new IntArray([1, 2, 3]);
$ints[] = 4;   // OK
$ints[] = 'a'; // Throws TypeError

$floats = new FloatArray([1.1, 2.2]);
$floats->append(3.3); // OK

$bools = new BoolArray([true, false]);
$bools->append(true); // OK

$callables = new CallableArray([strlen(...), strtoupper(...)]);
$callables[] = fn() => 'foo'; // OK
$callables->append(fn () => 'ok'); // OK
$callables->append('not callable');  // Throws TypeError

$iterables = new IterableArray([[1, 2], new \ArrayIterator([3])]);
$iterables[] = [7, 8]; // OK
$iterables->append([4, 5]); // OK
$iterables->append('nope'); // Throws TypeError
```

### Supported scalar types

- `string`
- `int`
- `float`
- `bool`
- `array`

Any valid class name can also be used as a type.

## API

### `__construct(string $type, array|object $data = [], int $flags = 0, string $iteratorClass = 'ArrayIterator')`

Creates a new typed array. Throws `InvalidArgumentException` if the type is not a valid scalar type or existing class. Validates all initial data against the specified type.

### `append(mixed $value): void`

Appends a value to the array. Throws `TypeError` if the value does not match the expected type.

### `offsetSet(mixed $key, mixed $value): void`

Sets a value at the given key. Throws `TypeError` if the value does not match the expected type.

### `$type` (readonly property)

Returns the type string this collection is constrained to.

## License

See [composer.json](composer.json) for authorship information.
