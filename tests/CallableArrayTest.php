<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\CallableArray;
use TypeError;

class CallableArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new CallableArray([fn() => 1, 'strlen', 'array_map']);
        $this->assertCount(3, $array);
        $this->assertSame('callable', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new CallableArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new CallableArray([$this->getRandomTypedValue(excludedType: 'callable')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new CallableArray();
        $array->append(fn() => 'hello');
        $this->assertCount(1, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new CallableArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'callable')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new CallableArray();
        $closure = fn() => true;
        $array[0] = $closure;
        $this->assertSame($closure, $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new CallableArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'callable');
    }
}
