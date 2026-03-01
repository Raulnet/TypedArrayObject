<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\IntArray;
use TypeError;

class IntArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new IntArray([1, 2, 3]);
        $this->assertCount(3, $array);
        $this->assertSame('int', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new IntArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new IntArray([$this->getRandomTypedValue(excludedType: 'int')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new IntArray();
        $array->append(42);
        $this->assertCount(1, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new IntArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'int')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new IntArray();
        $array[0] = 42;
        $this->assertSame(42, $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new IntArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'int');
    }
}
