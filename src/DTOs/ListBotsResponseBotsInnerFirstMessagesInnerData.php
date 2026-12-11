<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs;

/**
 * Example: {"suggested_replies":["suggested_replies","suggested_replies"]}
 */
final class ListBotsResponseBotsInnerFirstMessagesInnerData extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\StringArray $suggested_replies;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'suggested_replies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->suggested_replies = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
