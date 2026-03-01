<?php

namespace Raulnet\Typed\Tests;

use PHPUnit\Framework\TestCase;
use Raulnet\Typed\StringArray;
use TypeError;

class StringArrayTest extends TestCase
{
    use Util;
    public function testConstructWithValidData(): void
    {
        $array = new StringArray(['hello', 'world', 'foo']);
        $this->assertCount(3, $array);
        $this->assertSame('string', $array->type);
    }

    public function testConstructEmpty(): void
    {
        $array = new StringArray();
        $this->assertCount(0, $array);
    }

    public function testConstructThrowsOnInvalidData(): void
    {
        $this->expectException(TypeError::class);
        new StringArray([$this->getRandomTypedValue(excludedType: 'string')]); // @phpstan-ignore argument.type
    }

    public function testAppendValidValue(): void
    {
        $array = new StringArray();
        $array->append('hello');
        $this->assertCount(1, $array);
    }

    public function testAppendInvalidValueThrows(): void
    {
        $array = new StringArray();
        $this->expectException(TypeError::class);
        $array->append($this->getRandomTypedValue(excludedType: 'string')); // @phpstan-ignore argument.type
    }

    public function testOffsetSetValidValue(): void
    {
        $array = new StringArray();
        $array[0] = 'hello';
        $this->assertSame('hello', $array[0]);
    }

    public function testOffsetSetInvalidValueThrows(): void
    {
        $array = new StringArray();
        $this->expectException(TypeError::class);
        $array[0] = $this->getRandomTypedValue(excludedType: 'string');
    }
}
