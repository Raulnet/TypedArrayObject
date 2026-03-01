<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\IterableArray;
use TypeError;

class IterableArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new IterableArray([[], [1, 2], new \ArrayObject()]);
        $this->assertCount(3, $array);
        $this->assertSame('iterable', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new IterableArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new IterableArray([$this->getRandomTypedValue(excludedType: 'iterable')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new IterableArray();
        $array->append([1, 2, 3]);
        $array->append(new \ArrayObject([4]));
        $this->assertCount(2, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new IterableArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'iterable')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new IterableArray();
        $array[0] = ['hello'];
        $this->assertSame(['hello'], $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new IterableArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'iterable');
    }
}
