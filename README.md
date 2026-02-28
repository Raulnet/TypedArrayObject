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
