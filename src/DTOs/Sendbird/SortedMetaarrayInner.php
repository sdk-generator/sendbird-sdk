<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Sendbird;

/**
 * Example: {"value":["value","value"],"key":"key"}
 */
final class SortedMetaarrayInner extends \SDKGenerator\Runtime\DTO
{
    public string $key;
    public \TypedArray\StringArray $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'value' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->value = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
