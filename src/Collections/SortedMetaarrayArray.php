<?php

declare(strict_types=1);

namespace SendbirdSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class SortedMetaarrayArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
