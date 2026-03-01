<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\FloatArray;
use TypeError;

class FloatArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new FloatArray([1.1, 2.2, 3.3]);
        $this->assertCount(3, $array);
        $this->assertSame('float', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new FloatArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new FloatArray([$this->getRandomTypedValue(excludedType: 'float')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new FloatArray();
        $array->append(3.14);
        $this->assertCount(1, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new FloatArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'float')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new FloatArray();
        $array[0] = 3.14;
        $this->assertSame(3.14, $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new FloatArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'float');
    }
}
