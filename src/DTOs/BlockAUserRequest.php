<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

final class BlockAUserRequest extends \SDKGenerator\Runtime\DTO
{
    public string $target_id;
    /**
     * Specifies an array of IDs of all the users to block. This property can be used interchangeably with the users[] property when blocking multiple users at once.
     */
    public \TypedArray\StringArray $user_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'target_id' => is_string($value) ? $this->target_id = $value : parent::assignMember($name, $value),
            'user_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->user_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
