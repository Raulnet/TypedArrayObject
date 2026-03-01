<?php

namespace Raulnet\Typed\Tests;

trait Util
{
    public function getRandomTypedValue(?string $excludedType = null): mixed
    {
        /** @var non-empty-array<string, mixed> $values */
        $values = array_filter([
            'string' => 'foo-bar',
            'int' => 42,
            'float' => 3.14,
            'bool' => true,
            'iterable' => [1, true, 'hello-world'],
            'object' => new \stdClass(),
            'callable' => fn() => 'foo-bar',
        ], fn(mixed $v, string $k): bool => $k !== $excludedType, ARRAY_FILTER_USE_BOTH);

        return $values[array_rand($values)];
    }
}
