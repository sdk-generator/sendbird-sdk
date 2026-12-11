<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Sendbird;

/**
 * Example: {"exclude_user_ids":["exclude_user_ids","exclude_user_ids"],"wait_seconds":1}
 */
final class SmsFallback extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\StringArray $exclude_user_ids;
    public int $wait_seconds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'exclude_user_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->exclude_user_ids = $list : parent::assignMember($name, $value),
            'wait_seconds' => is_int($value) ? $this->wait_seconds = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
