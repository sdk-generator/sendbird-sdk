<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

final class RegisterOperatorsToAGroupChannelRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'operator_ids',
    ];

    public \TypedArray\StringArray $operator_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'operator_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->operator_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
