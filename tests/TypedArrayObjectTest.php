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
        new TypedArrayObject('string', [1]);
    }

    public function testConstructThrowsOnWrongClassInData(): void
    {
        $this->expectException(TypeError::class);
        new TypedArrayObject(stdClass::class, ['not an object']);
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
        $array->append('string');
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
        $array['key'] = 123;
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
}
