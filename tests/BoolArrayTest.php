<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\BoolArray;
use TypeError;

class BoolArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new BoolArray([true, false, true]);
        $this->assertCount(3, $array);
        $this->assertSame('bool', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new BoolArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new BoolArray([$this->getRandomTypedValue(excludedType: 'bool')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new BoolArray();
        $array->append(true);
        $this->assertCount(1, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new BoolArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'bool')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new BoolArray();
        $array[0] = false;
        $this->assertSame(false, $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new BoolArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'bool');
    }
}
