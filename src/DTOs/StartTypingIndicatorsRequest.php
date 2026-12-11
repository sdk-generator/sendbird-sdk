<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

final class StartTypingIndicatorsRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'user_ids',
    ];

    public \TypedArray\StringArray $user_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'user_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->user_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
