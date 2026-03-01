<?php

namespace Raulnet\Typed\Tests;

use ArrayObject;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Raulnet\Typed\TypedArrayObject;
use stdClass;
use TypeError;

class TypedArrayObjectTest extends TestCase
{
    use Util;
    public function testConstructWithStringType(): void
    {
        $array = new TypedArrayObject('string', ['hello', 'world']);
        $this->assertCount(2, $array);
        $this->assertSame('string', $array->type);
    }

    public function testConstructWithIntType(): void
    {
        $array = new TypedArrayObject('int', [1, 2, 3]);
        $this->assertCount(3, $array);
        $this->assertSame('int', $array->type);
    }

    public function testConstructWithFloatType(): void
    {
        $array = new TypedArrayObject('float', [1.1, 2.2]);
        $this->assertCount(2, $array);
    }

    public function testConstructWithBoolType(): void
    {
        $array = new TypedArrayObject('bool', [true, false]);
        $this->assertCount(2, $array);
    }

    public function testConstructWithArrayType(): void
    {
        $array = new TypedArrayObject('array', [[], [1, 2]]);
        $this->assertCount(2, $array);
    }

    public function testConstructWithClassType(): void
    {
        $obj = new stdClass();
        $array = new TypedArrayObject(stdClass::class, [$obj]);
        $this->assertCount(1, $array);
        $this->assertSame(stdClass::class, $array->type);
    }

    public function testConstructWithEmptyData(): void
    {
        $array = new TypedArrayObject('string');
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TypedArrayObject('nonexistent_class');
    }

    public function testConstructThrowsOnWrongScalarInData(): void
    {
        $this->expectException(TypeError::class);
        new TypedArrayObject('string', [$this->getRandomTypedValue(excludedType: 'string')]);
    }

    public function testConstructThrowsOnWrongClassInData(): void
    {
        $this->expectException(TypeError::class);
        new TypedArrayObject(stdClass::class, [$this->getRandomTypedValue(excludedType: 'object')]);
    }

    public function testAppendValidValue(): void
    {
        $array = new TypedArrayObject('int', [1]);
        $array->append(2);
        $this->assertCount(2, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new TypedArrayObject('int');
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'int'));
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new TypedArrayObject('string');
        $array['key'] = 'value';
        $this->assertSame('value', $array['key']);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new TypedArrayObject('string');
        $this->expectException(TypeError::class);
        $array['key'] = $this->getRandomTypedValue(excludedType: 'string');
    }

    public function testOffsetSetWithNumericKey(): void
    {
        $array = new TypedArrayObject('string');
        $array[0] = 'first';
        $this->assertSame('first', $array[0]);
    }

    public function testClassTypeRejectsWrongClass(): void
    {
        $array = new TypedArrayObject(stdClass::class);
        $this->expectException(TypeError::class);
        $array->append(new ArrayObject());
    }

    public function testClassTypeAcceptsSubclass(): void
    {
        $array = new TypedArrayObject(stdClass::class);
        $child = new class extends stdClass {};
        $array->append($child);
        $this->assertCount(1, $array);
    }

    // README examples

    public function testReadmeScalarStringExample(): void
    {
        $strings = new TypedArrayObject('string', ['hello', 'world']);
        $strings->append('foo');
        $this->assertCount(3, $strings);

        $this->expectException(TypeError::class);
        $strings->append($this->getRandomTypedValue(excludedType: 'string'));
    }

    public function testReadmeScalarIntOffsetSetExample(): void
    {
        $ints = new TypedArrayObject('int', [1, 2, 3]);
        $ints[] = 4;
        $this->assertCount(4, $ints);

        $this->expectException(TypeError::class);
        $ints[] = $this->getRandomTypedValue(excludedType: 'int');
    }

    public function testReadmeDateTimeImmutableExample(): void
    {
        $dates = new TypedArrayObject(\DateTimeImmutable::class);
        $dates->append(new \DateTimeImmutable());
        $this->assertCount(1, $dates);

        $this->expectException(TypeError::class);
        $dates->append($this->getRandomTypedValue(excludedType: 'object'));
    }

    public function testReadmeExtendingTypedArrayObjectExample(): void
    {
        $array = new TypedArrayObject(\DateTimeImmutable::class, [
            new \DateTimeImmutable('2020-01-01'),
            new \DateTimeImmutable('2021-01-01'),
        ]);
        $this->assertCount(2, $array);

        $array[] = new \DateTimeImmutable('2022-01-01');
        $this->assertCount(3, $array);

        $this->expectException(TypeError::class);
        $array->append(new stdClass()); // not a DateTimeImmutable
    }

    public function testReadmeCustomAppendBehaviorExample(): void
    {
        // Mirrors the ArrayResource example from README
        $resourceClass = new class (0, '') {
            public function __construct(public int $id, public string $name) {}
        };
        $className = get_class($resourceClass);

        $array = new class ($className) extends TypedArrayObject {
            public function __construct(string $type)
            {
                parent::__construct($type);
            }
            public function append(mixed $value): void
            {
                $this->offsetSet($value->id, $value); // @phpstan-ignore property.nonObject
            }
        };

        $r1 = new $className(1, 'foo');
        $r2 = new $className(2, 'bar');
        $r3 = new $className(3, 'yolo');

        $array->append($r1);
        $array->append($r2);
        $array[147] = $r3;

        $this->assertSame($r1, $array[1]);
        $this->assertSame($r2, $array[2]);
        $this->assertSame($r3, $array[147]);

        $this->expectException(TypeError::class);
        $array[] = new stdClass(); // Not allowed
    }
}
